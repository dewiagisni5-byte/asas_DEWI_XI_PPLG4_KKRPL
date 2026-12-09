@extends('layouts.utama')

@section('title', 'Beranda PPLG')

@push('styles')
<style>
    .hero {
        background: linear-gradient(135deg, #0d6efd, #0a58ca);
        color: #fff;
        padding: 2rem;
        border-radius: 12px;
    }

    .main-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.25rem;
    }

    .section-title {
        font-weight: 700;
        margin-bottom: 0.75rem;
    }

    .teacher-img {
        width: 52px;
        height: 52px;
        object-fit: cover;
        border-radius: 50%;
        background: #f1f5f9;
        flex-shrink: 0;
    }

    .btn-blue {
        background-color: #0d6efd;
        color: #fff;
        border: none;
        padding: 0.45rem 1rem;
        border-radius: 8px;
        text-decoration: none;
        display: inline-block;
    }

    .btn-blue:hover {
        background-color: #0b5ed7;
        color: #fff;
    }
</style>
@endpush

@section('content')

<div class="hero mb-4">
    <h3 class="fw-bold">JURUSAN PPLG</h3>
    <p>Pengembangan Perangkat Lunak dan Gim</p>
    <p class="mb-0">SMK Negeri 4 Tasikmalaya</p>
</div>

<div class="main-card">
    <h5 class="section-title">Fasilitas Kami</h5>
    <div class="row text-center mt-3">
        <div class="col-4">
            <div class="fs-4">💻</div>
            <p class="small mb-0">Laboratorium Komputer</p>
        </div>
        <div class="col-4">
            <div class="fs-4">📶</div>
            <p class="small mb-0">Internet</p>
        </div>
        <div class="col-4">
            <div class="fs-4">📚</div>
            <p class="small mb-0">Ruang Belajar</p>
        </div>
    </div>
</div>

<div class="main-card">
    <h5 class="section-title">Tentang PPLG</h5>
    <p class="mb-0">
        PPLG merupakan jurusan yang mempelajari
        pengembangan perangkat lunak, pemrograman,
        desain aplikasi, website, dan gim.
    </p>
</div>

<div class="main-card">
    <h5 class="section-title">Kegiatan Kami</h5>
    <p class="mb-0">
        Siswa PPLG belajar membuat website,
        aplikasi, dan mengembangkan kreativitas
        dalam bidang teknologi.
    </p>
</div>

<div class="main-card">
    <h5 class="section-title">Guru PPLG</h5>

    @forelse($gurus as $guru)
        <div class="d-flex align-items-center gap-3 mb-3">
            @if($guru->foto)
                <img src="{{ asset('storage/'.$guru->foto) }}"
                     alt="{{ $guru->nama }}"
                     class="teacher-img">
            @else
                <div class="teacher-img d-flex align-items-center justify-content-center">
                    👨‍🏫
                </div>
            @endif

            <div class="flex-grow-1">
                <strong>{{ $guru->nama }}</strong>
                <p class="small text-secondary mb-0">
                    {{ $guru->mata_pelajaran }}
                </p>
            </div>

            <a href="{{ route('detail-guru', $guru->id) }}" class="text-decoration-none fs-5">›</a>
        </div>
    @empty
        <p class="text-secondary">Belum ada data guru.</p>
    @endforelse

    <a href="{{ route('data-guru') }}" class="btn btn-blue">
        Lihat Semua Guru
    </a>
</div>

@endsection