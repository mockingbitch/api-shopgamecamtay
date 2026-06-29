<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Tài khoản admin mặc định để đăng nhập Filament (/admin).
        // Đổi mật khẩu sau khi đăng nhập lần đầu!
        User::firstOrCreate(
            ['email' => 'admin@shopgametaycam.test'],
            ['name' => 'Admin', 'password' => bcrypt('password'), 'is_admin' => true],
        );

        $this->call(CatalogSeeder::class);
    }
}
