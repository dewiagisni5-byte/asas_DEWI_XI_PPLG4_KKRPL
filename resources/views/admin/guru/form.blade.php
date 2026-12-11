<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Data Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f3f7fc">

<div class="container py-5">

    <div class="card border-0 shadow-sm rounded-4 p-4 mx-auto"
         style="max-width:650px">

        <h3 class="text-primary fw-bold mb-4">
            {{ isset($guru) ? 'Edit Data Guru' : 'Tambah Data Guru' }}
        </h3>

        <form
            action="{{ isset($guru) ? route('admin.guru.update', $guru->id) : route('admin.guru.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            @if(isset($guru))
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label">Nama Guru</label>
                <input type="text" name="nama" class="form-control"
                       value="{{ old('nama', $guru->nama ?? '') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">NIP</label>
                <input type="text" name="nip" class="form-control"
                       value="{{ old('nip', $guru->nip ?? '') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Mata Pelajaran</label>
                <input type="text" name="mata_pelajaran" class="form-control"
                       value="{{ old('mata_pelajaran', $guru->mata_pelajaran ?? '') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jabatan</label>
                <input type="text" name="jabatan" class="form-control"
                       value="{{ old('jabatan', $guru->jabatan ?? 'Guru') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email', $guru->email ?? '') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">No HP</label>
                <input type="text" name="no_hp" class="form-control"
                       value="{{ old('no_hp', $guru->no_hp ?? '') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Foto Guru</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
                @if(isset($guru) && $guru->foto)
                    <img src="{{ asset('storage/'.$guru->foto) }}"
                         width="90" class="mt-2 rounded">
                @endif
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $guru->deskripsi ?? '') }}</textarea>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <button type="submit" class="btn btn-primary">
                Simpan Data
            </button>

            <a href="{{ route('admin.guru.index') }}"
               class="btn btn-secondary">Batal</a>

        </form>

    </div>
</div>

</body>
</html>