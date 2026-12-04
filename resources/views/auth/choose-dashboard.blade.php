<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f1f3d">

    <title>Pilih Dashboard | SIMPLE-PRSB</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/choose-dashboard.css') }}">
</head>

<body>

    @php
        // Ikon per role (kunci = slug di tabel roles)
        $roleIcons = [
            'sivitas'     => 'bi-person-badge',
            'pme'         => 'bi-bar-chart-line',
            'verifikator' => 'bi-patch-check',
            'kapus'       => 'bi-building',
        ];

        // Nama user diambil dari tabel SDM
        $sdm = auth()->user()->sdm;

        $namaLengkap = $sdm
            ? trim(
                ($sdm->gelar_depan ? $sdm->gelar_depan . ' ' : '')
                . $sdm->nama_pegawai
                . ($sdm->gelar_belakang ? ', ' . $sdm->gelar_belakang : '')
            )
            : 'Pengguna';
    @endphp

    <main class="login-wrapper">

        <div class="login-container">

            {{-- ===== PANEL KIRI: BRANDING ===== --}}
            <section class="login-banner">

                <span class="shape shape-1" aria-hidden="true"></span>
                <span class="shape shape-2" aria-hidden="true"></span>
                <span class="shape shape-3" aria-hidden="true"></span>

                <div class="banner-content">

                    <img
                        src="{{ asset('assets/images/logo-prsb.png') }}"
                        alt="Logo PRSB"
                        class="main-logo"
                    >

                    <h1>
                        Sistem Informasi &amp; Pelaporan
                        <span>PRSB (SIMPLE-PRSB)</span>
                    </h1>

                </div>
            </section>

            {{-- ===== PANEL KANAN: PILIH DASHBOARD ===== --}}
            <section class="login-form-section">
                <div class="login-form-container">

                    <header class="form-heading">
                        <h2>Halo, {{ $namaLengkap }}</h2>
                        <p>Pilih dashboard sesuai peran yang ingin Anda gunakan.</p>
                    </header>

                    <div class="role-list">
                        @forelse (auth()->user()->roles as $role)
                            <a href="{{ route($role->slug . '.dashboard') }}" class="role-card">
                                <span class="role-icon" aria-hidden="true">
                                    <i class="bi {{ $roleIcons[$role->slug] ?? 'bi-grid' }}"></i>
                                </span>

                                <span class="role-info">
                                    <strong>Dashboard {{ $role->name }}</strong>
                                    <small>{{ $role->description ?: 'Masuk sebagai ' . $role->name }}</small>
                                </span>

                                <i class="bi bi-arrow-right role-arrow" aria-hidden="true"></i>
                            </a>
                        @empty
                            <div class="role-empty">
                                <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                                Akun Anda belum memiliki peran. Hubungi administrator.
                            </div>
                        @endforelse
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="logout-form">
                        @csrf
                        <button type="submit" class="btn-logout">
                            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                            <span>Keluar</span>
                        </button>
                    </form>

                    <footer class="form-footer">
                        &copy; {{ date('Y') }} PRSB &middot; SIMPLE-PRSB
                    </footer>

                </div>
            </section>

        </div>

    </main>

</body>
</html>