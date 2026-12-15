<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $username = (string) config('app.uas_admin_username', 'admin');
        $password = (string) config('app.uas_admin_password', '');

        if ($password === '') {
            throw new RuntimeException('UAS_ADMIN_PASSWORD wajib diisi pada file .env sebelum menjalankan DatabaseSeeder.');
        }

        User::firstOrCreate(
            ['username' => $username],
            ['password' => $password]
        );

        $this->call([
            AplikasiMobileSeeder::class,
        ]);
    }
}
