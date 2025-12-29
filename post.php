<?php

require_once __DIR__ . '/includes/Database.php';
require_once __DIR__ . '/includes/Post.php';
require_once __DIR__ . '/includes/SmartyInit.php';

$smarty = initSmarty();

$postId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$postModel = new Post();
$post = $postModel->getById($postId);

if (!$post) {
    header("HTTP/1.0 404 Not Found");
    $smarty->assign('pageTitle', 'Статья не найдена');
    $smarty->display('404.tpl');
    exit;
}

$postModel->incrementViews($postId);
$post['views']++;

$categories = $postModel->getCategories($postId);

$categoryIds = array_column($categories, 'id');
$similarPosts = $postModel->getSimilar($postId, $categoryIds, 3);

$smarty->assign('post', $post);
$smarty->assign('categories', $categories);
$smarty->assign('similarPosts', $similarPosts);
$smarty->assign('pageTitle', $post['title']);

$smarty->display('post.tpl');

