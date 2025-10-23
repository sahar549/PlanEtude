<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        $userMessage = $request->input('message');

        $response = Http::withToken(env('HF_API_TOKEN')) // Ton token HuggingFace
            ->post('https://api.ai.prod.eu-central-1.aws.ml.hana.ondemand.com/v2/inference/deployments/deacea34f8a1ecca/chat/completions?api-version=2023-05-15', [
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $userMessage
                    ]
                ]
            ]);

        $botReply = $response->json()['choices'][0]['message']['content'] ?? 'No response';

        return response()->json(['reply' => $botReply]);
    }
}
