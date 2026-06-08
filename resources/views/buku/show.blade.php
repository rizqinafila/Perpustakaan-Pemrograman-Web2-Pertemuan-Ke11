@extends('layouts.app')

@section('title', $buku->judul)

@section('content')
<div class="row">
    <div class="col-12 mb-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('buku.index') }}">Buku</a></li>
                <li class="breadcrumb-item active">{{ $buku->judul }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="bi bi-book"></i>
                    Detail Buku
                </h4>
            </div>

            <div class="card-body">
                <h2 class="mb-3">{{ $buku->judul }}</h2>

                <div class="mb-3">
                    <span class="badge bg-primary fs-6">
                        <i class="bi bi-tag"></i> {{ $buku->kategori }}
                    </span>
                </div>

                <table class="table table-borderless">
                    <tr>
                        <td width="200" class="fw-bold">Kode Buku</td>
                        <td>: {{ $buku->kode_buku }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Pengarang</td>
                        <td>: {{ $buku->pengarang }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Penerbit</td>
                        <td>: {{ $buku->penerbit }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Tahun Terbit</td>
                        <td>: {{ $buku->tahun_terbit }}</td>
                    </tr>

                    @if ($buku->isbn)
                    <tr>
                        <td class="fw-bold">ISBN</td>
                        <td>: {{ $buku->isbn }}</td>
                    </tr>
                    @endif

                    <tr>
                        <td class="fw-bold">Bahasa</td>
                        <td>: {{ $buku->bahasa }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Harga</td>
                        <td>: <span class="text-success fs-5 fw-bold">{{ $buku->harga_format }}</span></td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Stok</td>
                        <td>
                            : {{ $buku->stok }} buku
                            @if ($buku->stok > 0)
                                <span class="badge bg-success ms-2">Tersedia</span>
                            @else
                                <span class="badge bg-danger ms-2">Habis</span>
                            @endif
                        </td>
                    </tr>
                </table>

                <hr>

                @if ($buku->deskripsi)
                    <h5>Deskripsi</h5>
                    <p>{{ $buku->deskripsi }}</p>
                @else
                    <p class="text-muted fst-italic">Tidak ada deskripsi untuk buku ini</p>
                @endif

                <hr>

                <div class="row text-muted small">
                    <div class="col-md-6">
                        Ditambahkan: {{ $buku->created_at->format('d M Y H:i') }}
                    </div>
                    <div class="col-md-6 text-end">
                        Terakhir Update: {{ $buku->updated_at->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header bg-secondary text-white">
                <h6 class="mb-0">Aksi</h6>
            </div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-warning">
                    Edit Buku
                </a>

                @if ($buku->stok > 0)
                    <button class="btn btn-success">Pinjam Buku</button>
                @else
                    <button class="btn btn-secondary" disabled>Stok Habis</button>
                @endif

                <a href="{{ route('buku.index') }}" class="btn btn-outline-primary">
                    Kembali
                </a>

                <hr>

                <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100">
                        Hapus Buku
                    </button>
                </form>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">Status Stok</h6>
            </div>
            <div class="card-body">
                @if ($buku->stok == 0)
                    <div class="alert alert-danger mb-0">
                        <strong>Stok Habis!</strong><br>
                        Buku ini sedang tidak tersedia.
                    </div>
                @elseif ($buku->stok <= 5)
                    <div class="alert alert-warning mb-0">
                        <strong>Stok Menipis!</strong><br>
                        Tersisa {{ $buku->stok }} buku.
                    </div>
                @else
                    <div class="alert alert-success mb-0">
                        <strong>Stok Aman!</strong><br>
                        Tersedia {{ $buku->stok }} buku.
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-dark text-white">
                <h6 class="mb-0">Buku Serupa</h6>
            </div>
            <div class="card-body">
                @php
                    $bukuSerupa = App\Models\Buku::where('kategori', $buku->kategori)
                        ->where('id', '!=', $buku->id)
                        ->take(3)
                        ->get();
                @endphp

                @forelse ($bukuSerupa as $item)
                    <div class="mb-3">
                        <a href="{{ route('buku.show', $item->id) }}" class="text-decoration-none">
                            <h6 class="mb-1">{{ Str::limit($item->judul, 40) }}</h6>
                        </a>
                        <small class="text-muted">{{ $item->pengarang }}</small>
                    </div>

                    @if (!$loop->last)
                        <hr>
                    @endif
                @empty
                    <p class="text-muted small mb-0">Tidak ada buku serupa</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection