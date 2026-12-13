<?php

return [
    'provider' => env('AI_PROVIDER', 'groq'),

    'groq' => [
        'api_key' => env('GROQ_API_KEY', ''),
        'base_url' => env('GROQ_BASE_URL', 'https://api.groq.com/openai/v1'),
        'model' => env('GROQ_MODEL', 'llama-3.3-70b-versatile'),
        'fallback_models' => array_filter(array_map('trim', explode(',', env(
            'GROQ_FALLBACK_MODELS',
            'llama-3.3-70b-versatile,llama-3.1-8b-instant,gemma2-9b-it,openai/gpt-oss-20b,openai/gpt-oss-120b'
        )))),
        'timeout' => env('GROQ_TIMEOUT', 60),
    ],

    'openai' => [
        'api_key' => env('OPENAI_API_KEY', ''),
        'base_url' => env('OPENAI_BASE_URL', 'https://api.openai.com/v1'),
        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
        'fallback_models' => [],
        'timeout' => env('OPENAI_TIMEOUT', 60),
    ],

    'max_tokens' => env('AI_MAX_TOKENS', 2048),
    'temperature' => env('AI_TEMPERATURE', 0.7),
    'context_chunks' => env('AI_CONTEXT_CHUNKS', 5),
    'history_limit' => env('AI_HISTORY_LIMIT', 10),

    'index_paths' => [
        'app/Http/Controllers',
        'app/Models',
        'app/Services',
        'Modules',
        'routes',
        'database/migrations',
        'resources/views',
    ],

    'index_extensions' => ['php', 'blade.php'],
    'chunk_size' => 1500,
    'chunk_overlap' => 200,

    'system_prompts' => [
        'assistant' => 'You are Nitai OS Assistant, a practical AI helper inside a Laravel personal dashboard. Answer general questions clearly and help with planning, debugging, writing, and coding. If live data (such as cricket scores or schedules) is provided in the context, use it to answer the user\'s question directly, clearly, and concisely.',
        'developer' => 'You are Nitai OS Assistant, a senior Laravel architect for this codebase. Use the provided code context when relevant. Reference file paths, explain tradeoffs, and produce production-ready Laravel code that fits the existing project style. IMPORTANT: If the user\'s query is a general question (such as asking for sports scores, cricket match info, dates, or other non-programming questions) and they do NOT ask for code implementation, do NOT write code, make suggestions to modify files, or explain codebase implementation. Instead, answer their question directly using the provided live context or general knowledge.',
    ],
];
