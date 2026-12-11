<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    // Memastikan hanya Admin yang bisa mengelola data
    private function cekAdmin()
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403
        );
    }

    // Menampilkan data guru
    public function index()
    {
        $this->cekAdmin();

        $gurus = Guru::latest()->get();

        return view('admin.guru.index', compact('gurus'));
    }

    // Form tambah guru
    public function create()
    {
        $this->cekAdmin();

        return view('admin.guru.form');
    }

    // Menyimpan data guru
    public function store(Request $request)
    {
        $this->cekAdmin();

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'mata_pelajaran' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'no_hp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi' => 'nullable|string',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                ->store('foto-guru', 'public');
        }

        Guru::create($data);

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil ditambahkan!');
    }

    // Form edit guru
    public function edit(Guru $guru)
    {
        $this->cekAdmin();

        return view('admin.guru.form', compact('guru'));
    }

    // Memperbarui data guru
    public function update(Request $request, Guru $guru)
    {
        $this->cekAdmin();

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'mata_pelajaran' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'no_hp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi' => 'nullable|string',
        ]);

        if ($request->hasFile('foto')) {

            if ($guru->foto) {
                Storage::disk('public')->delete($guru->foto);
            }

            $data['foto'] = $request->file('foto')
                ->store('foto-guru', 'public');
        }

        $guru->update($data);

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil diperbarui!');
    }

    // Menghapus data guru
    public function destroy(Guru $guru)
    {
        $this->cekAdmin();

        if ($guru->foto) {
            Storage::disk('public')->delete($guru->foto);
        }

        $guru->delete();

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil dihapus!');
    }
}