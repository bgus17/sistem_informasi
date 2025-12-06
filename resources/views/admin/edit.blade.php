@extends('admin.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Berita</h3>
    <form action="{{ route('news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ $news->judul }}" required>
        </div>
        <div class="mb-3">
            <label>Isi</label>
            <textarea name="isi" class="form-control" rows="6" required>{{ $news->isi }}</textarea>
        </div>
        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="gambar" class="form-control">
            @if($news->gambar)
                <img src="{{ asset('storage/'.$news->gambar) }}" width="150" class="mt-2">
            @endif
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="aktif" class="form-control">
                <option value="1" {{ $news->aktif ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ !$news->aktif ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>
        <button class="btn btn-success">Update</button>
        <a href="{{ route('news.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
