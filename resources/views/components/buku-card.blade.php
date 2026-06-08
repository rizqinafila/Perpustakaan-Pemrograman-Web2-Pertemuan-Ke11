<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
            {{-- Icon / Cover --}}
            <div class="me-3 text-center">
                <i class="bi bi-book text-primary" style="font-size: 3rem;"></i>
                <div class="mt-2">
                    <span class="badge bg-{{ 
                        $buku->kategori == 'Programming' ? 'primary' : 
                        ($buku->kategori == 'Database' ? 'success' : 
                        ($buku->kategori == 'Web Design' ? 'info' : 
                        ($buku->kategori == 'Networking' ? 'warning' : 'danger'))) }}">
                        {{ $buku->kategori }}
                    </span>
                </div>
            </div>

            {{-- Info Buku --}}
            <div class="flex-grow-1">
                <h5 class="card-title">{{ $buku->judul }}</h5>
                <p class="text-muted mb-1">{{ $buku->pengarang }}</p>
                <p class="text-success mb-1 fw-bold">{{ $buku->harga_format }}</p>
                
                @if($buku->stok > 0)
                    <span class="badge bg-success">Tersedia ({{ $buku->stok }})</span>
                @else
                    <span class="badge bg-danger">Habis</span>
                @endif
            </div>

            {{-- Tombol Actions --}}
            @if($showActions)
                <div class="ms-3 d-flex flex-column gap-2">
                    <a href="{{ route('buku.show', $buku->id) }}" class="btn btn-sm btn-info text-white">
                        <i class="bi bi-eye"></i> Detail
                    </a>
                    <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>