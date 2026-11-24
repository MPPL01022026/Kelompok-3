<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminPscSeeder extends Seeder
{
    public function run(): void
    {
        $password = $this->command->secret(
            'Masukkan password untuk adminpsc:'
        );

        if ($password === '' || strlen($password) < 8) {
            $this->command->error(
                'Password minimal 8 karakter. Pembuatan akun dibatalkan.'
            );
            return;
        }

        $confirmation = $this->command->secret(
            'Ulangi password:'
        );

        if ($password !== $confirmation) {
            $this->command->error(
                'Konfirmasi password tidak cocok. Pembuatan akun dibatalkan.'
            );
            return;
        }

        User::updateOrCreate(
            ['username' => 'adminpsc'],
            [
                'name' => 'Admin PSC',
                'email' => 'adminpsc@sikap.local',
                'password' => Hash::make($password),
            ]
        );

        $this->command->info(
            'Akun adminpsc berhasil dibuat.'
        );
    }
}
