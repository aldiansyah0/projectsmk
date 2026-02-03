<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiswaAlumni;
use Illuminate\Http\Request;

class SiswaAlumniController extends Controller
{
    public function index()
    {
        $items = SiswaAlumni::orderByDesc('created_at')->get();

        return view('admin.siswa-alumni.index', compact('items'));
    }

    public function create()
    {
        return view('admin.siswa-alumni.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'angkatan' => ['nullable', 'string', 'max:50'],
            'kelas_jurusan' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $data['status'] = $data['status'] ?? 'siswa';

        SiswaAlumni::create($data);

        return redirect()->route('admin.siswa-alumni.index')->with('success', 'Data siswa/alumni berhasil ditambahkan.');
    }

    public function edit(SiswaAlumni $siswa_alumni)
    {
        return view('admin.siswa-alumni.edit', ['item' => $siswa_alumni]);
    }

    public function update(Request $request, SiswaAlumni $siswa_alumni)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'angkatan' => ['nullable', 'string', 'max:50'],
            'kelas_jurusan' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $data['status'] = $data['status'] ?? 'siswa';

        $siswa_alumni->update($data);

        return redirect()->route('admin.siswa-alumni.index')->with('success', 'Data siswa/alumni berhasil diperbarui.');
    }

    public function destroy(SiswaAlumni $siswa_alumni)
    {
        $siswa_alumni->delete();

        return redirect()->route('admin.siswa-alumni.index')->with('success', 'Data siswa/alumni berhasil dihapus.');
    }
}
