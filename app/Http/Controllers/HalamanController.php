<?php

namespace App\Http\Controllers;

use App\Models\ProfilPplg;
use App\Models\Guru;
use Illuminate\Http\Request;

class HalamanController extends Controller
{
    public function home()
    {
        $gurus = Guru::latest()->take(4)->get();

        return view('halaman.home', compact('gurus'));
    }

    public function dataGuru()
    {
        $gurus = Guru::latest()->get();

        return view('halaman.data-guru', compact('gurus'));
    }

    public function profil()
    {
        $profil = ProfilPplg::firstOrCreate([]);

        return view('halaman.profil', compact('profil'));
    }

    public function detailGuru($id)
    {
        $guru = Guru::findOrFail($id);

        return view('halaman.detail-guru', compact('guru'));
    }

    public function editProfil()
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        $profil = ProfilPplg::firstOrCreate([]);

        return view('admin.profil.edit', compact('profil'));
    }

    public function updateProfil(Request $request)
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        $data = $request->validate([
            'nama_jurusan' => 'nullable|string|max:255',
            'nama_sekolah' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
        ]);

        $profil = ProfilPplg::first();

        if ($profil) {
            $profil->update($data);
        } else {
            ProfilPplg::create($data);
        }

        return redirect()->route('profil')->with('success', 'Profil PPLG berhasil diperbarui!');
    }
}