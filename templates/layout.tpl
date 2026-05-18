<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{block name="title"}{$siteName}{/block}</title>
    <link rel="stylesheet" href="/css/main.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a href="/" class="site-logo">{$siteName}</a>
            <nav class="site-nav">
                <a href="/" class="nav-link">Главная</a>
                {foreach $allCategories as $cat}
                    <a href="/category/{$cat.slug}" class="nav-link">{$cat.name}</a>
                {/foreach}
            </nav>
        </div>
    </header>

    <main class="site-main">
        <div class="container">
            {block name="content"}{/block}
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>&copy; {$smarty.now|date_format:"%Y"} {$siteName}</p>
        </div>
    </footer>
</body>
</html>
