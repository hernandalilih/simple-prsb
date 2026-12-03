<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f1f3d">

    <title>Masuk | SIMPLE-PRSB</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
</head>

<body>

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

            {{-- ===== PANEL KANAN: FORM LOGIN ===== --}}
            <section class="login-form-section">
                <div class="login-form-container">

                    <header class="form-heading">
                        <h2>Selamat Datang Kembali</h2>
                        <p>Silakan masuk menggunakan akun organisasi Anda.</p>
                    </header>

                    <form action="{{ route('login.process') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="email">Email</label>

                            <div class="input-wrapper">
                                <i class="bi bi-envelope" aria-hidden="true"></i>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    placeholder="nama@gmail.com"
                                    autocomplete="username"
                                    value="{{ old('email') }}"
                                    required
                                >
                            </div>

                            @error('email')
                                <small class="error-message">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password">Kata Sandi</label>

                            <div class="input-wrapper password-wrapper">
                                <i class="bi bi-lock" aria-hidden="true"></i>

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    placeholder="Masukkan kata sandi"
                                    autocomplete="current-password"
                                    required
                                >

                                <button
                                    type="button"
                                    class="toggle-password"
                                    id="togglePassword"
                                    aria-label="Tampilkan kata sandi"
                                >
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-options">
                            <label class="remember">
                                <input type="checkbox" name="remember">
                                <span class="checkmark" aria-hidden="true"></span>
                                Ingat saya
                            </label>

                            <a href="#" class="forgot-link">Lupa kata sandi?</a>
                        </div>

                        <button type="submit" class="btn-login">
                            <span>Masuk</span>
                        </button>

                    </form>

                    <footer class="form-footer">
                        &copy; {{ date('Y') }} PRSB &middot; SIMPLE-PRSB
                    </footer>

                </div>
            </section>

        </div>

    </main>

    <script src="{{ asset('assets/js/auth.js') }}" defer></script>

</body>
</html>