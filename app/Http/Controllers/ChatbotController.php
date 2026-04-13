<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'messages'           => 'required|array|min:1',
            'messages.*.role'    => 'required|in:user,assistant',
            'messages.*.content' => 'required|string|max:4000',
            'temperature'        => 'nullable|numeric|min:0|max:1',
        ]);

        $apiKey = config('services.groq.key');

        if (!$apiKey) {
            return response()->json([
                'error' => 'AI service is not configured.'
            ], 503);
        }

        // Prepend system prompt
        $messages = array_merge([
            [
                'role'    => 'system',
                'content' => 'Kamu adalah asisten AI RELOOP, platform thrift fashion berkelanjutan di Indonesia. ' .
                             'Bantu pengguna dengan pertanyaan seputar fashion, thrifting, perawatan pakaian, ' .
                             'styling outfit, dan cara menggunakan platform RELOOP. ' .
                             'Jawab dalam Bahasa Indonesia yang ramah, singkat, dan informatif. ' .
                             'Jika ada pertanyaan di luar topik fashion/thrift/RELOOP, tetap bantu dengan sopan.',
            ]
        ], $request->messages);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type'  => 'application/json',
            ])->timeout(30)->post('https://api.groq.com/openai/v1/chat/completions', [
                'model'       => 'llama-3.3-70b-versatile',
                'messages'    => $messages,
                'temperature' => $request->input('temperature', 0.7),
                'max_tokens'  => 1024,
                'stream'      => false,
            ]);

            if ($response->failed()) {
                $error = $response->json('error.message', 'AI request failed');
                return response()->json(['error' => $error], $response->status());
            }

            $content = $response->json('choices.0.message.content');

            if (!$content) {
                return response()->json(['error' => 'Tidak ada respons dari AI.'], 500);
            }

            return response()->json(['message' => $content]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal menghubungi layanan AI. Coba lagi.'
            ], 500);
        }
    }
}