<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilSekolah;
use Illuminate\Http\Request;

class ProfilSekolahController extends Controller
{
    public function edit()
    {
        $profil = ProfilSekolah::firstOrCreate([]);

        return view('admin.profil-sekolah.edit', compact('profil'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama' => ['nullable', 'string', 'max:255'],
            'sejarah' => ['nullable', 'string'],
            'visi' => ['nullable', 'string'],
            'misi' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'akreditasi' => ['nullable', 'string', 'max:50'],
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('profil', 'public');
        }

        $profil = ProfilSekolah::firstOrCreate([]);
        $profil->update($data);

        return redirect()->route('admin.profil-sekolah.edit')->with('success', 'Profil sekolah berhasil diperbarui.');
    }
}
