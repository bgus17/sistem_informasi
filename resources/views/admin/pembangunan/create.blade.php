@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Tambah Data Pembangunan</h3>

    <form action="{{ route('admin.pembangunan.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Kegiatan</label>
            <input type="text" name="nama_kegiatan" class="form-control" value="{{ old('nama_kegiatan') }}" required>
            @error('nama_kegiatan') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Lokasi</label>
            <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi') }}" required>
            @error('lokasi') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun (YYYY)</label>
            <input type="text" name="tahun" class="form-control" value="{{ old('tahun') }}" required>
            @error('tahun') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Anggaran</label>
            <input type="text" name="anggaran" class="form-control" value="{{ old('anggaran') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Progres (%)</label>
            <input type="text" name="progres" class="form-control" value="{{ old('progres') }}">
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.pembangunan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
