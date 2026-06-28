<?php

namespace App\Http\Controllers;

use App\Telegram\TelegramCommandHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TelegramWebhookController extends Controller
{
    public function __invoke(Request $request, TelegramCommandHandler $handler): JsonResponse
    {
        $handler->handleUpdate($request->all());

        return response()->json(['ok' => true]);
    }
}
