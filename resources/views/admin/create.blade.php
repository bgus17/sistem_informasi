@extends('admin.app')

@section('content')
<div class="container mt-4">
    <h3>Tambah Berita</h3>
    <form action="{{ route('news.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Isi</label>
            <textarea name="isi" class="form-control" rows="6" required></textarea>
        </div>
        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="gambar" class="form-control">
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="aktif" class="form-control">
                <option value="1">Aktif</option>
                <option value="0">Nonaktif</option>
            </select>
        </div>
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('news.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
