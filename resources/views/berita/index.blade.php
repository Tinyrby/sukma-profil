@extends('layouts.app')

@section('title', 'Semua Berita - Desa Sukma')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">Berita dan Pengumuman</h1>
        <p class="lead text-muted">Informasi terkini seputar Desa Sukma, Gorontalo</p>
    </div>

    <!-- Filter Kategori -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3"><i class="bi bi-funnel me-2"></i>Filter Berdasarkan Kategori</h5>
                    <div class="btn-group flex-wrap" role="group">
                        <a href="{{ route('berita.index') }}" class="btn btn-outline-primary mb-2 {{ !request('kategori') ? 'active' : '' }}">
                            Semua
                        </a>
                        <a href="{{ route('berita.index') }}?kategori=berita" class="btn btn-outline-primary mb-2 {{ request('kategori') == 'berita' ? 'active' : '' }}">
                            Berita
                        </a>
                        <a href="{{ route('berita.index') }}?kategori=pengumuman" class="btn btn-outline-primary mb-2 {{ request('kategori') == 'pengumuman' ? 'active' : '' }}">
                            Pengumuman
                        </a>
                        <a href="{{ route('berita.index') }}?kategori=agenda" class="btn btn-outline-primary mb-2 {{ request('kategori') == 'agenda' ? 'active' : '' }}">
                            Agenda
                        </a>
                        <a href="{{ route('berita.index') }}?kategori=kegiatan" class="btn btn-outline-primary mb-2 {{ request('kategori') == 'kegiatan' ? 'active' : '' }}">
                            Kegiatan
                        </a>
                        <a href="{{ route('berita.index') }}?kategori=penting" class="btn btn-outline-primary mb-2 {{ request('kategori') == 'penting' ? 'active' : '' }}">
                            Penting
                        </a>
                        <a href="{{ route('berita.index') }}?kategori=lainnya" class="btn btn-outline-primary mb-2 {{ request('kategori') == 'lainnya' ? 'active' : '' }}">
                            Lainnya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Berita -->
    @if($beritas->count() > 0)
    <div class="row">
        @foreach($beritas as $berita)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-sm hover-lift">
                <img src="{{ $berita->gambar_url }}" class="card-img-top" alt="{{ $berita->judul }}" style="height: 200px; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge bg-{{ $berita->badge_color }}">{{ ucfirst($berita->kategori) }}</span>
                    </div>
                    <h5 class="card-title">{{ $berita->judul }}</h5>
                    <p class="card-text flex-grow-1">{{ Str::limit($berita->excerpt, 120) }}</p>

                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <small class="text-muted">
                            <i class="bi bi-calendar"></i> {{ $berita->tanggal_formatted }}
                        </small>
                        <a href="{{ route('berita.show', $berita->slug) }}" class="btn btn-primary btn-sm">
                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $beritas->links() }}
    </div>
    @else
    <div class="text-center py-5">
        <div class="mb-4">
            <i class="bi bi-newspaper" style="font-size: 4rem; color: #dee2e6;"></i>
        </div>
        <h3>Belum Ada Berita</h3>
        <p class="text-muted">Belum ada berita yang tersedia untuk kategori ini. Silakan cek kembali nanti.</p>
        <a href="/" class="btn btn-primary">
            <i class="bi bi-house me-2"></i>Kembali ke Beranda
        </a>
    </div>
    @endif
</div>

<style>
.hover-lift {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.btn-group .active {
    background-color: #007bff;
    border-color: #007bff;
    color: white;
}

.card-title {
    height: 3em;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    line-height: 1.5;
}
</style>
@endsection