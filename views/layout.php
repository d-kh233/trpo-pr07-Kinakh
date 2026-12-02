<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars((string)($title ?? 'Учебный магазин'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="/" class="logo">
                <img src="/assets/shop-logo.svg" alt="Логотип магазина" width="32" height="32">
                <span><?= htmlspecialchars((string)($storeName ?? 'Учебный магазин'), ENT_QUOTES, 'UTF-8') ?></span>
            </a>
            <nav class="main-nav">
                <a href="/">Главная</a>
                <a href="/catalog">Каталог</a>
                <a href="/about">О магазине</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <?= $content ?? '' ?>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>© <?= date('Y') ?> Учебный магазин - PHP MVC</p>
        </div>
    </footer>
</body>
</html>