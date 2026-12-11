<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Data Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f3f7fc">

<div class="container py-4">

    <h3 class="fw-bold text-primary">Kelola Data Guru</h3>
    <p>Admin dapat menambah, mengedit, dan menghapus data guru.</p>

    <a href="{{ route('admin.dashboard') }}"
       class="btn btn-secondary mb-3">Kembali</a>

    <a href="{{ route('admin.guru.create') }}"
       class="btn btn-primary mb-3">+ Tambah Guru</a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 p-3">

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Guru</th>
                        <th>Mata Pelajaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($gurus as $guru)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @if($guru->foto)
                                <img src="{{ asset('storage/'.$guru->foto) }}"
                                     width="55" height="55"
                                     style="object-fit:cover;border-radius:50%">
                            @else
                                👨‍🏫
                            @endif
                        </td>

                        <td>{{ $guru->nama }}</td>
                        <td>{{ $guru->mata_pelajaran }}</td>

                        <td>
                            <a href="{{ route('admin.guru.edit', $guru->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('admin.guru.destroy', $guru->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus guru ini?')">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada data guru.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

</div>
</body>
</html>
