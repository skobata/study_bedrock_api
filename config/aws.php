<?php

return [
    'bedrock' => [
        'key' => env('AWS_BEDROCK_ACCESS_KEY_ID'),
        'secret' => env('AWS_BEDROCK_SECRET_ACCESS_KEY'),
        'region' => env('AWS_BEDROCK_REGION'),
        'model_id' => [
            'nova2lite' => env('AWS_BEDROCK_MODEL_ID_NOVA2LITE'),
        ],
    ],
];
