<?php

namespace Tests\Unit\Telegram;

use App\Exceptions\SportsApiException;
use App\Services\CricketService;
use App\Services\FootballService;
use App\Telegram\TelegramCommandHandler;
use Illuminate\Support\Carbon;
use Mockery;
use Tests\TestCase;

class TelegramCommandHandlerTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }

    public function test_start_command_returns_welcome_message(): void
    {
        $handler = new TelegramCommandHandler(
            Mockery::mock(CricketService::class),
            Mockery::mock(FootballService::class),
        );

        $reply = $handler->handleText('/start');

        $this->assertStringContainsString('Welcome to Sports Updates Bot', $reply);
        $this->assertStringContainsString('football today', $reply);
    }

    public function test_today_groups_cricket_matches_by_status(): void
    {
        $cricket = Mockery::mock(CricketService::class);
        $cricket->shouldReceive('todayMatches')->once()->andReturn(collect([
            [
                'name' => 'India vs England',
                'teams' => ['India', 'England'],
                'status' => 'live',
                'status_text' => 'Live',
                'starts_at' => null,
                'score' => [
                    ['inning' => 'India', 'runs' => 45, 'wickets' => 1, 'overs' => 7.3],
                ],
            ],
            [
                'name' => 'Sri Lanka vs Bangladesh',
                'teams' => ['Sri Lanka', 'Bangladesh'],
                'status' => 'upcoming',
                'status_text' => 'Match not started',
                'starts_at' => Carbon::parse('2026-06-28 14:00:00', 'UTC'),
                'score' => [],
            ],
            [
                'name' => 'Australia vs Pakistan',
                'teams' => ['Australia', 'Pakistan'],
                'status' => 'finished',
                'status_text' => 'Australia won by 5 wickets',
                'starts_at' => null,
                'score' => [],
            ],
        ]));

        $handler = new TelegramCommandHandler($cricket, Mockery::mock(FootballService::class));

        $reply = $handler->handleText('today');

        $this->assertStringContainsString('Live', $reply);
        $this->assertStringContainsString('Upcoming', $reply);
        $this->assertStringContainsString('Finished', $reply);
        $this->assertStringContainsString('India vs England', $reply);
        $this->assertStringContainsString('Australia won by 5 wickets', $reply);
    }

    public function test_dynamic_team_command_filters_by_country_and_gender(): void
    {
        $cricket = Mockery::mock(CricketService::class);
        $cricket->shouldReceive('matchesForTeam')->once()->with('south-africa', 'men')->andReturn(collect([
            [
                'name' => 'South Africa vs New Zealand',
                'teams' => ['South Africa', 'New Zealand'],
                'status' => 'live',
                'status_text' => 'Live',
                'starts_at' => null,
                'score' => [
                    ['inning' => 'South Africa', 'runs' => 120, 'wickets' => 3, 'overs' => 16.2],
                ],
            ],
        ]));

        $handler = new TelegramCommandHandler($cricket, Mockery::mock(FootballService::class));

        $reply = $handler->handleText('south-africa-men');

        $this->assertStringContainsString("South Africa Men's Team", $reply);
        $this->assertStringContainsString('South Africa vs New Zealand', $reply);
        $this->assertStringContainsString('120/3', $reply);
    }

    public function test_football_live_uses_live_filter(): void
    {
        $football = Mockery::mock(FootballService::class);
        $football->shouldReceive('matchesByStatus')->once()->with('live')->andReturn(collect([
            [
                'competition' => 'Premier League',
                'home' => 'Liverpool',
                'away' => 'Arsenal',
                'status' => 'live',
                'score' => ['home' => 1, 'away' => 1],
            ],
        ]));

        $handler = new TelegramCommandHandler(Mockery::mock(CricketService::class), $football);

        $reply = $handler->handleText('football live');

        $this->assertStringContainsString('Live Football', $reply);
        $this->assertStringContainsString('Liverpool vs Arsenal', $reply);
        $this->assertStringContainsString('1 - 1', $reply);
    }

    public function test_api_errors_are_returned_as_user_friendly_messages(): void
    {
        $cricket = Mockery::mock(CricketService::class);
        $cricket->shouldReceive('todayMatches')->once()->andThrow(SportsApiException::rateLimited());

        $handler = new TelegramCommandHandler($cricket, Mockery::mock(FootballService::class));

        $reply = $handler->handleText('today');

        $this->assertStringContainsString('Daily API limit reached.', $reply);
        $this->assertStringContainsString('Please try again tomorrow.', $reply);
    }
}
