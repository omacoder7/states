<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Smarty\Smarty;

function initSmarty() {
    $smartyConfig = require __DIR__ . '/../config/smarty.php';
    $smarty = new Smarty();
    $smarty->setTemplateDir($smartyConfig['template_dir']);
    $smarty->setCompileDir($smartyConfig['compile_dir']);
    $smarty->setCacheDir($smartyConfig['cache_dir']);
    $smarty->setConfigDir($smartyConfig['config_dir']);
    
    if (!is_dir($smartyConfig['compile_dir'])) {
        mkdir($smartyConfig['compile_dir'], 0777, true);
    }
    if (!is_dir($smartyConfig['cache_dir'])) {
        mkdir($smartyConfig['cache_dir'], 0777, true);
    }
    
    return $smarty;
}

