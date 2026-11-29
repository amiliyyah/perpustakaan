<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@perpus.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Petugas',
            'email' => 'petugas@perpus.test',
            'password' => 'password',
            'role' => 'petugas',
        ]);

        $kategori = ['Pemrograman', 'Novel', 'Sejarah', 'Sains'];
        foreach ($kategori as $k) {
            Category::create(['name' => $k]);
        }

        Member::create([
            'member_number' => 'MBR-001',
            'name' => 'Budi Santoso',
            'email' => 'budi@mail.test',
            'phone' => '081234567890',
        ]);
    }
}