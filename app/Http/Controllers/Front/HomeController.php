<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Models\Program;
use App\Models\News;
use App\Models\Gallery;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::orderBy('created_at', 'DESC')->get();
        $programs = Program::orderBy('created_at', 'DESC')->take(3)->get();
        $berita = News::orderBy('created_at', 'DESC')->take(3)->get();
        $galeri = Gallery::orderBy('created_at', 'DESC')->take(8)->get();

        return view('frontend.home', compact('sliders', 'programs', 'berita', 'galeri'));
    }

    public function profil()
    {
        return view('frontend.profil.profil');
    }

}

