<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Mitt Webbprojekt') ?></title>
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
            line-height: 1.6;
            color: #333;
        }
        header {
            border-bottom: 2px solid #eee;
            padding-bottom: 1rem;
        }
        nav a {
            margin-right: 1rem;
            text-decoration: none;
            color: #0066cc;
            font-weight: 500;
        }
        nav a:hover {
            text-decoration: underline;
        }
        main {
            margin-top: 2rem;
            min-height: 50vh;
        }
        footer {
            margin-top: 3rem;
            border-top: 1px solid #eee;
            padding-top: 1rem;
            color: #777;
            font-size: 0.9rem;
        }
        code {
            background: #f4f4f4;
            padding: 0.2rem 0.4rem;
            border-radius: 4px;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="./">Hem</a>
            <!-- Eleverna lägger till fler länkar här -->
        </nav>
    </header>

    <main>
        <!-- Här injiceras innehållet från vald vy -->
        <?= $content ?>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> Skolprojekt i Webbserverprogrammering</p>
    </footer>
</body>
</html>