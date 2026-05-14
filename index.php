<?php
require_once 'includes/Blog.php';

$blog = new Blog();
$smarty = $blog->getSmarty();
$db = $blog->getDB();

$categories = $db->getCategoriesWithRecentPosts();

$smarty->assign('page_title', 'Главная');
$smarty->assign('categories', $categories);
$smarty->display('index.tpl');
?>