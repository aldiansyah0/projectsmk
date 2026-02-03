<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function edit()
    {
        $pendaftaran = Pendaftaran::firstOrCreate([]);

        return view('admin.pendaftaran.edit', compact('pendaftaran'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'judul' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'syarat' => ['nullable', 'string'],
            'alur' => ['nullable', 'string'],
            'link_form' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:50'],
        ]);

        $data['status'] = $data['status'] ?? 'buka';

        $pendaftaran = Pendaftaran::firstOrCreate([]);
        $pendaftaran->update($data);

        return redirect()->route('admin.pendaftaran.edit')->with('success', 'Pendaftaran berhasil diperbarui.');
    }
}
