@extends('layouts.frontend')

@section('title', 'Berita Terbaru')

@section('content')
<div class="container">
    <h2 class="mb-4">Berita Terbaru</h2>

    @forelse($news as $item)
        <div class="card mb-3">
            <div class="card-body">
                <h4>{{ $item->title }}</h4>
                <p>{{ Str::limit($item->content, 200) }}</p>
                <a href="#" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada berita.</p>
    @endforelse
</div>
@endsection
