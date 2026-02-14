<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PeminjamanExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Peminjaman::with(['siswa', 'buku'])->get()->map(function ($p) {
            return [
                'Nama Siswa' => $p->siswa->nama,
                'Judul Buku' => $p->buku->judul,
                'Tanggal Pinjam' => $p->tanggal_pinjam,
                'Tanggal Kembali' => $p->tanggal_kembali ?? '-',
                'Status' => $p->status,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Nama Siswa',
            'Judul Buku',
            'Tanggal Pinjam',
            'Tanggal Kembali',
            'Status'
        ];
    }
}
