<?php
require_once 'includes/Blog.php';

$blog = new Blog();
$smarty = $blog->getSmarty();
$db = $blog->getDB();

$category_id = $_GET['id'] ?? 0;
$sort = $_GET['sort'] ?? 'date';
$page = $_GET['page'] ?? 1;
$limit = 5;
$offset = ($page - 1) * $limit;

$category = $db->getCategory($category_id);
if (!$category) {
    die('Категория не найдена');
}

$posts = $db->getPostsByCategory($category_id, $sort, $offset, $limit);
$total_posts = $db->countPostsByCategory($category_id);
$total_pages = ceil($total_posts / $limit);

$smarty->assign('page_title', $category['name']);
$smarty->assign('category', $category);
$smarty->assign('posts', $posts);
$smarty->assign('sort', $sort);
$smarty->assign('current_page', $page);
$smarty->assign('total_pages', $total_pages);
$smarty->display('category.tpl');
?>