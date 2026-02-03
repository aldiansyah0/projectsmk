<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Guru;
use App\Models\Prestasi;
use App\Models\SiswaAlumni;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function beritaIndex()
    {
        $items = Berita::orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->get();

        return view('pages.berita.index', compact('items'));
    }

    public function beritaShow(string $slug)
    {
        $item = Berita::where('slug', $slug)->firstOrFail();

        return view('pages.berita.show', compact('item'));
    }

    public function galeriIndex()
    {
        $items = Galeri::orderBy('urutan')->orderByDesc('created_at')->get();

        return view('pages.galeri.index', compact('items'));
    }

    public function guruIndex()
    {
        $items = Guru::orderBy('nama')->get();

        return view('pages.guru.index', compact('items'));
    }

    public function prestasiIndex()
    {
        $items = Prestasi::orderByDesc('created_at')->get();

        return view('pages.prestasi.index', compact('items'));
    }

    public function alumniIndex()
    {
        $items = SiswaAlumni::orderByDesc('created_at')->get();

        return view('pages.alumni.index', compact('items'));
    }
}
