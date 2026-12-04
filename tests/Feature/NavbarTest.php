<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('navbar atas menampilkan menu utama dan tombol login admin tanpa portal bar', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertDontSee('Kembali ke portal');
    $response->assertSee('Beranda');
    $response->assertSee('Program');
    $response->assertSee('Cek donasi');
    $response->assertSee('Login Admin');
    $response->assertSee(route('admin.login'));
});
