@extends('layouts.frontend')

@section('content')
<div class="container py-4">

    <h2>{{ $berita->judul }}</h2>
    <small class="text-muted">{{ $berita->created_at->format('d M Y') }}</small>

    <img src="{{ asset('storage/' . $berita->gambar) }}" 
         class="img-fluid mt-3 mb-4" 
         alt="">

    <div>
        {!! $berita->isi !!}
    </div>

</div>
@endsection
