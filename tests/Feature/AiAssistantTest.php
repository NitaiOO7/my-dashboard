<?php

namespace Tests\Feature;

use App\Models\AiConversation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiAssistantTest extends TestCase
{
    use RefreshDatabase;

    public function test_assistant_page_requires_authentication(): void
    {
        $this->get('/assistant')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_open_assistant_page(): void
    {
        $user = User::factory()->create();

        AiConversation::create([
            'user_id' => $user->id,
            'title' => 'Existing chat',
            'mode' => 'developer',
            'model' => 'auto',
        ]);

        $this->actingAs($user)
            ->get('/assistant')
            ->assertOk()
            ->assertSee('AI Assistant')
            ->assertSee('New Chat')
            ->assertSee('Existing chat');
    }

    public function test_assistant_message_uses_configured_groq_model_and_saves_history(): void
    {
        config([
            'ai.groq.api_key' => 'gsk_test_key',
            'ai.groq.model' => 'llama-3.3-70b-versatile',
            'ai.groq.fallback_models' => ['llama-3.1-8b-instant'],
        ]);

        Http::fake([
            'api.groq.com/*' => Http::response([
                'model' => 'llama-3.3-70b-versatile',
                'choices' => [
                    ['message' => ['content' => 'Here is the answer.']],
                ],
                'usage' => ['total_tokens' => 42],
            ]),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson('/assistant/message', [
                'message' => 'How does the dashboard route work?',
                'mode' => 'developer',
                'model' => 'auto',
            ])
            ->assertOk()
            ->assertJsonPath('answer', 'Here is the answer.')
            ->assertJsonPath('model', 'llama-3.3-70b-versatile')
            ->assertJsonPath('tokens_used', 42);

        $this->assertDatabaseHas('ai_conversations', [
            'user_id' => $user->id,
            'title' => 'How does the dashboard route work?',
        ]);

        $this->assertDatabaseHas('ai_messages', [
            'role' => 'assistant',
            'content' => 'Here is the answer.',
            'model' => 'llama-3.3-70b-versatile',
        ]);
    }
}
