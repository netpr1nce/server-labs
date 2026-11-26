<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Мой сайт')</title>
    <style>
        body { font-family: sans-serif; margin: 0; }
        header, footer { background: #333; color: #fff; padding: 15px 30px; }
        nav a { color: #fff; margin-right: 20px; text-decoration: none; }
        nav a:hover { text-decoration: underline; }
        main { padding: 30px; min-height: 70vh; }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="/">Главная</a>
            <a href="/about">О нас</a>
            <a href="/contacts">Контакты</a>
            <a href="/articles">Новости</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        Кузьмин Артем Кириллович, группа 251-321
    </footer>
</body>
</html>