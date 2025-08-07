<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WebOps Joseph - Home</title>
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
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: calc(100vh - 80px);
        }
        h1 { font-size: 2rem; }
        p { max-width: 500px; text-align: center; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ url('/about') }}">About</a>
        <a href="{{ url('/projects') }}">Projects</a>
    </nav>
    <main>
        <h1>WebOps Joseph</h1>
        <p>Laravel + Docker | XAUUSD/BTCUSD Scalping Enthusiast | AI Integration Learner</p>
        <p>This is a working live project for my technical portfolio.</p>
    </main>
</body>
</html>

