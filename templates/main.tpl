<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>{$page_title|default:"Мой блог"}</title>
    <link rel="stylesheet" href="/blog/assets/css/style.css">
</head>
<body>
    <header>
        <h1><a href="/blog/">📝 Мой блог</a></h1>
    </header>
    
    <main>
        {block name="content"}Содержимое страницы{/block}
    </main>
    
    <footer>
        <p>&copy; 2024 Мой блог. Все права защищены.</p>
    </footer>
    
    <a href="/blog/admin/" class="admin-link">👑 Админ-панель</a>
</body>
</html>