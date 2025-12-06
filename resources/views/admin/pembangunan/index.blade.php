@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Data Pembangunan</h3>

    <a href="{{ route('admin.pembangunan.create') }}" class="btn btn-primary mb-3">Tambah Data</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($pembangunan->count())
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kegiatan</th>
                <th>Lokasi</th>
                <th>Tahun</th>
                <th>Anggaran</th>
                <th>Progres</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembangunan as $item)
            <tr>
                <td>{{ $loop->iteration + ($pembangunan->currentPage()-1) * $pembangunan->perPage() }}</td>
                <td>{{ $item->nama_kegiatan }}</td>
                <td>{{ $item->lokasi }}</td>
                <td>{{ $item->tahun }}</td>
                <td>{{ $item->anggaran ?? '-' }}</td>
                <td>{{ $item->progres ?? '-' }}</td>
                <td>
                    <a href="{{ route('admin.pembangunan.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.pembangunan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $pembangunan->links() }}
    @else
        <div class="alert alert-info">Belum ada data pembangunan.</div>
    @endif
</div>
@endsection
