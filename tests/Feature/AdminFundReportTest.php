<?php

use App\Models\Donation;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('penyaluran yang dicatat admin langsung tersinkron dan tampil di halaman publik program', function () {
    Storage::fake('local');
    Storage::fake('public');

    $admin = User::factory()->create();
    $admin->is_admin = true;
    $admin->save();

    $program = Program::create([
        'title' => 'Bantuan Korban Banjir',
        'category' => 'Bencana',
        'description' => 'Bantuan darurat banjir.',
        'target_amount' => 5000000,
        'status' => 'berjalan',
    ]);

    Donation::create([
        'program_id' => $program->id,
        'donor_name' => 'Donatur Tes',
        'contact' => '081234567890',
        'amount' => 1000000,
        'payment_method' => 'transfer',
        'status' => Donation::VERIFIED,
    ]);

    $response = $this->actingAs($admin)->post(route('admin.laporan.store', $program), [
        'title' => 'Pembelian 20 paket sembako',
        'recipient' => 'Posko Banjir RW 02',
        'method' => 'transfer',
        'amount' => '500.000',
        'spent_at' => now()->toDateString(),
        'description' => 'Diserahkan langsung ke posko.',
        'proof' => UploadedFile::fake()->image('bukti.jpg'),
        'photo' => UploadedFile::fake()->image('dokumentasi.jpg'),
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success', 'Penyaluran dana dicatat.');

    $public = $this->get(route('program.show', $program));
    $public->assertOk();
    $public->assertSee('Pembelian 20 paket sembako');
    $public->assertSee('Posko Banjir RW 02');
    $public->assertSee('500.000');
});
