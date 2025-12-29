<?php

require_once __DIR__ . '/includes/Database.php';
require_once __DIR__ . '/includes/Category.php';
require_once __DIR__ . '/includes/Post.php';
require_once __DIR__ . '/includes/SmartyInit.php';

$smarty = initSmarty();

$categoryId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$orderBy = isset($_GET['order']) && in_array($_GET['order'], ['created_at', 'views']) 
    ? $_GET['order'] 
    : 'created_at';
$orderDir = isset($_GET['dir']) && strtoupper($_GET['dir']) === 'ASC' 
    ? 'ASC' 
    : 'DESC';

$perPage = 10;
$offset = ($page - 1) * $perPage;

$categoryModel = new Category();
$postModel = new Post();

$category = $categoryModel->getById($categoryId);

if (!$category) {
    header("HTTP/1.0 404 Not Found");
    $smarty->assign('pageTitle', 'Категория не найдена');
    $smarty->display('404.tpl');
    exit;
}

$posts = $postModel->getByCategory($categoryId, $orderBy, $orderDir, $perPage, $offset);
$totalPosts = $postModel->getCountByCategory($categoryId);
$totalPages = ceil($totalPosts / $perPage);

$smarty->assign('category', $category);
$smarty->assign('posts', $posts);
$smarty->assign('currentPage', $page);
$smarty->assign('totalPages', $totalPages);
$smarty->assign('orderBy', $orderBy);
$smarty->assign('orderDir', $orderDir);
$smarty->assign('pageTitle', $category['name']);

$smarty->display('category.tpl');

