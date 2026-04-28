<?php

return [
    /*
    |--------------------------------------------------------------------------
    | AI-assisted consultation summary
    |--------------------------------------------------------------------------
    |
    | When enabled, AiConsultationSummaryService generates a ~150-word
    | clinical summary of each consultation's answers and stores it on the
    | order so the prescriber has context at a glance.
    |
    | This is an ASSISTIVE feature — the prescriber remains the responsible
    | clinician. No automatic approvals happen based on the summary.
    */

    'enabled' => (bool) env('AI_ENABLED', false),

    'provider' => env('AI_PROVIDER', 'stub'), // anthropic | openai | stub

    'anthropic' => [
        'api_key' => env('ANTHROPIC_API_KEY'),
        // Current production model. Override via env if Anthropic rotates.
        'model' => env('ANTHROPIC_MODEL', 'claude-opus-4-6'),
    ],

    'openai' => [
        'api_key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-4o'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Retry on failure — how many times should the job try again if the AI
    | API times out / 5xx's? Leave at 3 — LLM providers occasionally hiccup.
    |--------------------------------------------------------------------------
    */
    'job_tries' => (int) env('AI_JOB_TRIES', 3),
];
