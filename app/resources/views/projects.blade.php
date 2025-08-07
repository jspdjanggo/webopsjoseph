<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WebOps Joseph - Projects</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: sans-serif;
            background-color: #0f172a;
            color: #f1f5f9;
            margin: 0;
        }
        nav {
            background-color: #1e293b;
            padding: 1rem;
            display: flex;
            gap: 1rem;
        }
        nav a {
            color: #f1f5f9;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        main {
            padding: 2rem;
        }
    </style>
</head>
<body>
    <nav>
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ url('/about') }}">About</a>
        <a href="{{ url('/projects') }}">Projects</a>
    </nav>
    <main>
        <h1>Projects</h1>
        <ul>
            <li>Laravel + Docker Dev Portfolio</li>
            <li>WordPress Integration via Docker</li>
            <li>Live Signal / AI Bot Integration (upcoming)</li>
        </ul>
    </main>
</body>
</html>

