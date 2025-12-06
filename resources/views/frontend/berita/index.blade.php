@extends('layouts.frontend')

@section('content')
<div class="container py-4">

    <h2 class="mb-4">Berita Terbaru</h2>

    <div class="row">
        @foreach ($berita as $item)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5 class="card-title">{{ $item->judul }}</h5>
                        <small class="text-muted">{{ $item->created_at->format('d M Y') }}</small>
                        <p class="mt-2">{{ Str::limit(strip_tags($item->isi), 120) }}</p>
                        <a href="{{ route('berita.show', $item->slug) }}" class="btn btn-primary">
                            Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-3">
        {{ $berita->links() }}
    </div>

</div>
@endsection
