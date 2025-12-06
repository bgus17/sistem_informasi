@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Data Pembangunan</h3>
    <a href="{{ route('pembangunan.create') }}" class="btn btn-primary mb-3">Tambah Pembangunan</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kegiatan</th>
                <th>Lokasi</th>
                <th>Tahun</th>
                <th>Anggaran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pembangunan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_kegiatan }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ $item->tahun }}</td>
                    <td>Rp {{ number_format($item->anggaran, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('pembangunan.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('pembangunan.destroy', $item->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Yakin hapus data?')" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $pembangunan->links() }}
</div>
@endsection
