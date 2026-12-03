<?php

return [
    // URL website induk
    'portal_url' => env('DONASI_PORTAL_URL', 'https://karangtaruna.labsipolbeng.my.id/'),
    'portal_name' => 'Karang Taruna Kecamatan Bengkalis',

    'categories' => ['Bencana', 'Sosial', 'Pendidikan', 'Sedekah'],

    // Nominal minimum donasi (Rp). Atur sesuai kesepakatan tim.
    'min_amount' => (int) env('DONASI_MIN_AMOUNT', 10000),
        // Batas penyaluran tunai (Rp). 0 = tanpa batas. Atur sesuai kesepakatan dengan pengurus.
    'cash_limit' => (int) env('DONASI_CASH_LIMIT', 0),

    'methods' => [
        'transfer' => [
            'label' => 'Transfer bank',
            'detail' => [
                ['bank' => 'BRI', 'number' => '0189 0105 3939 503', 'holder' => 'Karang Taruna Kec. Bengkalis'],
            ],
        ],
        'qris' => [
            'label' => 'QRIS',
            'image' => 'images/qris.jpg',
        ],
        'ewallet' => [
            'label' => 'E-wallet (DANA / GoPay)',
            'detail' => [
                ['bank' => 'DANA / GoPay', 'number' => '082170615064', 'holder' => 'Karang Taruna Kec. Bengkalis'],
            ],
        ],
    ],
];
