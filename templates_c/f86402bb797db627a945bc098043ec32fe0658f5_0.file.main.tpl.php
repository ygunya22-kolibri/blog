<?php
/* Smarty version 4.3.4, created on 2026-05-14 05:26:16
  from 'C:\xampp\htdocs\blog\templates\main.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_6a0540d8db7985_84013301',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f86402bb797db627a945bc098043ec32fe0658f5' => 
    array (
      0 => 'C:\\xampp\\htdocs\\blog\\templates\\main.tpl',
      1 => 1778729088,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a0540d8db7985_84013301 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?php echo (($tmp = $_smarty_tpl->tpl_vars['page_title']->value ?? null)===null||$tmp==='' ? "Мой блог" ?? null : $tmp);?>
</title>
    <link rel="stylesheet" href="/blog/assets/css/style.css">
</head>
<body>
    <header>
        <h1><a href="/blog/">📝 Мой блог</a></h1>
    </header>
    
    <main>
        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_20300384166a0540d8db7445_34307599', "content");
?>

    </main>
    
    <footer>
        <p>&copy; 2024 Мой блог. Все права защищены.</p>
    </footer>
    
    <a href="/blog/admin/" class="admin-link">👑 Админ-панель</a>
</body>
</html><?php }
/* {block "content"} */
class Block_20300384166a0540d8db7445_34307599 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_20300384166a0540d8db7445_34307599',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
Содержимое страницы<?php
}
}
/* {/block "content"} */
}
