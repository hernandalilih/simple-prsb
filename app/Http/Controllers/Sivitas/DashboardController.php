<?php

namespace App\Http\Controllers\Sivitas;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        // DATA CONTOH SEMENTARA. Ganti dengan query database nanti.
        $publikasi = collect([
            ['judul' => 'Analisis Kualitas Layanan Puskesmas di Era Digital', 'publisher' => 'Jurnal Kesehatan Masyarakat',   'kategori' => 'jurnal',   'tanggal' => '2026-03-10', 'status' => 'menunggu'],
            ['judul' => 'Pemanfaatan Data Rekam Medis untuk Pelaporan Riset',  'publisher' => 'Journal of Health Informatics', 'kategori' => 'jurnal',   'tanggal' => '2025-11-02', 'status' => 'draft'],
            ['judul' => 'Evaluasi Program Kesehatan Ibu dan Anak',             'publisher' => 'Jurnal Epidemiologi',           'kategori' => 'jurnal',   'tanggal' => '2026-01-15', 'status' => 'revisi'],
            ['judul' => 'Transformasi Digital Pelayanan Kesehatan Primer',     'publisher' => 'Springer',                      'kategori' => 'buku_bab', 'tanggal' => '2025-08-21', 'status' => 'terverifikasi'],
        ])->map(fn ($row) => (object) array_merge($row, ['tanggal' => Carbon::parse($row['tanggal'])]));

        $stats = [
            'draft'         => $publikasi->where('status', 'draft')->count(),
            'menunggu'      => $publikasi->where('status', 'menunggu')->count(),
            'revisi'        => $publikasi->where('status', 'revisi')->count(),
            'terverifikasi' => $publikasi->where('status', 'terverifikasi')->count(),
        ];

        $perKategori = [
            'jurnal'   => $publikasi->where('kategori', 'jurnal')->count(),
            'buku_bab' => $publikasi->where('kategori', 'buku_bab')->count(),
        ];

        $publikasiTerbaru = $publikasi->sortByDesc('tanggal')->take(5);

        return view('sivitas.dashboard', compact('user', 'stats', 'perKategori', 'publikasiTerbaru'));
    }
}