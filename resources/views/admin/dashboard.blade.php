@extends('layouts.app')

@section('content')
<div class="container py-4">

    <!-- Header -->
    <div class="p-4 mb-4 rounded-4 text-white shadow"
         style="background: linear-gradient(135deg, #4e73df, #1cc88a);">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
            <h3 class="fw-bold mb-2 mb-md-0">📊 Dashboard Admin</h3>
            <span class="small">Selamat datang, Admin 👋</span>
        </div>
    </div>

    <!-- Statistik -->
    <div class="row g-4">

        <!-- Total Buku -->
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card stat-card border-0 shadow-sm h-100 text-center">
                <div class="card-body py-4">
                    <div class="icon-circle bg-primary mb-3">
                        <i class="bi bi-book text-white fs-3"></i>
                    </div>
                    <h6 class="text-muted">Total Buku</h6>
                    <h2 class="fw-bold">{{ $totalBuku }}</h2>
                </div>
            </div>
        </div>

        <!-- Total Siswa -->
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card stat-card border-0 shadow-sm h-100 text-center">
                <div class="card-body py-4">
                    <div class="icon-circle bg-success mb-3">
                        <i class="bi bi-people text-white fs-3"></i>
                    </div>
                    <h6 class="text-muted">Total Siswa</h6>
                    <h2 class="fw-bold">{{ $totalSiswa }}</h2>
                </div>
            </div>
        </div>

        <!-- Peminjaman Aktif -->
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card stat-card border-0 shadow-sm h-100 text-center">
                <div class="card-body py-4">
                    <div class="icon-circle bg-danger mb-3">
                        <i class="bi bi-journal-check text-white fs-3"></i>
                    </div>
                    <h6 class="text-muted">Peminjaman Aktif</h6>
                    <h2 class="fw-bold">{{ $totalPeminjamanAktif }}</h2>
                </div>
            </div>
        </div>

    </div>

    <!-- Menu Navigasi -->
    <div class="card shadow-lg border-0 rounded-4 mt-5">
        <div class="card-body">
            <h5 class="mb-3 fw-bold">⚙️ Menu Manajemen</h5>

            <div class="row g-3">

                <div class="col-12 col-md-4">
                    <a href="/buku" class="btn btn-primary w-100 py-3 rounded-3">
                        📚 Kelola Buku
                    </a>
                </div>

                <div class="col-12 col-md-4">
                    <a href="/peminjaman" class="btn btn-warning w-100 py-3 rounded-3 text-white">
                        🔄 Peminjaman Buku
                    </a>
                </div>

                <div class="col-12 col-md-4">
                    <a href="/siswa" class="btn btn-success w-100 py-3 rounded-3">
                        👨‍🎓 Data Siswa
                    </a>
                </div>

            </div>
        </div>
    </div>

</div>

<style>
/* Hover Card */
.stat-card {
    transition: all 0.3s ease;
    border-radius: 20px;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 25px rgba(0,0,0,0.1);
}

/* Icon Circle */
.icon-circle {
    width: 60px;
    height: 60px;
    margin: auto;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Menu Button */
.menu-btn {
    transition: 0.3s ease;
    font-weight: 500;
}

.menu-btn:hover {
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    color: white;
    transform: scale(1.03);
}
</style>

@endsection
