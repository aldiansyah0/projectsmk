<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function edit()
    {
        $kontak = Kontak::firstOrCreate([]);

        return view('admin.kontak.edit', compact('kontak'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'alamat' => ['nullable', 'string'],
            'telepon' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'max:255'],
            'maps_link' => ['nullable', 'string', 'max:255'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'facebook' => ['nullable', 'string', 'max:255'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
        ]);

        $kontak = Kontak::firstOrCreate([]);
        $kontak->update($data);

        return redirect()->route('admin.kontak.edit')->with('success', 'Kontak berhasil diperbarui.');
    }
}
