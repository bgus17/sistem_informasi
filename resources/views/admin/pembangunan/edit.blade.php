@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Data Pembangunan</h3>

    <form action="{{ route('admin.pembangunan.update', $pembangunan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Kegiatan</label>
            <input type="text" name="nama_kegiatan" class="form-control" value="{{ old('nama_kegiatan', $pembangunan->nama_kegiatan) }}" required>
            @error('nama_kegiatan') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Lokasi</label>
            <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $pembangunan->lokasi) }}" required>
            @error('lokasi') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun (YYYY)</label>
            <input type="text" name="tahun" class="form-control" value="{{ old('tahun', $pembangunan->tahun) }}" required>
            @error('tahun') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Anggaran</label>
            <input type="text" name="anggaran" class="form-control" value="{{ old('anggaran', $pembangunan->anggaran) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Progres (%)</label>
            <input type="text" name="progres" class="form-control" value="{{ old('progres', $pembangunan->progres) }}">
        </div>

        <button class="btn btn-success">Update</button>
        <a href="{{ route('admin.pembangunan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
