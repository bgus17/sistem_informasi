<?php

namespace App\Http\Controllers;

use App\Models\News;

class BeritaController extends Controller
{
    public function index()
    {
        $berita = News::latest()->paginate(6);
        return view('frontend.berita.index', compact('berita'));
    }

    public function show($slug)
    {
        $berita = News::where('slug', $slug)->firstOrFail();
        return view('frontend.berita.show', compact('berita'));
    }
}
