<?php

namespace App\Telegram;

use App\Exceptions\SportsApiException;
use App\Services\CricketService;
use App\Services\FootballService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TelegramCommandHandler
{
    public function __construct(
        private readonly CricketService $cricket,
        private readonly FootballService $football,
    ) {
    }

    public function handleUpdate(array $update): ?string
    {
        $message = $update['message'] ?? $update['edited_message'] ?? null;
        $chatId = $message['chat']['id'] ?? null;
        $text = trim((string) ($message['text'] ?? ''));

        if (! $chatId || $text === '') {
            return null;
        }

        Log::info('Incoming Telegram message', [
            'chat_id' => $chatId,
            'text' => $text,
        ]);

        $reply = $this->handleText($text);

        $this->sendMessage($chatId, $reply);

        return $reply;
    }

    public function handleText(string $text): string
    {
        $command = $this->normalizeCommand($text);

        try {
            if (in_array($command, ['start', '/start'], true)) {
                return $this->welcomeMessage();
            }

            if (in_array($command, ['help', '/help'], true)) {
                return $this->helpMessage();
            }

            if ($command === 'today') {
                return $this->formatCricketToday($this->cricket->todayMatches());
            }

            if (Str::startsWith($command, 'football')) {
                return $this->handleFootballCommand($command);
            }

            if ($teamCommand = $this->parseTeamCommand($command)) {
                return $this->formatTeamMatches(
                    $teamCommand['country'],
                    $teamCommand['gender'],
                    $this->cricket->matchesForTeam($teamCommand['country'], $teamCommand['gender'])
                );
            }
        } catch (SportsApiException $exception) {
            return $exception->userMessage();
        }

        return "I didn't recognize that command.\n\n".$this->helpMessage();
    }

    private function handleFootballCommand(string $command): string
    {
        return match ($command) {
            'football today' => $this->formatFootballMatches('Today\'s Football', $this->football->todayMatches()),
            'football live' => $this->formatFootballMatches('Live Football', $this->football->matchesByStatus('live')),
            'football finished' => $this->formatFootballMatches('Finished Football', $this->football->matchesByStatus('finished')),
            default => "Unsupported football command.\n\n".$this->helpMessage(),
        };
    }

    private function parseTeamCommand(string $command): ?array
    {
        if (! preg_match('/^(?<country>[a-z]+(?:-[a-z]+)*)-(?<gender>men|women)$/', $command, $matches)) {
            return null;
        }

        return [
            'country' => $matches['country'],
            'gender' => $matches['gender'],
        ];
    }

    private function formatCricketToday(Collection $matches): string
    {
        if ($matches->isEmpty()) {
            return "🏏 Cricket Matches Today\n\nNo cricket matches today.";
        }

        $sections = [
            'live' => '🔴 Live',
            'upcoming' => '🟡 Upcoming',
            'finished' => '⚪ Finished',
            'abandoned' => '🚫 Abandoned',
            'no_result' => '⚪ No Result',
            'delayed' => '🟠 Delayed',
        ];

        $body = collect($sections)
            ->map(function (string $label, string $status) use ($matches): ?string {
                $group = $matches->where('status', $status)->values();

                if ($group->isEmpty()) {
                    return null;
                }

                return $label."\n\n".$group
                    ->map(fn (array $match): string => $this->formatCricketSummary($match))
                    ->implode("\n\n");
            })
            ->filter()
            ->implode("\n\n------------------\n\n");

        return "🏏 Cricket Matches Today\n\n".$body;
    }

    private function formatTeamMatches(string $country, string $gender, Collection $matches): string
    {
        $countryLabel = Str::of($country)->replace('-', ' ')->title();
        $genderLabel = Str::of($gender)->title();
        $teamLabel = $countryLabel.' '.$genderLabel."'s Team";

        if ($matches->isEmpty()) {
            return "No {$countryLabel} {$gender}'s match today.";
        }

        return '🏏 '.$teamLabel."\n\n".$matches
            ->map(function (array $match): string {
                $score = collect($match['score'])
                    ->map(function (array $score): string {
                        $line = $score['inning']."\n".$this->scoreLine($score);

                        if ($score['overs'] !== null) {
                            $line .= "\nOvers: ".$score['overs'];
                        }

                        return $line;
                    })
                    ->implode("\n\n");

                return implode("\n\n", array_filter([
                    $match['name'],
                    $this->statusLabel($match['status']),
                    $score ? "Score\n\n".$score : $match['status_text'],
                ]));
            })
            ->implode("\n\n------------------\n\n");
    }

    private function formatFootballMatches(string $title, Collection $matches): string
    {
        if ($matches->isEmpty()) {
            return "⚽ {$title}\n\nNo matches found.";
        }

        return "⚽ {$title}\n\n".$matches
            ->groupBy('competition')
            ->map(function (Collection $competitionMatches, string $competition): string {
                return $competition."\n\n".$competitionMatches
                    ->map(function (array $match): string {
                        $score = $this->footballScore($match);

                        return trim($match['home'].' vs '.$match['away']."\n".$this->statusLabel($match['status']).($score ? "\n".$score : ''));
                    })
                    ->implode("\n\n");
            })
            ->implode("\n\n------------------\n\n");
    }

    private function formatCricketSummary(array $match): string
    {
        if ($match['status'] === 'finished') {
            return $match['status_text'];
        }

        $score = collect($match['score'])
            ->map(fn (array $score): string => $score['inning'].': '.$this->scoreLine($score))
            ->implode("\n");

        if ($score) {
            return $match['name']."\n".$score;
        }

        if ($match['starts_at']) {
            return $match['name']."\n".$match['starts_at']->timezone(config('app.timezone'))->format('g:i A');
        }

        return $match['name']."\n".$match['status_text'];
    }

    private function scoreLine(array $score): string
    {
        if ($score['runs'] === null) {
            return 'Score unavailable';
        }

        return $score['runs'].'/'.($score['wickets'] ?? 0);
    }

    private function footballScore(array $match): ?string
    {
        if (! $match['score'] || $match['score']['home'] === null || $match['score']['away'] === null) {
            return null;
        }

        return $match['score']['home'].' - '.$match['score']['away'];
    }

    private function statusLabel(string $status): string
    {
        return match ($status) {
            'live' => '🔴 Live',
            'upcoming' => '🟡 Upcoming',
            'finished' => '⚪ Finished',
            'abandoned' => '🚫 Abandoned',
            'no_result' => '⚪ No Result',
            'delayed' => '🟠 Delayed',
            default => Str::headline($status),
        };
    }

    private function welcomeMessage(): string
    {
        return <<<'TEXT'
🏏 Welcome to Sports Updates Bot

Available commands:

today
india-men
india-women
australia-men
england-men
pakistan-men
bangladesh-men
sri-lanka-men
south-africa-men
new-zealand-men
football today
football live
football finished
help
TEXT;
    }

    private function helpMessage(): string
    {
        return <<<'TEXT'
Supported commands:

/start
help
today
{country}-men
{country}-women
football today
football live
football finished

Examples:
india-men
england-women
south-africa-men
TEXT;
    }

    private function normalizeCommand(string $text): string
    {
        $text = Str::of($text)
            ->before('@')
            ->lower()
            ->replaceMatches('/\s+/', ' ')
            ->trim()
            ->toString();

        return ltrim($text, '/');
    }

    private function sendMessage(int|string $chatId, string $reply): void
    {
        $token = config('services.telegram.bot_token');

        if (! $token) {
            Log::warning('Telegram bot token missing; reply not sent', ['chat_id' => $chatId]);

            return;
        }

        Log::info('Telegram reply', [
            'chat_id' => $chatId,
            'text' => $reply,
        ]);

        try {
            $response = Http::timeout(10)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $reply,
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true,
            ]);
        } catch (ConnectionException $exception) {
            Log::warning('Telegram reply connection failed', [
                'chat_id' => $chatId,
                'message' => $exception->getMessage(),
            ]);

            return;
        }

        if ($response->failed()) {
            Log::warning('Telegram reply failed', [
                'chat_id' => $chatId,
                'status' => $response->status(),
                'body' => Str::limit($response->body(), 500),
            ]);
        }
    }
}
