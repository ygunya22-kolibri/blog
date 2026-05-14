<?php
session_start();
require_once __DIR__ . '/../includes/Blog.php';

$blog = new Blog();
$smarty = $blog->getSmarty();
$db = $blog->getDB();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $user = $db->login($username, $password);
    
    if ($user) {
        $_SESSION['admin'] = true;
        header('Location: index.php');
        exit;
    } else {
        $error = "Неверный логин или пароль!";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

if (isset($_SESSION['admin'])) {
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
        $db->addCategory($_POST['name'], $_POST['description']);
        header('Location: index.php');
        exit;
    }
   
    if (isset($_GET['delete_category'])) {
        $db->deleteCategory($_GET['delete_category']);
        header('Location: index.php');
        exit;
    }
   
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_post'])) {
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $image = time() . '_' . $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../assets/uploads/' . $image);
        }
        $db->addPost($_POST['title'], $_POST['description'], $_POST['content'], $image, $_POST['categories']);
        header('Location: index.php');
        exit;
    }
   
    if (isset($_GET['delete_post'])) {
        $db->deletePost($_GET['delete_post']);
        header('Location: index.php');
        exit;
    }
}

$categories = $db->getAllCategories();
$posts = $db->getAllPosts();

$smarty->assign('is_admin', isset($_SESSION['admin']));
$smarty->assign('error', $error ?? '');
$smarty->assign('categories', $categories);
$smarty->assign('posts', $posts);
$smarty->display('admin/index.tpl');
?>