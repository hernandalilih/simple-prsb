
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Dashboard - SIMPLE-PRSB</title>
</head>
<body>

    <h1>Selamat Datang di SIMPLE-PRSB</h1>
    <p>Silakan pilih dashboard sesuai peran Anda.</p>

    @foreach (auth()->user()->roles as $role)
        <div>
            <a href="{{ route($role->slug . '.dashboard') }}">
                Dashboard {{ $role->name }}
            </a>
        </div>
    @endforeach

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>
