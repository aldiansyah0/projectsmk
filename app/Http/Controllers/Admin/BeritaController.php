<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function index()
    {
        $items = Berita::orderByDesc('created_at')->get();

        return view('admin.berita.index', compact('items'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'ringkas' => ['nullable', 'string'],
            'konten' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
            'status' => ['nullable', 'string', 'max:50'],
            'published_at' => ['nullable', 'date'],
        ]);

        $slug = Str::slug($data['judul']);
        if (Berita::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        $data['slug'] = $slug;
        $data['status'] = $data['status'] ?? 'draft';

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('berita', 'public');
        }

        Berita::create($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Berita $berita)
    {
        return view('admin.berita.edit', ['item' => $berita]);
    }

    public function update(Request $request, Berita $berita)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'ringkas' => ['nullable', 'string'],
            'konten' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
            'status' => ['nullable', 'string', 'max:50'],
            'published_at' => ['nullable', 'date'],
        ]);

        if ($berita->judul !== $data['judul']) {
            $slug = Str::slug($data['judul']);
            if (Berita::where('slug', $slug)->where('id', '!=', $berita->id)->exists()) {
                $slug .= '-' . time();
            }
            $data['slug'] = $slug;
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('berita', 'public');
        }

        $berita->update($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita)
    {
        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus.');
    }
}
