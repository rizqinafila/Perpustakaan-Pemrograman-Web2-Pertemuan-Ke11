<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bukuList = [

            [
                'kode_buku' => 'BK-001',
                'judul' => 'Laravel 12 untuk Pemula',
                'kategori' => 'Programming',
                'pengarang' => 'John Doe',
                'penerbit' => 'Tech Publisher',
                'tahun_terbit' => 2024,
                'isbn' => '978-602-1234-56-1',
                'harga' => 150000,
                'stok' => 20,
                'deskripsi' => 'Belajar Laravel dari dasar',
                'bahasa' => 'Indonesia',
            ],

            [
                'kode_buku' => 'BK-002',
                'judul' => 'MySQL Advanced',
                'kategori' => 'Database',
                'pengarang' => 'Jane Smith',
                'penerbit' => 'Database Press',
                'tahun_terbit' => 2023,
                'isbn' => '978-602-1234-56-2',
                'harga' => 175000,
                'stok' => 15,
                'deskripsi' => 'Belajar database MySQL',
                'bahasa' => 'Indonesia',
            ],

            [
                'kode_buku' => 'BK-003',
                'judul' => 'React JS Modern',
                'kategori' => 'Programming',
                'pengarang' => 'Alex Johnson',
                'penerbit' => 'Frontend Media',
                'tahun_terbit' => 2024,
                'isbn' => '978-602-1234-56-3',
                'harga' => 200000,
                'stok' => 10,
                'deskripsi' => 'Panduan React modern',
                'bahasa' => 'Indonesia',
            ],

        ];

        foreach ($bukuList as $buku) {
            Buku::create($buku);
        }
    }
}