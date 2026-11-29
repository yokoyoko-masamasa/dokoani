<?php

// 料金プラン。DB には持たない。料金が変わったらここを直す
return [
    // 料金を調べた日。画面の注意書きに出す
    'checked_at' => '2026-11-29',

    // キーは streaming_services.tmdb_provider_id
    'services' => [
        // Netflix
        8 => [
            'source_url' => 'https://help.netflix.com/ja/node/24926/jp',
            'plans' => [
                'ads' => ['name' => '広告つきスタンダード', 'price' => 890],
                'standard' => ['name' => 'スタンダード', 'price' => 1590],
                'premium' => ['name' => 'プレミアム', 'price' => 2290],
            ],
        ],

        // Amazon Prime Video
        9 => [
            'source_url' => 'https://www.amazon.co.jp/gp/help/customer/display.html?nodeId=G34EUPKVMYFW8N2U',
            'plans' => [
                'monthly' => ['name' => '月間プラン（Prime Video 含む）', 'price' => 600],
                'yearly' => ['name' => '年間プラン', 'price' => 492, 'note' => '年額5,900円÷12を切り上げ'],
            ],
        ],

        // FOD
        2683 => [
            'source_url' => 'https://selectra.jp/streaming/fod',
            'plans' => [
                'light' => ['name' => '広告付きライトコース', 'price' => 976],
                'standard' => ['name' => 'スタンダードコース', 'price' => 1320],
                'point_max' => ['name' => 'ポイントMAXコース', 'price' => 2090],
            ],
        ],

        // Hulu
        15 => [
            'source_url' => 'https://www.hulu.jp/static/legal/act/',
            'plans' => [
                'standard' => ['name' => '見放題プラン', 'price' => 1320],
            ],
        ],

        // U-NEXT
        84 => [
            'source_url' => 'https://help.unext.jp/guide/detail/types-of-service-plan',
            'plans' => [
                'monthly' => ['name' => '月額プラン', 'price' => 2189],
            ],
        ],

        // Disney+
        337 => [
            'source_url' => 'https://www.disneyplus.com/ja-jp',
            'plans' => [
                'standard' => ['name' => 'スタンダード', 'price' => 1250],
                'premium' => ['name' => 'プレミアム', 'price' => 1670],
            ],
        ],
    ],
];
