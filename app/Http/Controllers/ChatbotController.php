<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $message = $request->input('message');

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('GROQ_API_KEY'),
            'Content-Type' => 'application/json',
        ])->post('https://api.groq.com/openai/v1/chat/completions', [
            'model' => 'llama-3.3-70b-versatile',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are Healthy Bites AI. Answer questions about nutrition, healthy eating, fitness, calories, meal plans, and healthy lifestyles.'
                ],
                [
                    'role' => 'user',
                    'content' => $message
                ]
            ],
            'temperature' => 0.7
        ]);

        if (!$response->successful()) {
            return response()->json([
                'response' => 'Groq API Error: ' . $response->body()
            ]);
        }

        $data = $response->json();

        return response()->json([
            'response' => $data['choices'][0]['message']['content']
                ?? 'No response received.'
        ]);
    }
}