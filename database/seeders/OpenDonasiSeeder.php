<?php

namespace Database\Seeders;

use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OpenDonasiSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin (satu orang, mis. bendahara). GANTI kata sandi setelah login pertama.
        $admin = User::firstOrNew(['email' => env('ADMIN_EMAIL', 'adminopendonasi@gmail.com')]);
        $admin->forceFill([
            'name' => 'Admin Open Donasi',
            'password' => Hash::make(env('ADMIN_PASSWORD', 'ganti-saya-123')),
            'is_admin' => true,
        ])->save();

        // Contoh program supaya tampilan langsung terisi. Hapus jika tidak perlu.
        $samples = [
            ['Bantuan korban banjir', 'Bencana', 'Bantuan sembako dan perlengkapan darurat untuk warga yang terdampak banjir.', 25000000],
            ['Santunan anak yatim', 'Sosial', 'Santunan rutin untuk anak yatim di desa-desa binaan Karang Taruna.', 10000000],
            ['Sedekah Jumat berkah', 'Sedekah', 'Nasi bungkus dan kebutuhan pokok untuk dibagikan setiap Jumat.', 5000000],
        ];

        foreach ($samples as [$title, $category, $description, $target]) {
            Program::firstOrCreate(
                ['title' => $title],
                ['category' => $category, 'description' => $description, 'target_amount' => $target, 'status' => 'berjalan']
            );
        }
    }
}
