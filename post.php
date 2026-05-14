<?php
require_once 'includes/Blog.php';

$blog = new Blog();
$smarty = $blog->getSmarty();
$db = $blog->getDB();

$post_id = $_GET['id'] ?? 0;
$post = $db->getPost($post_id);

if (!$post) {
    die('Статья не найдена');
}

$db->incrementViews($post_id);
$post['views']++;

$category_ids = explode(',', $post['category_ids']);
$similar_posts = $db->getSimilarPosts($post_id, $category_ids[0] ?? 0);

$smarty->assign('page_title', $post['title']);
$smarty->assign('post', $post);
$smarty->assign('similar_posts', $similar_posts);
$smarty->display('post.tpl');
?>