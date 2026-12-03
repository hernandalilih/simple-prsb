
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SIMPLE-PRSB</title>
</head>
<body>

    <h1>Selamat Datang di SIMPLE-PRSB</h1>

    <p>Login berhasil!</p>

    <p>Email: {{ auth()->user()->email }}</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>
