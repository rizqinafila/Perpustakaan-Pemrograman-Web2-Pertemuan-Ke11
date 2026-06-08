<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriList = [

            [
                'nama_kategori' => 'Programming',
                'deskripsi' => 'Buku pemrograman dan coding',
                'icon' => '💻',
                'warna' => 'Biru',
            ],

            [
                'nama_kategori' => 'Database',
                'deskripsi' => 'Buku database dan SQL',
                'icon' => '🗄️',
                'warna' => 'Hijau',
            ],

            [
                'nama_kategori' => 'Networking',
                'deskripsi' => 'Buku jaringan komputer',
                'icon' => '🌐',
                'warna' => 'Merah',
            ],

        ];

        foreach ($kategoriList as $kategori) {
            Kategori::create($kategori);
        }
    }
}