<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Login Sistem Inventaris Gudang</h1>

    <form class="form" action="{{ route('login') }}" method="POST">
        @csrf

        @if ($errors->any())
            <ul style="color:red;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@gudang.test">

        <label>Password</label>
        <input type="password" name="password">

        <button type="submit">Masuk</button>
    </form>
</body>
</html>