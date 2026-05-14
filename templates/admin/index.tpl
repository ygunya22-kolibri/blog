<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f0f0f0; }
        .container { max-width: 1200px; margin: auto; background: white; padding: 20px; border-radius: 10px; }
        input, textarea, select { width: 100%; padding: 8px; margin: 5px 0 15px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
        .delete { color: red; text-decoration: none; }
        .logout { float: right; background: red; color: white; padding: 10px; text-decoration: none; border-radius: 5px; }
        .section { margin-bottom: 40px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>👑 Админ-панель</h1>
        
        {if !$is_admin}
            <h2>Вход в админ-панель</h2>
            {if $error}<p style="color:red">{$error}</p>{/if}
            <form method="POST">
                <input type="text" name="username" placeholder="Логин" required>
                <input type="password" name="password" placeholder="Пароль" required>
                <button type="submit" name="login">Войти</button>
            </form>
        {else}
            <a href="?logout=1" class="logout">🚪 Выйти</a>
            
            <div class="section">
                <h2>📁 Добавить категорию</h2>
                <form method="POST">
                    <input type="text" name="name" placeholder="Название категории" required>
                    <textarea name="description" placeholder="Описание"></textarea>
                    <button type="submit" name="add_category">➕ Добавить</button>
                </form>
            </div>
            
            <div class="section">
                <h2>📝 Добавить статью</h2>
                <form method="POST" enctype="multipart/form-data">
                    <input type="text" name="title" placeholder="Название статьи" required>
                    <textarea name="description" placeholder="Краткое описание (анонс)" rows="3"></textarea>
                    <textarea name="content" placeholder="Полный текст статьи" rows="10"></textarea>
                    <input type="file" name="image" accept="image/*">
                    <select name="categories[]" multiple required>
                        {foreach $categories as $cat}
                            <option value="{$cat.id}">{$cat.name}</option>
                        {/foreach}
                    </select>
                    <small>Удерживайте Ctrl для выбора нескольких категорий</small><br><br>
                    <button type="submit" name="add_post">➕ Добавить статью</button>
                </form>
            </div>
            
            <div class="section">
                <h2>📋 Категории</h2>
                <table>
                    <tr><th>ID</th><th>Название</th><th>Действия</th></tr>
                    {foreach $categories as $cat}
                        <tr>
                            <td>{$cat.id}</td>
                            <td>{$cat.name}</td>
                            <td><a href="?delete_category={$cat.id}" class="delete" onclick="return confirm('Удалить?')">🗑️ Удалить</a></td>
                        </tr>
                    {/foreach}
                </table>
            </div>
            
            <div class="section">
                <h2>📰 Статьи</h2>
                <table>
                    <tr><th>ID</th><th>Название</th><th>Категории</th><th>Просмотры</th><th>Действия</th></tr>
                    {foreach $posts as $post}
                        <tr>
                            <td>{$post.id}</td>
                            <td>{$post.title}</td>
                            <td>{$post.categories}</td>
                            <td>{$post.views}</td>
                            <td><a href="?delete_post={$post.id}" class="delete" onclick="return confirm('Удалить?')">🗑️ Удалить</a></td>
                        </tr>
                    {/foreach}
                </table>
            </div>
        {/if}
    </div>
</body>
</html>