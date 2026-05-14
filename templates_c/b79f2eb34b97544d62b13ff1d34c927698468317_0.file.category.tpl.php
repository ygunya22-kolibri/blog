<?php
/* Smarty version 4.3.4, created on 2026-05-14 05:30:19
  from 'C:\xampp\htdocs\blog\templates\category.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_6a0541cbd6ccf2_95927130',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b79f2eb34b97544d62b13ff1d34c927698468317' => 
    array (
      0 => 'C:\\xampp\\htdocs\\blog\\templates\\category.tpl',
      1 => 1778729141,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a0541cbd6ccf2_95927130 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_9713812186a0541cbd56705_01355111', "content");
$_smarty_tpl->inheritance->endChild($_smarty_tpl, "main.tpl");
}
/* {block "content"} */
class Block_9713812186a0541cbd56705_01355111 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_9713812186a0541cbd56705_01355111',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\xampp\\htdocs\\blog\\vendor\\plugins\\modifier.date_format.php','function'=>'smarty_modifier_date_format',),));
?>

    <a href="/blog/" class="back-link">← На главную</a>
    
    <h2><?php echo $_smarty_tpl->tpl_vars['category']->value['name'];?>
</h2>
    <p><?php echo $_smarty_tpl->tpl_vars['category']->value['description'];?>
</p>
    
    <div class="sort-bar">
        <strong>Сортировать:</strong>
        <a href="?id=<?php echo $_smarty_tpl->tpl_vars['category']->value['id'];?>
&sort=date&page=1">📅 По дате</a> |
        <a href="?id=<?php echo $_smarty_tpl->tpl_vars['category']->value['id'];?>
&sort=views&page=1">👁️ По просмотрам</a>
    </div>
    
    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['posts']->value, 'post');
$_smarty_tpl->tpl_vars['post']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['post']->value) {
$_smarty_tpl->tpl_vars['post']->do_else = false;
?>
        <div class="post-item">
            <h3><a href="/blog/post.php?id=<?php echo $_smarty_tpl->tpl_vars['post']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['post']->value['title'];?>
</a></h3>
            <p><?php echo $_smarty_tpl->tpl_vars['post']->value['description'];?>
</p>
            <small>👁️ <?php echo $_smarty_tpl->tpl_vars['post']->value['views'];?>
 просмотров | 📅 <?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['post']->value['created_at'],"%d.%m.%Y");?>
</small>
        </div>
    <?php
}
if ($_smarty_tpl->tpl_vars['post']->do_else) {
?>
        <p>😕 Нет статей в этой категории</p>
    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
    
    <?php if ($_smarty_tpl->tpl_vars['total_pages']->value > 1) {?>
        <div class="pagination">
            <?php
$_smarty_tpl->tpl_vars['i'] = new Smarty_Variable(null, $_smarty_tpl->isRenderingCache);$_smarty_tpl->tpl_vars['i']->step = 1;$_smarty_tpl->tpl_vars['i']->total = (int) ceil(($_smarty_tpl->tpl_vars['i']->step > 0 ? $_smarty_tpl->tpl_vars['total_pages']->value+1 - (1) : 1-($_smarty_tpl->tpl_vars['total_pages']->value)+1)/abs($_smarty_tpl->tpl_vars['i']->step));
if ($_smarty_tpl->tpl_vars['i']->total > 0) {
for ($_smarty_tpl->tpl_vars['i']->value = 1, $_smarty_tpl->tpl_vars['i']->iteration = 1;$_smarty_tpl->tpl_vars['i']->iteration <= $_smarty_tpl->tpl_vars['i']->total;$_smarty_tpl->tpl_vars['i']->value += $_smarty_tpl->tpl_vars['i']->step, $_smarty_tpl->tpl_vars['i']->iteration++) {
$_smarty_tpl->tpl_vars['i']->first = $_smarty_tpl->tpl_vars['i']->iteration === 1;$_smarty_tpl->tpl_vars['i']->last = $_smarty_tpl->tpl_vars['i']->iteration === $_smarty_tpl->tpl_vars['i']->total;?>
                <a href="?id=<?php echo $_smarty_tpl->tpl_vars['category']->value['id'];?>
&sort=<?php echo $_smarty_tpl->tpl_vars['sort']->value;?>
&page=<?php echo $_smarty_tpl->tpl_vars['i']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['i']->value;?>
</a>
            <?php }
}
?>
        </div>
    <?php }
}
}
/* {/block "content"} */
}
