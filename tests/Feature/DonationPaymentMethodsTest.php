<?php

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('halaman donasi menampilkan rekening BRI, DANA, dan gambar QRIS', function () {
    $program = Program::create([
        'title' => 'Bantuan Sosial',
        'category' => 'Sosial',
        'description' => 'Deskripsi program.',
        'target_amount' => 5000000,
        'status' => 'berjalan',
    ]);

    $response = $this->get(route('donasi.create', $program));

    $response->assertOk();
    $response->assertSee('0189 0105 3939 503');
    $response->assertSee('BRI');
    $response->assertSee('082170615064');
    $response->assertSee('DANA');
    $response->assertSee('GoPay');
    $response->assertSee('images/qris.jpg');
    $response->assertDontSee('0000000000');
    $response->assertDontSee('08xxxxxxxxxx');
});
