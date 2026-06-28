<?php

namespace Tests\Feature;

use Tests\TestCase;

class TelegramWebhookTest extends TestCase
{
    public function test_webhook_accepts_help_message(): void
    {
        $response = $this->postJson('/api/telegram/webhook', [
            'message' => [
                'chat' => ['id' => 12345],
                'text' => 'help',
            ],
        ]);

        $response->assertOk()->assertJson(['ok' => true]);
    }
}
