<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'message' => 'required|string|max:3000',
        ]);

        $text = "📩 Новое сообщение с сайта\n\n"
            . "👤 Имя: {$validated['name']}\n"
            . "📧 Email: {$validated['email']}\n\n"
            . "💬 Сообщение:\n{$validated['message']}";

        $response = Http::post(
            'https://api.telegram.org/bot' . config('services.telegram.bot_token') . '/sendMessage',
            [
                'chat_id' => config('services.telegram.chat_id'),
                'text' => $text,
            ]
        );

        if (!$response->successful() || !$response->json('ok')) {
            return response()->json([
                'success' => false,
                'message' => 'Не вдалося надіслати повідомлення.'
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Повідомлення успішно надіслано!'
        ]);
        
    }
}
