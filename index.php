<?php 
require_once __DIR__  . '/../core/App.php';
$basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
if ($basePath === '/' || $basePath === '.') {
    $basePath = '';
}
define('BASE_URL', rtrim($basePath, '/'));

if (is_dir(__DIR__ . '/css')) {
    $assetBasePath = BASE_URL;
} elseif (is_dir(__DIR__ . '/public/css')) {
    $assetBasePath = BASE_URL . '/public';
} else {
    $assetBasePath = BASE_URL;
}
define('ASSET_BASE_URL', rtrim($assetBasePath, '/'));

App::run();

