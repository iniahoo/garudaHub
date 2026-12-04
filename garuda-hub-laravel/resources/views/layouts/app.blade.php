\<!DOCTYPE html>

\<html lang="id"> \<head>     \<meta charset="UTF-8">     \<meta name="viewport" content="width=device-width, initial-scale=1.0">     \<title>@yield('title', 'Garuda-Hub')\</title>

```
<style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #f4f6f9;
        color: #333;
    }

    header {
        background-color: #173b67;
        color: white;
        padding: 18px 40px;
    }

    header h2 {
        margin: 0;
    }

    nav {
        margin-top: 12px;
    }

    nav a {
        color: white;
        text-decoration: none;
        margin-right: 20px;
    }

    nav a:hover {
        text-decoration: underline;
    }

    main {
        max-width: 1100px;
        margin: 30px auto;
        padding: 0 20px;
    }

    .container {
        background: white;
        padding: 25px;
        border-radius: 8px;
    }

    .btn {
        display: inline-block;
        padding: 9px 14px;
        background: #173b67;
        color: white;
        text-decoration: none;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .btn-danger {
        background: #dc3545;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: left;
    }

    th {
        background-color: #e9eef5;
    }

    input, textarea, select {
        width: 100%;
        padding: 10px;
        margin: 7px 0 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    .success {
        padding: 12px;
        margin-bottom: 15px;
        background: #d4edda;
        color: #155724;
        border-radius: 5px;
    }

    .error {
        color: #dc3545;
        margin-bottom: 10px;
    }

    footer {
        text-align: center;
        padding: 20px;
        color: #777;
    }
</style>
```

\</head> \<body>

```
<header>
    <h2>Garuda-Hub</h2>

    <nav>
        <a href="{{ route('projects.index') }}">Daftar Proyek</a>
        <a href="{{ route('bids.index') }}">Daftar Penawaran</a>

        @auth
            <span>Login sebagai: {{ Auth::user()->nama }}</span>

            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth
    </nav>
</header>

@auth
    <span>Login sebagai: {{ Auth::user()->nama }}</span>

    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit">Logout</button>
    </form>
@endauth
```

\</nav>
</header>

<main>
    <div class="container">

        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </div>
</main>

<footer>
    &copy; {{ date('Y') }} Garuda-Hub
</footer>
```

\</body> \</html>
