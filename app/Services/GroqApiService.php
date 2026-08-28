<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GroqApiService
{
    private string $apiKey;
    private string $model;
    private string $baseUrl = 'https://api.groq.com/openai/v1/chat/completions';

    public function __construct()
    {
        $this->apiKey = config('services.groq.key', '');
        $this->model  = config('services.groq.model', 'llama-3.3-70b-versatile');
    }

    /**
     * Generate content using Groq API.
     *
     * @throws RuntimeException on API error or empty key
     */
    public function generate(string $prompt): string
    {
        if (empty($this->apiKey)) {
            throw new RuntimeException('GROQ_API_KEY belum dikonfigurasi di file .env');
        }

        try {
            $response = Http::withToken($this->apiKey)
                ->timeout(120)
                ->retry(2, 3000, function ($exception) {
                    // Only retry on connection errors, not on API 4xx errors
                    return $exception instanceof ConnectionException;
                })
                ->post($this->baseUrl, [
                    'model'       => $this->model,
                    'messages'    => [
                        [
                            'role'    => 'system',
                            'content' => 'Anda adalah asisten pendidikan profesional yang ahli dalam membuat dokumen administrasi guru sesuai standar Kurikulum Merdeka Indonesia. Buatlah dokumen yang lengkap, terstruktur, formal, dan siap cetak. Gunakan Bahasa Indonesia yang baku dan formal.',
                        ],
                        [
                            'role'    => 'user',
                            'content' => $prompt,
                        ],
                    ],
                    'temperature' => 0.7,
                    'max_tokens'  => 4096,
                ]);

        } catch (ConnectionException $e) {
            Log::error('Groq API Connection Timeout', ['message' => $e->getMessage()]);
            throw new RuntimeException('Koneksi ke Groq API timeout. Periksa koneksi internet Anda dan coba lagi.');
        }

        if ($response->failed()) {
            $status = $response->status();
            $body   = $response->body();

            Log::error('Groq API Error', ['status' => $status, 'body' => $body]);

            $message = match (true) {
                $status === 401 => 'API Key Groq tidak valid. Periksa GROQ_API_KEY di file .env.',
                $status === 429 => 'Rate limit Groq API terlampaui. Tunggu beberapa saat lalu coba lagi.',
                $status >= 500  => 'Server Groq API sedang bermasalah. Coba lagi nanti.',
                default         => 'Gagal menghubungi Groq API (HTTP ' . $status . ').',
            };

            throw new RuntimeException($message);
        }

        $data    = $response->json();
        $content = $data['choices'][0]['message']['content'] ?? null;

        if (empty($content)) {
            throw new RuntimeException('Response dari Groq API tidak valid atau kosong.');
        }

        return $content;
    }
}
