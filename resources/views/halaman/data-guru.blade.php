@extends('layouts.utama')

@section('title', 'Data Guru')

@section('content')

<div class="hero mb-4">
    <h3 class="fw-bold">Data Guru</h3>
    <p>Guru Jurusan PPLG SMKN 4 Tasikmalaya</p>
</div>

<div class="main-card">
    @forelse($gurus as $guru)

        <a href="{{ route('detail-guru', $guru->id) }}"
           class="text-decoration-none text-dark">

            <div class="d-flex align-items-center gap-3 border rounded-4 p-3 mb-3">

                @if($guru->foto)
                    <img src="{{ asset('storage/'.$guru->foto) }}"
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

                <span>›</span>
            </div>
        </a>

    @empty
        <p class="text-center">Data guru belum tersedia.</p>
    @endforelse
</div>

@endsection
