@extends('layouts.frontend')

@section('title', 'Beranda')

@section('content')

<!-- ====== SLIDER ====== -->
<div id="sliderHome" class="carousel slide mb-4" data-bs-ride="carousel">
    <div class="carousel-inner">

        @foreach($sliders as $key => $slider)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
            <img src="{{ asset('storage/' . $slider->image) }}" class="d-block w-100" style="height: 420px; object-fit: cover;">
            <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-2">
                <h5>{{ $slider->title }}</h5>
            </div>
        </div>
        @endforeach

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#sliderHome" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#sliderHome" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>


<!-- ====== PROGRAM ====== -->
<div class="container mb-5">
    <h3 class="mb-3">Program Unggulan</h3>

    <div class="row">
        @forelse($programs as $program)
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <img src="{{ asset('storage/' . $program->image) }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">{{ $program->title }}</h5>
                    <p class="card-text">{{ Str::limit($program->description, 120) }}</p>
                </div>
            </div>
        </div>
        @empty
        <p class="text-muted">Belum ada program.</p>
        @endforelse
    </div>
</div>


<!-- ====== BERITA TERBARU ====== -->
<div class="container mb-5">
    <h3 class="mb-3">Berita Terbaru</h3>

    <div class="row">
        @forelse($berita as $news)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <img src="{{ asset('storage/' . $news->image) }}" class="card-img-top" style="height: 170px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">{{ $news->title }}</h5>
                    <p class="card-text">{{ Str::limit($news->content, 120) }}</p>
                    <a href="{{ route('berita.show', $news->slug) }}" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                </div>
            </div>
        </div>
        @empty
        <p class="text-muted">Belum ada berita.</p>
        @endforelse
    </div>
</div>


<!-- ====== GALERI ====== -->
<div class="container mb-5">
    <h3 class="mb-3">Galeri</h3>

    <div class="row">
        @forelse($galeri as $item)
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm">
                <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top" style="height: 180px; object-fit: cover;">
            </div>
        </div>
        @empty
        <p class="text-muted">Belum ada galeri.</p>
        @endforelse
    </div>
</div>

@endsection
