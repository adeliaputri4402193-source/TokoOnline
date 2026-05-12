<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@gmail.com',
        ], [
            'nama' => 'Administrator',
            'role' => '1',
            'status' => 1,
            'hp' => '0812345678901',
            'password' => bcrypt('P@55word'),
        ]);

        User::updateOrCreate([
            'email' => 'sopian4ji@gmail.com',
        ], [
            'nama' => 'Sopian Aji',
            'role' => '0',
            'status' => 0,
            'hp' => '081234567892',
            'password' => bcrypt('P@55word'),
        ]);

        foreach (['Brownies', 'Combro', 'Dawet', 'Mochi', 'Wingko'] as $namaKategori) {
            Kategori::updateOrCreate([
                'nama_kategori' => $namaKategori,
            ]);
        }
    }
}
