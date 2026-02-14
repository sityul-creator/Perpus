@extends('layouts.app')

@section('content')
<div class="container py-4">

    <!-- Header -->
    <div class="p-4 mb-4 rounded-4 text-white shadow"
         style="background: linear-gradient(135deg, #4e73df, #224abe);">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="fw-bold mb-0">📚 Data Buku</h3>
            <span class="small">Manajemen Data Buku Perpustakaan</span>
        </div>
    </div>

    <!-- Alert Error -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-3">
            <strong>⚠ Terjadi Kesalahan!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Alert Success -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3">
            ✅ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Card Form -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 form-card">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">➕ Tambah Buku</h5>

            <form action="/buku" method="POST" class="row g-3">
                @csrf

                <div class="col-12 col-md-6">
                    <input type="text" name="judul"
                        class="form-control rounded-3"
                        placeholder="Masukkan Judul Buku" required>
                </div>

                <div class="col-12 col-md-3">
                    <input type="number" name="stok"
                        class="form-control rounded-3"
                        placeholder="Stok Buku" required>
                </div>

                <div class="col-12 col-md-3">
                    <button class="btn btn-success w-100 rounded-3 fw-semibold">
                        💾 Simpan
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- Card Table -->
    <div class="card border-0 shadow-sm rounded-4 table-card">
        <div class="card-body p-4">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Judul Buku</th>
                            <th width="15%">Stok</th>
                            <th width="20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($buku as $item)
                            <tr>
                                <td>{{ $buku->firstItem() + $loop->index }}</td>
                                <td class="fw-medium">{{ $item->judul }}</td>
                                <td>
                                    <span class="badge
                                        {{ $item->stok <= 3 ? 'bg-danger' : ($item->stok <= 7 ? 'bg-warning text-dark' : 'bg-success') }}">
                                        {{ $item->stok }} Buku
                                    </span>
                                </td>
                                <td class="text-center">

                                    <a href="/buku/{{ $item->id }}/edit"
                                        class="btn btn-warning btn-sm rounded-3">
                                        ✏ Edit
                                    </a>

                                    <a href="/buku/{{ $item->id }}/hapus"
                                        class="btn btn-danger btn-sm rounded-3"
                                        onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                        🗑 Hapus
                                    </a>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-book fs-1 d-block mb-2"></i>
                                        Belum ada data buku
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $buku->links() }}
            </div>

        </div>
    </div>

</div>

<style>
/* Hover Card */
.form-card,
.table-card {
    transition: 0.3s ease;
}

.form-card:hover,
.table-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.05);
}

/* Table Row Hover */
.table tbody tr:hover {
    background-color: #f8f9fa;
    transition: 0.2s;
}

/* Responsive spacing fix */
@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem !important;
    }
}
</style>

@endsection
