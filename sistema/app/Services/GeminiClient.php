<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiClient
{
    public function send(string $prompt, ?string $model = null): array
    {
        $key = config('ia.gemini.key');

        if (! $key) {
            throw new RuntimeException("Chave da API do Gemini n\u{00E3}o configurada no .env.");
        }

        $model = $model ?: config('ia.gemini.model');
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode($model) . ':generateContent';

        $corpo = [
            'contents' => [
                ['role' => 'user', 'parts' => [['text' => $prompt]]],
            ],
            'generationConfig' => [
                'maxOutputTokens' => config('ia.gemini.max_tokens'),
            ],
        ];

        $response = null;

        for ($tentativa = 1; $tentativa <= 3; $tentativa++) {
            $response = Http::withHeaders([
                'x-goog-api-key' => $key,
            ])->acceptJson()->timeout(60)->post($url, $corpo);

            if (! in_array($response->status(), [500, 503], true)) {
                break;
            }

            if ($tentativa < 3) {
                sleep($tentativa * 3);
            }
        }

        if ($response->failed()) {
            $mensagem = $response->json('error.message') ?? ('Erro HTTP ' . $response->status());
            throw new RuntimeException('Gemini (' . $response->status() . '): ' . $mensagem);
        }

        $texto = collect($response->json('candidates.0.content.parts', []))
            ->pluck('text')
            ->filter()
            ->implode("\n");

        if ($texto === '') {
            $motivo = $response->json('candidates.0.finishReason')
                ?? $response->json('promptFeedback.blockReason')
                ?? 'sem motivo informado';
            throw new RuntimeException('Resposta vazia do Gemini (' . $motivo . ').');
        }

        return [
            'text' => $texto,
            'model' => $model,
            'input_tokens' => $response->json('usageMetadata.promptTokenCount'),
            'output_tokens' => $response->json('usageMetadata.candidatesTokenCount'),
        ];
    }
}