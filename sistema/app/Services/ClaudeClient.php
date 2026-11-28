<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class ClaudeClient
{
    public function send(string $prompt, ?string $model = null): array
    {
        $key = config('ia.anthropic.key');

        if (! $key) {
            throw new RuntimeException("Chave da API da Anthropic n\u{00E3}o configurada no .env.");
        }

        $model = $model ?: config('ia.anthropic.model');

        $response = Http::withHeaders([
            'x-api-key' => $key,
            'anthropic-version' => config('ia.anthropic.version'),
        ])->acceptJson()->timeout(90)->post('https://api.anthropic.com/v1/messages', [
            'model' => $model,
            'max_tokens' => config('ia.anthropic.max_tokens'),
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);

        if ($response->failed()) {
            $mensagem = $response->json('error.message') ?? ('Erro HTTP ' . $response->status());
            throw new RuntimeException('Anthropic (' . $response->status() . '): ' . $mensagem);
        }

        $texto = collect($response->json('content', []))
            ->where('type', 'text')
            ->pluck('text')
            ->implode("\n");

        return [
            'text' => $texto,
            'model' => $response->json('model') ?? $model,
            'input_tokens' => $response->json('usage.input_tokens'),
            'output_tokens' => $response->json('usage.output_tokens'),
        ];
    }
}