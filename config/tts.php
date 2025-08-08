<?php
return [
    'azure' => [
        'en-US' => [
            'en-US-AriaNeural' => [
                'name' => 'Aria',
                'styles' => ['chat', 'cheerful', 'empathetic', 'excited', 'friendly', 'hopeful', 'shouting', 'whispering'],
                'default_style' => 'friendly'
            ],
             'en-US-AvaMultilingualNeural' => [
                'name' => 'Ava-en-US',
                'styles' => ['pleasant','friendly','caring'],
                'default_style' => 'pleasant'
             ],
            'en-US-GuyNeural' => [
                'name' => 'Guy',
                'styles' => ['chat', 'cheerful', 'newscast'],
                'default_style' => 'cheerful'
            ]
        ],
        'en-IN' => [
            'en-IN-AaravNeural' => [
                'name' => 'Aarav',
                'styles' => [], // Add styles if available
            ],
            'en-IN-AashiNeural' => [
                'name' => 'Aashi',
                'styles' => [],
            ],
            'en-IN-AriaNeural' => [
                'name' => 'Aria (Indian)',
                'styles' => ['chat', 'cheerful']
            ],
            'en-IN-SeraphinaMultilingualNeural' => [
                'name' => 'Seraphina',
                'styles' => ['chat', 'cheerful', 'empathetic', 'excited']
            ],
            'en-IN-AvaMultilingualNeural' => [
                'name' => 'Ava-en-IN',
                'styles' => ['pleasant','friendly','caring'],
                'default_style' => 'pleasant'
             ],
        ],
        'hi-IN' => [
            'hi-IN-SwaraNeural' => [
                'name' => 'Swara',
                'styles' => ['chat', 'cheerful', 'calm']
            ]
        ]
    ],
    'vits' => [
        'en' => ['default'],
        'hi' => ['male', 'female'],
    ],
];
