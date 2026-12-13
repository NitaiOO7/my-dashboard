<?php

namespace App\Http\Controllers;

use App\Models\AiConversation;
use App\Services\AI\AiAssistantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class AiAssistantController extends Controller
{
    public function index(AiAssistantService $assistant, Request $request): View
    {
        $conversations = $this->conversations($request);
        $activeConversation = $conversations->first();

        $conversationPayloads = $conversations->map(fn (AiConversation $conversation): array => $this->conversationPayload($conversation));
        $activeMessages = $activeConversation ? $this->messagesPayload($activeConversation) : [];

        $assistantConfig = [
            'messageEndpoint' => route('assistant.message'),
            'newEndpoint' => route('assistant.new'),
            'showEndpointTemplate' => url('/assistant/conversations/__ID__'),
            'conversations' => $conversationPayloads,
            'activeConversationId' => $activeConversation?->id,
            'messages' => $activeMessages,
            'models' => $assistant->availableModels(),
        ];

        return view('assistant.index', [
            'title' => 'AI Assistant',
            'assistantConfig' => $assistantConfig,
            'models' => $assistantConfig['models'],
            'conversations' => $assistantConfig['conversations'],
            'activeConversationId' => $assistantConfig['activeConversationId'],
            'messages' => $assistantConfig['messages'],
        ]);
    }

    public function new(Request $request): JsonResponse
    {
        $conversation = AiConversation::create([
            'user_id' => $request->user()->id,
            'title' => 'New chat',
            'mode' => 'developer',
            'model' => 'auto',
        ]);

        return response()->json([
            'conversation' => $this->conversationPayload($conversation),
            'messages' => [],
        ]);
    }

    public function show(Request $request, AiConversation $conversation): JsonResponse
    {
        abort_unless($conversation->user_id === $request->user()->id, 404);

        return response()->json([
            'conversation' => $this->conversationPayload($conversation),
            'messages' => $this->messagesPayload($conversation),
        ]);
    }

    public function message(Request $request, AiAssistantService $assistant): JsonResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:8000'],
            'mode' => ['nullable', 'string', 'in:assistant,developer'],
            'model' => ['nullable', 'string', 'max:120'],
            'conversation_id' => ['nullable', 'integer'],
        ]);

        $conversation = $this->resolveConversation($request, $data);
        $history = $this->messagesPayload($conversation);

        $conversation->update([
            'mode' => $data['mode'] ?? $conversation->mode,
            'model' => $data['model'] ?? $conversation->model,
        ]);

        $userMessage = $conversation->messages()->create([
            'role' => 'user',
            'content' => $data['message'],
        ]);

        if ($conversation->title === 'New chat') {
            $conversation->update(['title' => Str::limit($data['message'], 48, '')]);
        }

        try {
            $result = $assistant->answer(
                $data['message'],
                $conversation->mode,
                $conversation->model,
                $history,
            );
        } catch (RuntimeException $exception) {
            $userMessage->delete();

            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }

        $assistantMessage = $conversation->messages()->create([
            'role' => 'assistant',
            'content' => $result['answer'],
            'model' => $result['model'],
            'tokens_used' => $result['tokens_used'],
            'context' => $result['context'],
        ]);

        $conversation->touch();

        return response()->json([
            'conversation' => $this->conversationPayload($conversation->refresh()),
            'user_message' => $this->messagePayload($userMessage),
            'assistant_message' => $this->messagePayload($assistantMessage),
            'answer' => $result['answer'],
            'model' => $result['model'],
            'tokens_used' => $result['tokens_used'],
            'context' => $result['context'],
        ]);
    }

    private function resolveConversation(Request $request, array $data): AiConversation
    {
        if (! empty($data['conversation_id'])) {
            $conversation = AiConversation::where('user_id', $request->user()->id)
                ->find($data['conversation_id']);

            if ($conversation) {
                return $conversation;
            }
        }

        return AiConversation::create([
            'user_id' => $request->user()->id,
            'title' => 'New chat',
            'mode' => $data['mode'] ?? 'developer',
            'model' => $data['model'] ?? 'auto',
        ]);
    }

    private function conversations(Request $request)
    {
        return AiConversation::where('user_id', $request->user()->id)
            ->withCount('messages')
            ->latest('updated_at')
            ->get();
    }

    private function conversationPayload(AiConversation $conversation): array
    {
        return [
            'id' => $conversation->id,
            'title' => $conversation->title,
            'mode' => $conversation->mode,
            'model' => $conversation->model,
            'messages_count' => $conversation->messages_count ?? $conversation->messages()->count(),
            'updated_at' => $conversation->updated_at?->diffForHumans(),
        ];
    }

    private function messagesPayload(AiConversation $conversation): array
    {
        return $conversation->messages()
            ->get()
            ->map(fn ($message): array => $this->messagePayload($message))
            ->all();
    }

    private function messagePayload($message): array
    {
        return [
            'id' => $message->id,
            'role' => $message->role,
            'content' => $message->content,
            'model' => $message->model,
            'tokens_used' => $message->tokens_used,
            'context' => $message->context ?? [],
        ];
    }
}
