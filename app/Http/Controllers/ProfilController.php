<?php

namespace App\Http\Controllers;

use App\Models\ProfilPplg;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    // Halaman edit profil khusus admin
    public function edit()
    {
        $profil = ProfilPplg::firstOrCreate(
            ['id' => 1],
            [
                'nama_jurusan' => 'PPLG',
                'nama_sekolah' => 'SMK Negeri 4 Tasikmalaya',
                'deskripsi' => 'Pengembangan Perangkat Lunak dan Gim.',
                'visi' => 'Menjadi jurusan yang kreatif dan kompeten.',
                'misi' => 'Meningkatkan keterampilan teknologi dan pemrograman.',
            ]
        );

        return view('admin.profil.edit', compact('profil'));
    }

    // Menyimpan perubahan profil
    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_jurusan' => 'required|string|max:255',
            'nama_sekolah' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
        ]);

        $profil = ProfilPplg::firstOrCreate(['id' => 1]);
        $profil->update($data);

        return redirect()->route('profil')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
