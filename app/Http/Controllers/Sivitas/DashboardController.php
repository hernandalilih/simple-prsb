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

        // Daftar kategori laporan. Tambah kategori baru cukup di sini.
        $kategoriLaporan = [
            'publikasi' => ['label' => 'Publikasi', 'icon' => 'bi-journal-text'],
            // 'pengabdian' => ['label' => 'Pengabdian', 'icon' => 'bi-people'],
            // 'hki'        => ['label' => 'HKI',        'icon' => 'bi-award'],
        ];

        // DATA CONTOH SEMENTARA. Ganti dengan query database nanti.
        // kategori = salah satu key di atas, jenis = rincian di dalam kategori.
        $laporan = collect([
            ['judul' => 'Analisis Kualitas Layanan Puskesmas di Era Digital', 'kategori' => 'publikasi', 'jenis' => 'Jurnal Internasional',   'keterangan' => 'Jurnal Kesehatan Masyarakat',   'tanggal' => '2026-03-10', 'status' => 'menunggu'],
            ['judul' => 'Pemanfaatan Data Rekam Medis untuk Pelaporan Riset',  'kategori' => 'publikasi', 'jenis' => 'Jurnal Internasional',   'keterangan' => 'Journal of Health Informatics', 'tanggal' => '2025-11-02', 'status' => 'draft'],
            ['judul' => 'Evaluasi Program Kesehatan Ibu dan Anak',             'kategori' => 'publikasi', 'jenis' => 'Jurnal Internasional',   'keterangan' => 'Jurnal Epidemiologi',           'tanggal' => '2026-01-15', 'status' => 'revisi'],
            ['judul' => 'Transformasi Digital Pelayanan Kesehatan Primer',     'kategori' => 'publikasi', 'jenis' => 'Buku/Bab Internasional', 'keterangan' => 'Springer',                      'tanggal' => '2025-08-21', 'status' => 'terverifikasi'],
        ])->map(fn ($row) => (object) array_merge($row, ['tanggal' => Carbon::parse($row['tanggal'])]));

        // Status dihitung dari SEMUA kategori
        $stats = [
            'draft'         => $laporan->where('status', 'draft')->count(),
            'menunggu'      => $laporan->where('status', 'menunggu')->count(),
            'revisi'        => $laporan->where('status', 'revisi')->count(),
            'terverifikasi' => $laporan->where('status', 'terverifikasi')->count(),
        ];

        // Kartu per kategori: jumlah + rincian per jenis
        $kategoriCards = collect($kategoriLaporan)->map(function ($k, $key) use ($laporan) {
            $items = $laporan->where('kategori', $key);

            return [
                'key'     => $key,
                'label'   => $k['label'],
                'icon'    => $k['icon'],
                'jumlah'  => $items->count(),
                'rincian' => $items->groupBy('jenis')->map(fn ($g, $jenis) => $g->count().' '.$jenis)->implode(', '),
            ];
        })->values();

        // Filter kategori (?kategori=publikasi), kosong = semua
        $kategoriAktif = $request->query('kategori');
        if (! array_key_exists($kategoriAktif, $kategoriLaporan)) {
            $kategoriAktif = null;
        }

        $laporanTerbaru = $laporan
            ->when($kategoriAktif, fn ($c) => $c->where('kategori', $kategoriAktif))
            ->sortByDesc('tanggal')
            ->take(5);

        $totalLaporan = $laporan->count();

        // Capaian SKP (contoh sementara)
        $capaian = [
            ['kode' => 'PK-1',   'nama' => 'Pendanaan',                           'target' => 1,  'capaian' => 0,  'proyeksi' => ['Proyeksi' => 1],              'resiko' => 'Sangat Tinggi'],
            ['kode' => 'PK-3',   'nama' => 'Penerapan Hasil Riset dan Teknologi', 'target' => 1,  'capaian' => 0,  'proyeksi' => ['Proyeksi' => 0],              'resiko' => 'Sangat Tinggi'],
            ['kode' => 'PK-5',   'nama' => 'Publikasi',                           'target' => 1,  'capaian' => 3,  'proyeksi' => ['Accepted' => 1, 'Lain' => 2], 'resiko' => 'Sangat Rendah'],
            ['kode' => 'SKP-1',  'nama' => 'Kegiatan Riset',                      'target' => 1,  'capaian' => 1,  'proyeksi' => ['Proyeksi' => 0],              'resiko' => 'Sangat Rendah'],
            ['kode' => 'SKP-2',  'nama' => 'Proposal',                            'target' => 1,  'capaian' => 0,  'proyeksi' => ['Proyeksi' => 2],              'resiko' => 'Sangat Tinggi'],
            ['kode' => 'SKP-4',  'nama' => 'Pelatihan & Pendidikan',              'target' => 1,  'capaian' => 2,  'proyeksi' => ['Proyeksi' => 0],              'resiko' => 'Sangat Rendah'],
            ['kode' => 'Sitasi', 'nama' => 'Sitasi',                              'target' => 10, 'capaian' => 19, 'proyeksi' => [],                             'resiko' => 'Sangat Rendah'],
        ];

        return view('sivitas.dashboard', compact(
            'user', 'stats', 'capaian', 'kategoriLaporan', 'kategoriCards',
            'kategoriAktif', 'laporanTerbaru', 'totalLaporan'
        ));
    }
}