<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Sivitas | SIMPLE-PRSB</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('assets/css/sivitas-dashboard.css') }}">
</head>
<body>

@php
    $nama    = $user->sdm->nama_pegawai ?? 'Pengguna';
    $tanggal = \Carbon\Carbon::now()->locale('id')->translatedFormat('l, j F Y');

    $statusLabel = [
        'draft'         => 'Draft',
        'menunggu'      => 'Menunggu verifikasi',
        'revisi'        => 'Perlu revisi',
        'terverifikasi' => 'Terverifikasi',
    ];

    $kategoriLabel = [
        'jurnal'   => 'Jurnal Internasional',
        'buku_bab' => 'Buku/Bab Internasional',
    ];
@endphp

<div class="app">

    <aside class="sidebar">
        <a href="{{ route('sivitas.dashboard') }}" class="brand">
            <img src="{{ asset('assets/images/logo-prsb.png') }}" alt="Logo PRSB">
            <span>SIMPLE-PRSB</span>
        </a>

        <nav class="menu">
            <a href="{{ route('sivitas.dashboard') }}" class="menu-item active">
                <i class="bi bi-grid"></i><span>Dashboard</span>
            </a>
            <a href="#" class="menu-item">
                <i class="bi bi-journal-text"></i><span>Publikasi</span>
            </a>
            <a href="#" class="menu-item">
                <i class="bi bi-person"></i><span>Profil</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            @if ($user->roles->count() > 1)
                <a href="{{ route('dashboard.choose') }}" class="menu-item">
                    <i class="bi bi-arrow-left-right"></i><span>Ganti Peran</span>
                </a>
            @endif

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-item">
                    <i class="bi bi-box-arrow-left"></i><span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="content">

        <header class="page-head">
            <div>
                <p class="date">{{ $tanggal }}</p>
                <h1>Halo, {{ $nama }}</h1>
                <p class="sub">
                    @if ($stats['revisi'] > 0)
                        Ada <strong>{{ $stats['revisi'] }}</strong> publikasi yang perlu direvisi.
                    @else
                        Tidak ada publikasi yang perlu direvisi.
                    @endif
                </p>
            </div>

            <a href="#" class="btn-primary">
                <i class="bi bi-plus-lg"></i><span>Tambah Publikasi</span>
            </a>
        </header>

        {{-- Status laporan --}}
        <section class="stats" aria-label="Status laporan">
            <div class="stat">
                <span class="stat-icon gray"><i class="bi bi-pencil"></i></span>
                <div><strong>{{ $stats['draft'] }}</strong><small>Draft</small></div>
            </div>
            <div class="stat">
                <span class="stat-icon blue"><i class="bi bi-clock"></i></span>
                <div><strong>{{ $stats['menunggu'] }}</strong><small>Menunggu verifikasi</small></div>
            </div>
            <div class="stat {{ $stats['revisi'] > 0 ? 'stat-alert' : '' }}">
                <span class="stat-icon amber"><i class="bi bi-exclamation-circle"></i></span>
                <div><strong>{{ $stats['revisi'] }}</strong><small>Perlu revisi</small></div>
            </div>
            <div class="stat">
                <span class="stat-icon green"><i class="bi bi-check-circle"></i></span>
                <div><strong>{{ $stats['terverifikasi'] }}</strong><small>Terverifikasi</small></div>
            </div>
        </section>

        {{-- Kategori laporan --}}
        <h2 class="section-title">Kategori laporan</h2>
        <section class="categories">
            <a href="#" class="category">
                <span class="stat-icon indigo"><i class="bi bi-journal-text"></i></span>
                <div>
                    <strong>{{ $perKategori['jurnal'] + $perKategori['buku_bab'] }}</strong>
                    <small>
                        Publikasi &middot;
                        {{ $perKategori['jurnal'] }} Jurnal,
                        {{ $perKategori['buku_bab'] }} Buku/Bab
                    </small>
                </div>
                <i class="bi bi-chevron-right category-arrow" aria-hidden="true"></i>
            </a>
        </section>

        {{-- Publikasi terbaru --}}
        <section class="panel">
            <h2 class="section-title">Publikasi terbaru</h2>

            @if ($publikasiTerbaru->isEmpty())
                <p class="empty">Belum ada publikasi.</p>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($publikasiTerbaru as $p)
                                <tr>
                                    <td class="cell-title">
                                        <strong>{{ $p->judul }}</strong>
                                        <small>{{ $p->publisher }} &middot; {{ $p->tanggal->translatedFormat('j M Y') }}</small>
                                    </td>
                                    <td>{{ $kategoriLabel[$p->kategori] ?? $p->kategori }}</td>
                                    <td>
                                        <span class="badge badge-{{ $p->status }}">
                                            {{ $statusLabel[$p->status] ?? $p->status }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

    </main>
</div>

</body>
</html>