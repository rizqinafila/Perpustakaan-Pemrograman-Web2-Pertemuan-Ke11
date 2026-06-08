<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::latest()->get();

        $totalBuku = Buku::count();
        $bukuTersedia = Buku::where('stok', '>', 0)->count();
        $bukuHabis = Buku::where('stok', 0)->count();

        return view('buku.index', compact(
            'bukus',
            'totalBuku',
            'bukuTersedia',
            'bukuHabis'
        ));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        $buku = Buku::findOrFail($id);

        return view('buku.show', compact('buku'));
    }

    public function edit(string $id)
    {
        $buku = Buku::findOrFail($id);

        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }

    public function filterKategori($kategori)
    {
        $bukus = Buku::where('kategori', $kategori)->latest()->get();

        $totalBuku = $bukus->count();
        $bukuTersedia = $bukus->where('stok', '>', 0)->count();
        $bukuHabis = $bukus->where('stok', 0)->count();

        return view('buku.index', compact(
            'bukus',
            'totalBuku',
            'bukuTersedia',
            'bukuHabis',
            'kategori'
        ));
    }

    // =========================
    // Tugas 3: Search & Filter Buku Advanced
    // =========================
    public function search(Request $request)
    {
        $query = Buku::query();

        // Mengambil nilai dari form
        $keyword = $request->keyword;
        $kategori = $request->kategori;
        $tahun = $request->tahun;
        $ketersediaan = $request->ketersediaan;

        // Keyword search: judul, pengarang, dan penerbit
        if ($request->filled('keyword')) {
            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('pengarang', 'like', "%{$keyword}%")
                    ->orWhere('penerbit', 'like', "%{$keyword}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $kategori);
        }

        // Filter tahun
        if ($request->filled('tahun')) {
            $query->where('tahun_terbit', $tahun);
        }

        // Filter ketersediaan
        if ($request->filled('ketersediaan')) {
            if ($ketersediaan == 'tersedia') {
                $query->where('stok', '>', 0);
            } elseif ($ketersediaan == 'habis') {
                $query->where('stok', 0);
            }
        }

        // Ambil hasil pencarian
        $bukus = $query->latest()->get();

        // Statistik berdasarkan hasil pencarian
        $totalBuku = $bukus->count();
        $bukuTersedia = $bukus->where('stok', '>', 0)->count();
        $bukuHabis = $bukus->where('stok', 0)->count();

        return view('buku.index', compact(
            'bukus',
            'totalBuku',
            'bukuTersedia',
            'bukuHabis',
            'keyword',
            'kategori',
            'tahun',
            'ketersediaan'
        ));
    }
}