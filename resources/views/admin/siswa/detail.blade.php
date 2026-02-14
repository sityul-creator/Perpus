@extends('layouts.app')

@section('content')
<div class="container py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">
                <i class="bi bi-person-circle me-2 text-primary"></i>Detail Siswa
            </h3>
            <small class="text-muted">Informasi lengkap dan riwayat peminjaman</small>
        </div>
        <a href="/siswa" class="btn btn-light rounded-3 px-4 fw-semibold">
                ⬅ Kembali
            </a>
    </div>

    <!-- Card Data Siswa -->
    <div class="card border-0 shadow rounded-4 mb-4" style="border-left: 5px solid #0d6efd;">
        <div class="card-body p-4">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Nama Siswa</label>
                    <div class="fw-bold fs-5 text-dark">
                        {{ $siswa->nama }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Kelas</label>
                    <div class="fw-bold fs-5 text-dark">
                        {{ $siswa->kelas }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Riwayat -->
    <div class="card border-0 shadow rounded-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-book-half me-2 text-success"></i>
                Riwayat Peminjaman Buku
            </h5>

            <div class="table-responsive">
                <table class="table align-middle table-borderless">

                    <thead class="border-bottom">
                        <tr class="text-muted">
                            <th width="5%">No</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($siswa->peminjaman as $p)
                        <tr class="border-bottom">
                            <td class="fw-semibold">{{ $loop->iteration }}</td>
                            <td>
                                <i class="bi bi-journal-bookmark-fill text-primary me-2"></i>
                                {{ $p->buku->judul ?? '-' }}
                            </td>
                            <td>
                                <i class="bi bi-calendar-event text-muted me-1"></i>
                                {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}
                            </td>
                            <td>
                                @if($p->status == 'dipinjam')
                                    <span class="badge bg-warning bg-opacity-25 text-warning rounded-pill px-3 py-2">
                                        Dipinjam
                                    </span>
                                @elseif($p->status == 'dikembalikan')
                                    <span class="badge bg-success bg-opacity-25 text-success rounded-pill px-3 py-2">
                                        Dikembalikan
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-25 text-secondary rounded-pill px-3 py-2">
                                        {{ $p->status }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum pernah meminjam buku
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>
@endsection
