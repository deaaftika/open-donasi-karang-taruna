<?php

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function makeAdmin(): User
{
    $user = User::factory()->create();
    $user->is_admin = true;
    $user->save();

    return $user;
}

function makeProgram(string $status = 'selesai'): Program
{
    return Program::create([
        'title' => 'Program Tes ' . $status,
        'category' => 'Sosial',
        'description' => 'Deskripsi program tes.',
        'target_amount' => 1000000,
        'status' => $status,
    ]);
}

test('admin dapat menghapus program yang sudah selesai', function () {
    Storage::fake('public');

    $admin = makeAdmin();
    $program = makeProgram('selesai');
    $program->update(['image_path' => 'program/sampel.jpg']);
    Storage::disk('public')->put('program/sampel.jpg', 'img');

    $response = $this->actingAs($admin)->delete(route('admin.program.destroy', $program));

    $response->assertRedirect(route('admin.program.index'));
    $response->assertSessionHas('success', 'Program dihapus.');
    $this->assertDatabaseMissing('programs', ['id' => $program->id]);
    Storage::disk('public')->assertMissing('program/sampel.jpg');
});

test('admin tidak dapat menghapus program yang masih berjalan', function () {
    $admin = makeAdmin();
    $program = makeProgram('berjalan');

    $response = $this->actingAs($admin)
        ->from(route('admin.program.index'))
        ->delete(route('admin.program.destroy', $program));

    $response->assertRedirect(route('admin.program.index'));
    $response->assertSessionHas('error');
    $this->assertDatabaseHas('programs', ['id' => $program->id]);
});

test('pengguna non-admin tidak dapat menghapus program', function () {
    $user = User::factory()->create();
    $program = makeProgram('selesai');

    $this->actingAs($user)
        ->delete(route('admin.program.destroy', $program))
        ->assertForbidden();

    $this->assertDatabaseHas('programs', ['id' => $program->id]);
});
