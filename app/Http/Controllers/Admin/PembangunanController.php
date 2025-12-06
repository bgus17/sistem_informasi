<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembangunan;
use Illuminate\Http\Request;

class PembangunanController extends Controller
{
    // Tampilkan daftar pembangunan (pagination)
    public function index()
    {
        $pembangunan = Pembangunan::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.pembangunan.index', compact('pembangunan'));
    }

    // Form tambah
    public function create()
    {
        return view('admin.pembangunan.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'tahun' => 'required|digits:4',
            'anggaran' => 'nullable|string|max:50',
            'progres' => 'nullable|string|max:50',
        ]);

        Pembangunan::create($request->only([
            'nama_kegiatan','lokasi','tahun','anggaran','progres'
        ]));

        return redirect()->route('admin.pembangunan.index')
            ->with('success', 'Data pembangunan berhasil ditambahkan.');
    }

    // Form edit
    public function edit(Pembangunan $pembangunan)
    {
        return view('admin.pembangunan.edit', compact('pembangunan'));
    }

    // Perbarui data
    public function update(Request $request, Pembangunan $pembangunan)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'tahun' => 'required|digits:4',
            'anggaran' => 'nullable|string|max:50',
            'progres' => 'nullable|string|max:50',
        ]);

        $pembangunan->update($request->only([
            'nama_kegiatan','lokasi','tahun','anggaran','progres'
        ]));

        return redirect()->route('admin.pembangunan.index')
            ->with('success', 'Data pembangunan berhasil diperbarui.');
    }

    // Hapus data
    public function destroy(Pembangunan $pembangunan)
    {
        $pembangunan->delete();

        return redirect()->route('admin.pembangunan.index')
            ->with('success', 'Data pembangunan berhasil dihapus.');
    }
}
