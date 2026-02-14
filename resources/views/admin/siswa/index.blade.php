@extends('layouts.app')

@section('content')
<div class="container py-4">

    <!-- Header -->
    <div class="p-4 mb-4 rounded-4 text-white shadow"
         style="background: linear-gradient(135deg, #1cc88a, #36b9cc);">
        <div class="d-flex justify-content-between align-items-center flex-column flex-md-row">
            <h3 class="fw-bold mb-2 mb-md-0">👨‍🎓 Data Siswa</h3>
            <span class="small">Manajemen Data Siswa</span>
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
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3">
            ✅ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif


    <!-- Card Form -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 form-card">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">➕ Tambah Siswa</h5>

            <form action="/siswa" method="POST" class="row g-3">
                @csrf

                <div class="col-12 col-md-5">
                    <label class="form-label fw-semibold">Nama Siswa</label>
                    <input type="text"
                           name="nama"
                           class="form-control rounded-3 form-input"
                           placeholder="Masukkan Nama Siswa"
                           required>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold">Kelas</label>
                    <input type="text"
                           name="kelas"
                           class="form-control rounded-3 form-input"
                           placeholder="Contoh: XII RPL 1"
                           required>
                </div>

                <div class="col-12 col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-100 rounded-3 fw-semibold">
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
                            <th width="60">No</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th width="240" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($siswa as $s)
                        <tr>
                            <td>{{ $siswa->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $s->nama }}</td>
                            <td>
                                <span class="badge bg-success text-white px-3 py-2">
                                    {{ $s->kelas }}
                                </span>
                            <td class="text-center">

                                <a href="/siswa/{{ $s->id }}/detail"
                                   class="btn btn-info btn-sm rounded-3">
                                    👁 Detail
                                </a>

                                <a href="/siswa/{{ $s->id }}/edit"
                                   class="btn btn-warning btn-sm rounded-3">
                                    ✏ Edit
                                </a>

                                <a href="/siswa/{{ $s->id }}/delete"
                                   class="btn btn-danger btn-sm rounded-3"
                                   onclick="return confirm('Yakin hapus data siswa ini?')">
                                    🗑 Hapus
                                </a>

                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-people fs-1 d-block mb-2"></i>
                                    Belum ada data siswa
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $siswa->links() }}
            </div>

        </div>
    </div>

</div>

<style>
.form-card,
.table-card {
    transition: 0.3s ease;
}

.form-card:hover,
.table-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.05);
}

.form-input:focus {
    border-color: #1cc88a;
    box-shadow: 0 0 0 0.2rem rgba(28,200,138,0.25);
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
