<?php

namespace App\Services\AI;

use Illuminate\Support\Str;

class AiAssistantService
{
    public function __construct(
        private readonly GroqService $llm,
        private readonly CodebaseContextService $context,
    ) {
    }

    public function availableModels(): array
    {
        return $this->llm->getConfiguredModels();
    }

    public function answer(string $message, string $mode = 'developer', ?string $model = null, array $history = []): array
    {
        $useFallbackModels = blank($model) || $model === 'auto';
        $this->llm->preferModel($useFallbackModels ? null : $model, $useFallbackModels);

        $context = $mode === 'developer' ? $this->context->relevantContext($message) : [];

        // Check if the query is about cricket, and if so, fetch live data from the CricketScoreService
        $liveCricket = null;
        if (Str::contains(strtolower($message), ['cricket', 'match', 'matches', 'score', 'scores', 't20', 'odi', 'world cup'])) {
            try {
                if (class_exists('Modules\CricketModule\Services\CricketScoreService')) {
                    $cricketService = app('Modules\CricketModule\Services\CricketScoreService');
                    $liveCricket = $cricketService->data();
                }
            } catch (\Throwable $exception) {
                // Fail silently to ensure the assistant continues functioning
            }
        }

        // Web Search Integration:
        // Execute web search if the mode is 'assistant' (General Help) OR if the query is fact-seeking about real-time events
        $searchResults = [];
        $lowerMessage = strtolower($message);
        $shouldSearch = $mode === 'assistant' || (
            !Str::contains($lowerMessage, ['code', 'function', 'class', 'error', 'debug', 'laravel', 'php', 'controller']) &&
            Str::contains($lowerMessage, ['today', 'current', 'latest', 'weather', 'score', 'scores', 'match', 'matches', 'macthes', 'news', 'price', 'rate', 't20', 'world cup', 'cricket', 'football', 'who', 'what', 'where', 'when', 'how', 'game', 'play', 'fixture', 'fixtures'])
        );

        if ($shouldSearch) {
            try {
                $searchService = app(WebSearchService::class);
                $searchResults = $searchService->search($message);
            } catch (\Throwable $exception) {
                // Fail silently
            }
        }

        $messages = $this->messages($message, $mode, $context, $history, $liveCricket, $searchResults);
        $result = $this->llm->chat($messages);

        return [
            'answer' => $result['content'],
            'model' => $result['model'],
            'tokens_used' => $result['tokens_used'],
            'context' => collect($context)->pluck('path')->all(),
        ];
    }

    private function messages(string $message, string $mode, array $context, array $history, ?array $liveCricket = null, array $searchResults = []): array
    {
        $system = config("ai.system_prompts.{$mode}", config('ai.system_prompts.assistant'));

        if ($context) {
            $system .= "\n\nRelevant codebase context:\n".$this->formatContext($context);
        }

        if ($liveCricket && !empty($liveCricket['series']['matches'])) {
            $system .= "\n\nLive Cricket Series Info (Real-time data fetched from CricAPI):\n";
            $system .= "Series Name: " . ($liveCricket['series']['name'] ?? 'Cricket Series') . "\n";
            $system .= "Status: " . ($liveCricket['series']['status'] ?? 'live') . "\n";
            $system .= "Matches schedule and latest scores:\n";
            foreach ($liveCricket['series']['matches'] as $match) {
                $teamsStr = collect($match['teams'] ?? [])->join(' vs ') ?: (($match['teamInfo'][0]['name'] ?? 'Team A').' vs '.($match['teamInfo'][1]['name'] ?? 'Team B'));
                $system .= "- Match: " . ($match['name'] ?? $teamsStr) . " ({$teamsStr})\n";
                $system .= "  Status/Score: " . ($match['status'] ?? 'Scheduled') . "\n";
                $system .= "  Date: " . ($match['date'] ?? $match['dateTimeGMT'] ?? 'TBA') . "\n";
                $system .= "  Venue: " . ($match['venue'] ?? 'TBA') . "\n";
            }
        }

        if (!empty($searchResults)) {
            $system .= "\n\nWeb Search Results (Real-time search results from the internet):\n";
            foreach ($searchResults as $res) {
                $system .= "- Title: {$res['title']}\n";
                $system .= "  URL: {$res['url']}\n";
                $system .= "  Snippet: {$res['snippet']}\n";
            }
            $system .= "\nUse the web search results above to answer the user's question with up-to-date and accurate real-time information. Cite URLs or sources when relevant, and provide a direct answer in a beautiful and structured format (using lists, emojis, bold text, etc., as appropriate). Do not suggest codebase edits or display code blocks unless requested.";
        }

        $messages = [['role' => 'system', 'content' => $system]];

        foreach (array_slice($history, -1 * (int) config('ai.history_limit', 10)) as $item) {
            if (isset($item['role'], $item['content']) && in_array($item['role'], ['user', 'assistant'], true)) {
                $messages[] = [
                    'role' => $item['role'],
                    'content' => Str::limit((string) $item['content'], 4000, "\n..."),
                ];
            }
        }

        $messages[] = ['role' => 'user', 'content' => $message];

        return $messages;
    }

    private function formatContext(array $context): string
    {
        return collect($context)
            ->map(fn (array $item): string => "File: {$item['path']}\n```php\n{$item['snippet']}\n```")
            ->implode("\n\n");
    }
}
