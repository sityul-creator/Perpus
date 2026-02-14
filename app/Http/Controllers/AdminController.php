<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Siswa;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /* ======================
       DASHBOARD
       ====================== */
    public function dashboard()
{
    $totalBuku = Buku::count();
    $totalSiswa = Siswa::count();

    $totalPeminjamanAktif = Peminjaman::where('status', 'dipinjam')->count();

    return view('admin.dashboard', compact(
        'totalBuku',
        'totalSiswa',
        'totalPeminjamanAktif'
    ));
}

    /* ======================
       CRUD BUKU
       ====================== */

    // Tampilkan data buku
    public function buku()
{
    $buku = Buku::paginate(5); // 5 data per halaman

    return view('admin.buku.index', compact('buku'));
}

    // Simpan buku baru
    public function storeBuku(Request $request)
{
    $request->validate([
        'judul' => 'required',
        'stok' => 'required|integer|min:0',
    ], [
        'judul.required' => 'Judul wajib diisi',
        'stok.required' => 'Stok wajib diisi',
        'stok.integer' => 'Stok harus angka',
        'stok.min' => 'Stok tidak boleh negatif',
    ]);

    Buku::create($request->all());

    return redirect()->back()
        ->with('success', 'Buku berhasil ditambahkan');
}

    // edit buku
    public function editBuku($id)
    {
        $buku = Buku::findOrFail($id);

        return view('admin.buku.edit', compact('buku'));
    }

    // Proses update buku
    public function updateBuku(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required',
            'stok' => 'required|integer|min:0',
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($request->all());

        return redirect('/buku');
    }

    // Hapus buku
    public function deleteBuku($id)
    {
        Buku::findOrFail($id)->delete();

        return redirect()->back();
    }

    /* ======================
       PEMINJAMAN BUKU
       ====================== */

    // Tampilkan form & data peminjaman
    public function peminjaman(Request $request)
{
    $siswa = Siswa::all();
    $buku = Buku::all();

    $query = Peminjaman::with(['siswa', 'buku']);

    // Jika ada filter status
    if ($request->status) {
        $query->where('status', $request->status);
    }

    $data = $query->paginate(5);

    return view('admin.peminjaman.index', compact('siswa', 'buku', 'data'));
}

    // Proses peminjaman
    public function storePeminjaman(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'buku_id' => 'required',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stok <= 0) {
            return redirect()->back()->with('error', 'Stok buku habis');
        }

        Peminjaman::create([
            'siswa_id' => $request->siswa_id,
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => now(),
            'status' => 'dipinjam',
        ]);

        $buku->decrement('stok');

        return redirect()->back();
    }

    public function kembalikan($id)
{
    $peminjaman = Peminjaman::with('buku')->findOrFail($id);

    // Cegah pengembalian ganda
    if ($peminjaman->status === 'dikembalikan') {
        return redirect()->back();
    }

    // Update status peminjaman
    $peminjaman->update([
        'status' => 'dikembalikan',
        'tanggal_kembali' => now()->toDateString()
    ]);

    return redirect()->back()->with('success', 'Buku berhasil dikembalikan');
}


/* ======================
   CRUD SISWA
   ====================== */

// Tampilkan data siswa
public function siswa()
{
     $siswa = Siswa::paginate(5);

    return view('admin.siswa.index', compact('siswa'));
}

// Simpan data siswa
public function storeSiswa(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'kelas' => 'required',
    ], [
        'nama.required' => 'Nama wajib diisi',
        'kelas.required' => 'Kelas wajib diisi',
    ]);

    Siswa::create([
        'nama' => $request->nama,
        'kelas' => $request->kelas,
    ]);

    return redirect()->back()
        ->with('success', 'Data siswa berhasil ditambahkan');
}

// Form edit siswa
public function editSiswa($id)
{
    $siswa = Siswa::findOrFail($id);

    return view('admin.siswa.edit', compact('siswa'));
}

// Update data siswa
public function updateSiswa(Request $request, $id)
{
    $request->validate([
        'nama' => 'required',
        'kelas' => 'required',
    ]);

    $siswa = Siswa::findOrFail($id);

    $siswa->update([
        'nama' => $request->nama,
        'kelas' => $request->kelas,
    ]);

    return redirect('/siswa')->with('success', 'Data siswa berhasil diupdate');
}

// Hapus siswa
public function deleteSiswa($id)
{
    $siswa = Siswa::findOrFail($id);
    $siswa->delete();

    return redirect()->back()->with('success', 'Data siswa berhasil dihapus');
}

public function detailSiswa($id)
{
    $siswa = Siswa::with('peminjaman.buku')->findOrFail($id);

    return view('admin.siswa.detail', compact('siswa'));
}

}




