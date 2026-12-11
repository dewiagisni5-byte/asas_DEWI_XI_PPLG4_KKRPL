@extends('layouts.utama')

@section('title', 'Detail Guru')

@section('content')

<a href="{{ route('data-guru') }}"
   class="text-decoration-none text-secondary">
    ← Kembali
</a>

<div class="main-card text-center mt-3">

    @if($guru->foto)
        <img src="{{ asset('storage/'.$guru->foto) }}"
             class="rounded-circle mb-3"
             style="width:110px;height:110px;object-fit:cover;">
    @else
        <div class="teacher-img mx-auto mb-3"
             style="width:110px;height:110px;font-size:40px;">
            👨‍🏫
        </div>
    @endif

    <h4 class="fw-bold">{{ $guru->nama }}</h4>
    <p class="text-secondary">{{ $guru->jabatan }}</p>

</div>

<div class="main-card">

    <p><strong>Nama Guru:</strong><br>{{ $guru->nama }}</p>

    <hr>

    <p><strong>NIP:</strong><br>{{ $guru->nip ?? '-' }}</p>

    <hr>

    <p><strong>Mata Pelajaran:</strong><br>
        {{ $guru->mata_pelajaran }}
    </p>

    <hr>

    <p><strong>Jabatan:</strong><br>{{ $guru->jabatan }}</p>

    <hr>

    <p><strong>Email:</strong><br>{{ $guru->email ?? '-' }}</p>

    <hr>

    <p><strong>No HP:</strong><br>{{ $guru->no_hp ?? '-' }}</p>

    <hr>

    <p><strong>Deskripsi:</strong><br>
        {{ $guru->deskripsi ?? '-' }}
    </p>

</div>

@endsection