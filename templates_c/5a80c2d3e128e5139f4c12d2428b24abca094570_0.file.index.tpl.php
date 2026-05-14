<?php
/* Smarty version 4.3.4, created on 2026-05-14 05:30:50
  from 'C:\xampp\htdocs\blog\templates\admin\index.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_6a0541ea31d092_89465946',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '5a80c2d3e128e5139f4c12d2428b24abca094570' => 
    array (
      0 => 'C:\\xampp\\htdocs\\blog\\templates\\admin\\index.tpl',
      1 => 1778726259,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a0541ea31d092_89465946 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>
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
        
        <?php if (!$_smarty_tpl->tpl_vars['is_admin']->value) {?>
            <h2>Вход в админ-панель</h2>
            <?php if ($_smarty_tpl->tpl_vars['error']->value) {?><p style="color:red"><?php echo $_smarty_tpl->tpl_vars['error']->value;?>
</p><?php }?>
            <form method="POST">
                <input type="text" name="username" placeholder="Логин" required>
                <input type="password" name="password" placeholder="Пароль" required>
                <button type="submit" name="login">Войти</button>
            </form>
        <?php } else { ?>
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
                        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['categories']->value, 'cat');
$_smarty_tpl->tpl_vars['cat']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['cat']->value) {
$_smarty_tpl->tpl_vars['cat']->do_else = false;
?>
                            <option value="<?php echo $_smarty_tpl->tpl_vars['cat']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['cat']->value['name'];?>
</option>
                        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                    </select>
                    <small>Удерживайте Ctrl для выбора нескольких категорий</small><br><br>
                    <button type="submit" name="add_post">➕ Добавить статью</button>
                </form>
            </div>
            
            <div class="section">
                <h2>📋 Категории</h2>
                <table>
                    <tr><th>ID</th><th>Название</th><th>Действия</th></tr>
                    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['categories']->value, 'cat');
$_smarty_tpl->tpl_vars['cat']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['cat']->value) {
$_smarty_tpl->tpl_vars['cat']->do_else = false;
?>
                        <tr>
                            <td><?php echo $_smarty_tpl->tpl_vars['cat']->value['id'];?>
</td>
                            <td><?php echo $_smarty_tpl->tpl_vars['cat']->value['name'];?>
</td>
                            <td><a href="?delete_category=<?php echo $_smarty_tpl->tpl_vars['cat']->value['id'];?>
" class="delete" onclick="return confirm('Удалить?')">🗑️ Удалить</a></td>
                        </tr>
                    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                </table>
            </div>
            
            <div class="section">
                <h2>📰 Статьи</h2>
                <table>
                    <tr><th>ID</th><th>Название</th><th>Категории</th><th>Просмотры</th><th>Действия</th></tr>
                    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['posts']->value, 'post');
$_smarty_tpl->tpl_vars['post']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['post']->value) {
$_smarty_tpl->tpl_vars['post']->do_else = false;
?>
                        <tr>
                            <td><?php echo $_smarty_tpl->tpl_vars['post']->value['id'];?>
</td>
                            <td><?php echo $_smarty_tpl->tpl_vars['post']->value['title'];?>
</td>
                            <td><?php echo $_smarty_tpl->tpl_vars['post']->value['categories'];?>
</td>
                            <td><?php echo $_smarty_tpl->tpl_vars['post']->value['views'];?>
</td>
                            <td><a href="?delete_post=<?php echo $_smarty_tpl->tpl_vars['post']->value['id'];?>
" class="delete" onclick="return confirm('Удалить?')">🗑️ Удалить</a></td>
                        </tr>
                    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                </table>
            </div>
        <?php }?>
    </div>
</body>
</html><?php }
}
