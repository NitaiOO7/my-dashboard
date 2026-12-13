<?php

namespace App\Services\AI;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GroqService
{
    protected string $provider;
    protected string $apiKey;
    protected string $baseUrl;
    protected string $model;
    protected array $fallbackModels;
    protected bool $useFallbackModels = true;
    protected ?string $lastModel = null;
    protected int $timeout;

    public function __construct()
    {
        $this->provider = config('ai.provider', 'groq');
        $this->apiKey = (string) config("ai.{$this->provider}.api_key", '');
        $this->baseUrl = rtrim((string) config("ai.{$this->provider}.base_url", ''), '/');
        $this->model = (string) config("ai.{$this->provider}.model", '');
        $this->fallbackModels = config("ai.{$this->provider}.fallback_models", []);
        $this->timeout = (int) config("ai.{$this->provider}.timeout", 60);
    }

    public function chat(array $messages, ?int $maxTokens = null, ?float $temperature = null): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('AI service is not configured. Add your free Groq API key to GROQ_API_KEY.');
        }

        $maxTokens ??= (int) config('ai.max_tokens', 2048);
        $temperature ??= (float) config('ai.temperature', 0.7);
        $lastError = null;

        foreach ($this->modelsToTry() as $model) {
            try {
                $response = Http::withToken($this->apiKey)
                    ->timeout($this->timeout)
                    ->acceptJson()
                    ->post("{$this->baseUrl}/chat/completions", [
                        'model' => $model,
                        'messages' => $messages,
                        'max_tokens' => $maxTokens,
                        'temperature' => $temperature,
                    ]);
            } catch (ConnectionException $exception) {
                Log::error('AI provider connection failed', [
                    'provider' => $this->provider,
                    'model' => $model,
                    'error' => $exception->getMessage(),
                ]);

                throw new RuntimeException('Could not connect to AI service. Please try again shortly.');
            }

            if ($response->failed()) {
                $lastError = $this->formatApiError($response->status(), $response->body(), $model);

                Log::error('AI provider API error', [
                    'provider' => $this->provider,
                    'model' => $model,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                if ($this->shouldTryNextModel($response->status(), $response->body())) {
                    continue;
                }

                throw new RuntimeException($lastError);
            }

            $data = $response->json();
            $this->lastModel = $data['model'] ?? $model;

            return [
                'content' => $data['choices'][0]['message']['content'] ?? 'No response generated.',
                'tokens_used' => $data['usage']['total_tokens'] ?? 0,
                'model' => $this->lastModel,
            ];
        }

        throw new RuntimeException($lastError ?? 'No configured AI model is currently available.');
    }

    public function preferModel(?string $model, bool $useFallbackModels = true): void
    {
        $allModels = collect(array_merge([$this->model], $this->fallbackModels))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $this->useFallbackModels = $useFallbackModels;

        if ($model && in_array($model, $allModels, true)) {
            $this->model = $model;
        }
    }

    public function getConfiguredModels(): array
    {
        return $this->modelsToTry();
    }

    public function getLastModel(): ?string
    {
        return $this->lastModel;
    }

    public function isConfigured(): bool
    {
        return $this->apiKey !== '' && $this->baseUrl !== '' && $this->model !== '';
    }

    protected function modelsToTry(): array
    {
        if (! $this->useFallbackModels) {
            return [$this->model];
        }

        return collect(array_merge([$this->model], $this->fallbackModels))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    protected function shouldTryNextModel(int $status, string $body): bool
    {
        if (! $this->useFallbackModels) {
            return false;
        }

        if (in_array($status, [400, 404, 429, 503], true)) {
            return true;
        }

        $body = strtolower($body);

        return str_contains($body, 'model')
            && (
                str_contains($body, 'decommissioned')
                || str_contains($body, 'deprecated')
                || str_contains($body, 'not found')
                || str_contains($body, 'not available')
                || str_contains($body, 'does not exist')
                || str_contains($body, 'rate limit')
            );
    }

    protected function formatApiError(int $status, string $body, string $model): string
    {
        $message = data_get(json_decode($body, true), 'error.message');

        return "AI service error: {$status} while using model `{$model}`".($message ? ". {$message}" : '.');
    }
}
