@props([
    'title' => 'My Portfolio',
])

<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                line-height: 1.6;
                background: #f4f4f4;

                display: flex;
                flex-direction: column;
                min-height: 100vh;
            }

            nav {
                background: #333;
                color: white;
                padding: 1rem 2rem;
            }

            nav ul {
                list-style: none;
                display: flex;
                gap: 2rem;
            }

            nav a {
                color: white;
                text-decoration: none;
                font-weight: bold;
            }

            nav a:hover {
                color: #3498db;
            }

            .container {
                min-width: 900px;
                max-width: 1200px;
                margin: 2rem auto;
                padding: 2rem;
                background: white;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);

                flex: 1;
            }

            h1 {
                color: #333;
                margin-bottom: 1rem;
            }

            footer {
                text-align: center;
                padding: 2rem;
                background: #333;
                color: white;
                margin-top: auto;
            }
        </style>
    </head>
<body>
    <nav>
        <ul>
            <li><a href="/">Home</a></li>
            <li><a href="/about">About</a></li>
            <li><a href="/projects">Projects</a></li>
            <li><a href="/contact">Contact</a></li>
        </ul>
    </nav>

    <div class="container">
        {{ $slot }}
    </div>

    <footer>
        <p>&copy; {{ date('Y') }} My Portfolio. All rights reserved.</p>
    </footer>
</body>

</html>