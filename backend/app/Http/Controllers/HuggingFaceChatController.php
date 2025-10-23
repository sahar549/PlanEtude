<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;

class HuggingFaceChatController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate(['message' => 'required|string']);

        $client = new Client();

        $hfApiKey = env('HF_API_KEY');
        $modelUrl = env('HF_MODEL_URL');

        try {
            $response = $client->post($modelUrl, [
                'headers' => [
                    'Authorization' => "Bearer {$hfApiKey}",
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'inputs' => $request->message,
                    'parameters' => [
                        'max_new_tokens' => 100,
                        'temperature' => 0.7,
                    ],
                ],
            ]);

            $data = json_decode($response->getBody(), true);

            // Pour DialoGPT, la réponse générée est souvent dans $data[0]['generated_text']
            $reply = $data[0]['generated_text'] ?? 'Je n\'ai pas compris.';

            return response()->json([
                'ok' => true,
                'output' => trim($reply),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'ok' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
