@extends('layouts.app')

@section('content')
<div class="container py-4">

    <!-- Header -->
    <div class="p-4 mb-4 rounded-4 text-white shadow"
         style="background: linear-gradient(135deg, #f6c23e, #e74a3b);">
        <div class="d-flex justify-content-between align-items-center flex-column flex-md-row">
            <h3 class="fw-bold mb-2 mb-md-0">✏️ Edit Buku</h3>
            <a href="/buku" class="btn btn-light rounded-3 px-4 fw-semibold">
                ⬅ Kembali
            </a>
        </div>
    </div>

    <!-- Error Alert -->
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

    <!-- Card Form -->
    <div class="card border-0 shadow-sm rounded-4 form-card">
        <div class="card-body p-4 p-md-5">

            <form action="/buku/{{ $buku->id }}/update" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label fw-semibold">Judul Buku</label>
                    <input type="text"
                        name="judul"
                        class="form-control rounded-3 form-input"
                        value="{{ old('judul', $buku->judul) }}"
                        required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Stok Buku</label>
                    <input type="number"
                        name="stok"
                        class="form-control rounded-3 form-input"
                        value="{{ old('stok', $buku->stok) }}"
                        required>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-3 mt-4">
                    <button class="btn btn-primary rounded-3 px-4 fw-semibold">
                        💾 Update
                    </button>

                    <a href="/buku" class="btn btn-outline-secondary rounded-3 px-4">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

<style>
/* Card Hover */
.form-card {
    transition: 0.3s ease;
}

.form-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.05);
}

/* Input Focus Effect */
.form-input:focus {
    border-color: #4e73df;
    box-shadow: 0 0 0 0.2rem rgba(78,115,223,0.25);
}

/* Responsive padding */
@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem !important;
    }
}
</style>

@endsection
