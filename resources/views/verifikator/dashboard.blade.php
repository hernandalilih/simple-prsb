<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Verifikator | SIMPLE-PRSB</title>
</head>
<body>

    <h1>Dashboard Verifikator</h1>

    <p>
        Selamat datang,
        {{ auth()->user()->sdm->nama_pegawai ?? auth()->user()->email }}
    </p>

    <p>Anda berhasil masuk sebagai Verifikator.</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>