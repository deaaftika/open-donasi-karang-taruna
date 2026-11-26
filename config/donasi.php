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

    // Ganti dengan data rekening asli sebelum dipakai.
    'methods' => [
        'transfer' => [
            'label' => 'Transfer bank',
            'detail' => [
                ['bank' => 'Bank Riau Kepri Syariah', 'number' => '0000000000', 'holder' => 'Karang Taruna Kec. Bengkalis'],
                ['bank' => 'BRI', 'number' => '0000000000', 'holder' => 'Karang Taruna Kec. Bengkalis'],
            ],
        ],
        'qris' => [
            'label' => 'QRIS',
            // Taruh gambar QRIS di public/images/qris.png
            'image' => 'images/qris.png',
        ],
        'ewallet' => [
            'label' => 'E-wallet (DANA / OVO / dll.)',
            'detail' => [
                ['bank' => 'DANA', 'number' => '08xxxxxxxxxx', 'holder' => 'Karang Taruna Kec. Bengkalis'],
                ['bank' => 'OVO', 'number' => '08xxxxxxxxxx', 'holder' => 'Karang Taruna Kec. Bengkalis'],
            ],
        ],
    ],
];
