@extends('layouts.app')

@section('content')
<div class="container py-4">

    <!-- Header -->
    <div class="p-4 mb-4 rounded-4 text-white shadow"
         style="background: linear-gradient(135deg, #36b9cc, #4e73df);">
        <div class="d-flex justify-content-between align-items-center flex-column flex-md-row">
            <h3 class="fw-bold mb-2 mb-md-0">📚 Peminjaman Buku</h3>
            <span class="small">Manajemen Data Peminjaman</span>
        </div>
    </div>

    <!-- Alert Error -->
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-3">
            ⚠ {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Card Form Peminjaman -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 form-card">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">➕ Tambah Peminjaman</h5>

            <form action="/peminjaman" method="POST" class="row g-3">
                @csrf

                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold">Siswa</label>
                    <select name="siswa_id" class="form-select rounded-3" required>
                        <option value="">Pilih Siswa</option>
                        @foreach ($siswa as $s)
                            <option value="{{ $s->id }}">{{ $s->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold">Buku</label>
                    <select name="buku_id" class="form-select rounded-3" required>
                        <option value="">Pilih Buku</option>
                        @foreach ($buku as $b)
                            <option value="{{ $b->id }}">
                                {{ $b->judul }} (Stok: {{ $b->stok }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4 d-flex align-items-end">
                    <button class="btn btn-primary w-100 rounded-3 fw-semibold">
                        📥 Pinjam Buku
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- Filter & Export -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 filter-card">
        <div class="card-body p-4">
            <form method="GET" action="/peminjaman" class="row g-3 align-items-end">

                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold">Filter Status</label>
                    <select name="status" class="form-select rounded-3">
                        <option value="">Semua Status</option>
                        <option value="dipinjam" {{ request('status')=='dipinjam' ? 'selected' : '' }}>
                            Dipinjam
                        </option>
                        <option value="dikembalikan" {{ request('status')=='dikembalikan' ? 'selected' : '' }}>
                            Dikembalikan
                        </option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <button class="btn btn-secondary w-100 rounded-3">
                        🔎 Filter
                    </button>
                </div>

                <div class="col-6 col-md-3 ms-md-auto text-md-end">
                    <a href="/peminjaman/export" class="btn btn-success w-100 rounded-3">
                        📊 Export Excel
                    </a>
                </div>

            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card border-0 shadow-sm rounded-4 table-card">
        <div class="card-body p-4">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $p)
                        <tr>
                            <td>{{ $data->firstItem() + $loop->index }}</td>
                            <td class="fw-medium">{{ $p->siswa->nama }}</td>
                            <td>{{ $p->buku->judul }}</td>
                            <td>{{ $p->tanggal_pinjam }}</td>
                            <td>{{ $p->tanggal_kembali ?? '-' }}</td>
                            <td>
                                @if ($p->status == 'dipinjam')
                                    <span class="badge bg-warning text-dark px-3 py-2">
                                        Dipinjam
                                    </span>
                                @else
                                    <span class="badge bg-success px-3 py-2">
                                        Dikembalikan
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($p->status == 'dipinjam')
                                    <a href="/peminjaman/{{ $p->id }}/kembali"
                                       class="btn btn-sm btn-outline-success rounded-3 px-3"
                                       onclick="return confirm('Kembalikan buku ini?')">
                                        ↩ Kembalikan
                                    </a>
                                @else
                                    <span class="text-muted">Selesai</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-journal-x fs-1 d-block mb-2"></i>
                                    Belum ada data peminjaman
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $data->withQueryString()->links() }}
            </div>

        </div>
    </div>

</div>

<style>
.form-card,
.filter-card,
.table-card {
    transition: 0.3s ease;
}

.form-card:hover,
.filter-card:hover,
.table-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.05);
}

.table tbody tr:hover {
    background-color: #f8f9fa;
}

@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem !important;
    }
}
</style>

@endsection
