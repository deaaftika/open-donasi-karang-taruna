<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('halaman masuk dan daftar dapat dibuka dengan tampilan yang sesuai', function () {
    $this->get(route('user.login'))
        ->assertOk()
        ->assertSee('Masuk ke Open Donasi')
        ->assertSee('Email atau nomor HP')
        ->assertSee('Belum punya akun?')
        ->assertSee('Daftar');

    $this->get(route('user.register'))
        ->assertOk()
        ->assertSee('Daftar ke Open Donasi')
        ->assertSee('Sudah punya akun?');
});

test('pengguna dapat mendaftar dengan nomor hp dan masuk kembali', function () {
    $register = $this->post(route('user.register.submit'), [
        'name' => 'Budi Santoso',
        'identifier' => '081234567890',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ]);

    $register->assertRedirect(route('home'));
    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', [
        'name' => 'Budi Santoso',
        'phone' => '081234567890',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Akun')
        ->assertSee(route('user.account'))
        ->assertDontSee('Keluar');

    $this->get(route('user.account'))
        ->assertOk()
        ->assertSee('Budi Santoso')
        ->assertSee('081234567890')
        ->assertSee('Keluar');

    $this->post(route('user.logout'))->assertRedirect(route('home'));
    $this->assertGuest();

    $login = $this->post(route('user.login.submit'), [
        'identifier' => '081234567890',
        'password' => 'rahasia123',
    ]);

    $login->assertRedirect(route('home'));
    $this->assertAuthenticated();
});

test('admin yang masuk lewat halaman masuk langsung diarahkan ke dashboard admin', function () {
    $admin = User::factory()->create([
        'email' => 'admin@karangtaruna.test',
        'password' => 'rahasia123',
    ]);
    $admin->is_admin = true;
    $admin->save();

    $this->post(route('user.login.submit'), [
        'identifier' => 'admin@karangtaruna.test',
        'password' => 'rahasia123',
    ])->assertRedirect(route('admin.dashboard'));
});

test('beranda tidak lagi menampilkan bagian dana terkumpul dan teks tidak perlu membuat akun', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertDontSee('Dana terkumpul');
    $response->assertDontSee('Tidak perlu membuat akun');
    $response->assertSee('Masuk');
});
