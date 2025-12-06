@extends('layouts.frontend')

@section('title', 'Profil Dinas PERKIM')

@section('content')

<div class="container py-4">

    <h2 class="mb-4">Profil Dinas Perumahan dan Permukiman</h2>

    <!-- VISI MISI -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h4>Visi</h4>
            <p>
                “Terwujudnya lingkungan permukiman yang layak huni, nyaman, dan berkelanjutan untuk seluruh masyarakat.”
            </p>

            <h4 class="mt-4">Misi</h4>
            <ul>
                <li>Meningkatkan kualitas perumahan dan permukiman.</li>
                <li>Menyelenggarakan pembangunan sarana dan prasarana permukiman.</li>
                <li>Mendorong peran masyarakat dalam pengelolaan lingkungan.</li>
                <li>Mewujudkan pelayanan publik di bidang perkim yang transparan dan akuntabel.</li>
            </ul>
        </div>
    </div>

    <!-- TUGAS DAN FUNGSI -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h4>Tugas dan Fungsi</h4>
            <p>
                Dinas PERKIM memiliki tugas melaksanakan urusan pemerintahan daerah di bidang perumahan dan kawasan permukiman. 
            </p>

            <h5 class="mt-3">Fungsi:</h5>
            <ul>
                <li>Perencanaan pembangunan perumahan dan permukiman.</li>
                <li>Pelaksanaan pembangunan rumah layak huni.</li>
                <li>Peningkatan kualitas lingkungan permukiman.</li>
                <li>Pengelolaan prasarana lingkungan.</li>
                <li>Pelayanan informasi dan pengaduan masyarakat.</li>
            </ul>
        </div>
    </div>

    <!-- STRUKTUR ORGANISASI -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h4>Struktur Organisasi</h4>
            <p>Struktur organisasi Dinas PERKIM terdiri dari:</p>
            <ul>
                <li>Kepala Dinas</li>
                <li>Sekretariat</li>
                <li>Bidang Perumahan</li>
                <li>Bidang Permukiman</li>
                <li>Bidang Prasarana Sarana Umum</li>
                <li>Bidang Tata Ruang</li>
            </ul>
        </div>
    </div>

    <!-- KEPALA DINAS -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h4>Kepala Dinas</h4>

            <div class="d-flex align-items-center mt-3">
                <img src="{{ asset('images/kepala-dinas.jpg') }}" alt="Kepala Dinas"
                     style="width:120px; height:120px; object-fit:cover; border-radius:10px; margin-right:20px;">

                <div>
                    <h5 class="mb-1">Nama Kepala Dinas</h5>
                    <p class="text-muted mb-0">Dinas Perumahan dan Permukiman</p>
                </div>
            </div>

            <p class="mt-3">
                “Kami berkomitmen untuk mewujudkan lingkungan permukiman yang aman, nyaman, dan berkelanjutan,
                serta menyediakan layanan publik terbaik untuk masyarakat.”
            </p>

        </div>
    </div>

</div>

@endsection
