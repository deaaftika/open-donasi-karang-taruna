<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('navbar atas menampilkan menu utama dan tautan admin tidak terlihat oleh pengunjung umum', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertDontSee('Kembali ke portal');
    $response->assertSee('Beranda');
    $response->assertSee('Program');
    $response->assertSee('Cek donasi');
    $response->assertDontSee('Login Admin');
    $response->assertDontSee('Panel Admin');
});

test('tautan panel admin tampil di navbar khusus untuk admin yang sedang login', function () {
    $admin = User::factory()->create(['name' => 'Admin Open Donasi']);
    $admin->is_admin = true;
    $admin->save();

    $response = $this->actingAs($admin)->get(route('home'));

    $response->assertOk();
    $response->assertSee('Panel Admin');
    $response->assertSee(route('admin.dashboard'));
    $response->assertDontSee('<span class="nav-user">Admin Open Donasi</span>', false);
});

test('halaman login admin tetap dapat diakses langsung lewat url khusus', function () {
    $this->get(route('admin.login'))->assertOk();
});

test('menekan lihat website dari admin otomatis mengeluarkan sesi admin dan mengarahkan ke beranda', function () {
    $admin = User::factory()->create();
    $admin->is_admin = true;
    $admin->save();

    $this->actingAs($admin)
        ->post(route('admin.view-site'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});
