<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prestasi;
use Illuminate\Http\Request;

class PrestasiController extends Controller
{
    public function index()
    {
        $items = Prestasi::orderByDesc('created_at')->get();

        return view('admin.prestasi.index', compact('items'));
    }

    public function create()
    {
        return view('admin.prestasi.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'siswa_alumni' => ['nullable', 'string', 'max:255'],
            'tahun' => ['nullable', 'string', 'max:50'],
            'tingkat' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'max:50'],
        ]);

        $data['status'] = $data['status'] ?? 'aktif';

        Prestasi::create($data);

        return redirect()->route('admin.prestasi.index')->with('success', 'Prestasi berhasil ditambahkan.');
    }

    public function edit(Prestasi $prestasi)
    {
        return view('admin.prestasi.edit', ['item' => $prestasi]);
    }

    public function update(Request $request, Prestasi $prestasi)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'siswa_alumni' => ['nullable', 'string', 'max:255'],
            'tahun' => ['nullable', 'string', 'max:50'],
            'tingkat' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'max:50'],
        ]);

        $data['status'] = $data['status'] ?? 'aktif';

        $prestasi->update($data);

        return redirect()->route('admin.prestasi.index')->with('success', 'Prestasi berhasil diperbarui.');
    }

    public function destroy(Prestasi $prestasi)
    {
        $prestasi->delete();

        return redirect()->route('admin.prestasi.index')->with('success', 'Prestasi berhasil dihapus.');
    }
}
