<?php

return [
    'anthropic' => [
        'key' => env('ANTHROPIC_API_KEY'),
        'model' => env('ANTHROPIC_MODEL', 'claude-haiku-5-5'),
        'version' => '2023-06-01',
        'max_tokens' => (int) env('ANTHROPIC_MAX_TOKENS', 1024),
    ],

    'gemini' => [
        'key' => env('GEMINI_API_KEY'),
        'model' => env('GEMINI_MODEL', 'gemini-3.5-flash'),
        'max_tokens' => (int) env('GEMINI_MAX_TOKENS', 4096),
    ],

    'max_runs_per_day' => (int) env('IA_MAX_RUNS_PER_DAY', 20),
];