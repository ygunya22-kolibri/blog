<?php
/* Smarty version 4.3.4, created on 2026-05-14 05:26:16
  from 'C:\xampp\htdocs\blog\templates\index.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_6a0540d8daac73_81010614',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '1eac83e03beb7a56b1926c55d86520da625750d0' => 
    array (
      0 => 'C:\\xampp\\htdocs\\blog\\templates\\index.tpl',
      1 => 1778729117,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a0540d8daac73_81010614 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_3228464386a0540d8d9c466_79056268', "content");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "main.tpl");
}
/* {block "content"} */
class Block_3228464386a0540d8d9c466_79056268 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_3228464386a0540d8d9c466_79056268',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\xampp\\htdocs\\blog\\vendor\\plugins\\modifier.truncate.php','function'=>'smarty_modifier_truncate',),1=>array('file'=>'C:\\xampp\\htdocs\\blog\\vendor\\plugins\\modifier.date_format.php','function'=>'smarty_modifier_date_format',),));
?>

    <h2>📂 Все категории</h2>
    
    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['categories']->value, 'category');
$_smarty_tpl->tpl_vars['category']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['category']->value) {
$_smarty_tpl->tpl_vars['category']->do_else = false;
?>
        <div class="category">
            <h3><?php echo $_smarty_tpl->tpl_vars['category']->value['name'];?>
</h3>
            <p><?php echo $_smarty_tpl->tpl_vars['category']->value['description'];?>
</p>
            
            <div class="recent-posts">
                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['category']->value['recent_posts'], 'post');
$_smarty_tpl->tpl_vars['post']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['post']->value) {
$_smarty_tpl->tpl_vars['post']->do_else = false;
?>
                    <div class="post-preview">
                        <h4><a href="/blog/post.php?id=<?php echo $_smarty_tpl->tpl_vars['post']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['post']->value['title'];?>
</a></h4>
                        <p><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['post']->value['description'],100);?>
</p>
                        <small>👁️ <?php echo $_smarty_tpl->tpl_vars['post']->value['views'];?>
 просмотров | 📅 <?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['post']->value['created_at'],"%d.%m.%Y");?>
</small>
                    </div>
                <?php
}
if ($_smarty_tpl->tpl_vars['post']->do_else) {
?>
                    <p>😕 В этой категории пока нет статей</p>
                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
            </div>
            
            <a href="/blog/category.php?id=<?php echo $_smarty_tpl->tpl_vars['category']->value['id'];?>
" class="btn">📖 Все статьи →</a>
        </div>
    <?php
}
if ($_smarty_tpl->tpl_vars['category']->do_else) {
?>
        <p>😕 Категории не найдены</p>
    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);
}
}
/* {/block "content"} */
}
