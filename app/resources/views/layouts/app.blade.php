<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'WebOps Joseph')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: sans-serif;
            background-color: #0f172a;
            color: #f1f5f9;
            margin: 0;
            padding: 2rem;
        }
        header, nav, main {
            margin-bottom: 2rem;
        }
        nav a {
            margin-right: 1rem;
            color: #38bdf8;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <header>
        <h1>WebOps Joseph</h1>
    </header>
    <nav>
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/blog">Blog</a>
    </nav>
    <main>
        @yield('content')
    </main>
</body>
</html>

