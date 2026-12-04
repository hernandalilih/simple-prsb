<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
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
@endphp

<div class="app">

    {{-- Sidebar (desktop) / bottom bar (mobile) --}}
    <aside class="sidebar">
        <a href="{{ route('sivitas.dashboard') }}" class="brand">
            <img src="{{ asset('assets/images/logo-prsb.png') }}" alt="Logo PRSB">
            <span>SIMPLE-PRSB</span>
        </a>

        <nav class="menu" aria-label="Menu utama">
            <a href="{{ route('sivitas.dashboard') }}" class="menu-item active" aria-current="page">
                <i class="bi bi-grid"></i><span>Dashboard</span>
            </a>
            <a href="#" class="menu-item">
                <i class="bi bi-file-earmark-text"></i><span>Laporan Saya</span>
            </a>
            <a href="#" class="menu-item">
                <i class="bi bi-plus-circle"></i><span>Buat Laporan</span>
            </a>
            <a href="#" class="menu-item">
                <i class="bi bi-person"></i><span>Profil</span>
            </a>

            <div class="menu-bottom">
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
        </nav>
    </aside>

    <main class="content">

        {{-- Banner: sapaan + ringkasan + satu tombol aksi --}}
        <section class="hero">
            <div class="hero-body">
                <p class="hero-label">{{ $tanggal }}</p>
                <h1>Halo, {{ $nama }}</h1>
                <p class="hero-text">
                    @if ($stats['revisi'] > 0)
                        Ada <strong>{{ $stats['revisi'] }}</strong> laporan yang perlu direvisi.
                    @else
                        Tidak ada laporan yang perlu direvisi.
                    @endif
                </p>
            </div>

            <a href="#" class="btn-accent">
                <i class="bi bi-plus-lg"></i><span>Buat Laporan</span>
            </a>
        </section>

        {{-- Status (semua kategori) --}}
        <section class="stats" aria-label="Status laporan">
            <div class="stat">
                <span class="tile gray"><i class="bi bi-pencil"></i></span>
                <div><strong>{{ $stats['draft'] }}</strong><small>Draft</small></div>
            </div>
            <div class="stat">
                <span class="tile blue"><i class="bi bi-clock"></i></span>
                <div><strong>{{ $stats['menunggu'] }}</strong><small>Menunggu verifikasi</small></div>
            </div>
            <div class="stat {{ $stats['revisi'] > 0 ? 'stat-alert' : '' }}">
                <span class="tile amber"><i class="bi bi-exclamation-circle"></i></span>
                <div><strong>{{ $stats['revisi'] }}</strong><small>Perlu revisi</small></div>
            </div>
            <div class="stat">
                <span class="tile green"><i class="bi bi-check-circle"></i></span>
                <div><strong>{{ $stats['terverifikasi'] }}</strong><small>Terverifikasi</small></div>
            </div>
        </section>

        {{-- Capaian SKP --}}
        <section class="card">
            <h2 class="section-title">Capaian SKP</h2>

            <div class="capaian" aria-label="Capaian SKP">
                @foreach ($capaian as $c)
                    @php
                        $target   = $c['target'];
                        $persen   = $target > 0 ? min(100, round($c['capaian'] / $target * 100)) : 0;
                        $risk     = \Illuminate\Support\Str::slug($c['resiko']);
                        $proyeksi = collect($c['proyeksi'] ?? [])->filter(fn ($v) => $v > 0);
                        $projText = $proyeksi->count() > 1
                            ? $proyeksi->map(fn ($v, $k) => "$k $v")->implode(' · ')
                            : $proyeksi->sum();
                    @endphp

                    <div class="cap risk-{{ $risk }}">
                        <div class="cap-top">
                            <span class="cap-code">{{ $c['kode'] }}</span>
                            <span class="risk-badge">{{ $c['resiko'] }}</span>
                        </div>
                        <p class="cap-name" title="{{ $c['nama'] }}">{{ $c['nama'] }}</p>

                        <strong>{{ $c['capaian'] }}<span>/{{ $target }}</span></strong>
                        <div class="cap-bar" role="progressbar" aria-valuenow="{{ $persen }}" aria-valuemin="0" aria-valuemax="100">
                            <span style="width: {{ $persen }}%"></span>
                        </div>

                        @if ($proyeksi->isNotEmpty())
                            <p class="cap-proj"><i class="bi bi-hourglass-split"></i>Proyeksi: <b>{{ $projText }}</b></p>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Kategori laporan: pintu masuk ke tiap jenis laporan --}}
        <section class="card">
            <h2 class="section-title">Kategori laporan</h2>

            <div class="kategori">
                @foreach ($kategoriCards as $k)
                    <a href="#" class="kat">
                        <span class="tile indigo small"><i class="bi {{ $k['icon'] }}"></i></span>
                        <div>
                            <strong>{{ $k['label'] }}</strong>
                            <small>{{ $k['rincian'] ?: 'Belum ada laporan' }}</small>
                        </div>
                        <span class="kat-count">{{ $k['jumlah'] }}</span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Laporan terbaru --}}
        <section class="card">
            <div class="panel-head">
                <h2 class="section-title">Laporan terbaru</h2>
                <a href="#" class="link-more">Lihat semua ({{ $totalLaporan }})</a>
            </div>

            {{-- Filter kategori: tampil setelah ada lebih dari 1 kategori --}}
            @if (count($kategoriLaporan) > 1)
                <nav class="chips" aria-label="Filter kategori">
                    <a href="{{ request()->url() }}" class="chip {{ $kategoriAktif ? '' : 'active' }}">Semua</a>
                    @foreach ($kategoriLaporan as $key => $k)
                        <a href="{{ request()->url() }}?kategori={{ $key }}" class="chip {{ $kategoriAktif === $key ? 'active' : '' }}">{{ $k['label'] }}</a>
                    @endforeach
                </nav>
            @endif

            @if ($laporanTerbaru->isEmpty())
                <p class="empty">Belum ada laporan. Klik “Buat Laporan” untuk memulai.</p>
            @else
                <ul class="list">
                    @foreach ($laporanTerbaru as $p)
                        <li class="item">
                            <span class="tile indigo small">
                                <i class="bi {{ $kategoriLaporan[$p->kategori]['icon'] ?? 'bi-file-earmark-text' }}"></i>
                            </span>
                            <div class="item-main">
                                <strong>{{ $p->judul }}</strong>
                                <small>
                                    {{ $p->jenis }}
                                    @if ($p->keterangan) &middot; {{ $p->keterangan }} @endif
                                    &middot; {{ $p->tanggal->translatedFormat('j M Y') }}
                                </small>
                            </div>
                            <span class="badge badge-{{ $p->status }}">
                                {{ $statusLabel[$p->status] ?? $p->status }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

    </main>
</div>

</body>
</html>