<?php

require_once __DIR__ . '/includes/Database.php';
require_once __DIR__ . '/includes/Category.php';
require_once __DIR__ . '/includes/SmartyInit.php';

$smarty = initSmarty();

$categoryModel = new Category();
$categories = $categoryModel->getWithPosts(3);

$smarty->assign('categories', $categories);
$smarty->assign('pageTitle', 'Главная страница блога');

$smarty->display('index.tpl');

