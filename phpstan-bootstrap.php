<?php

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    define('CATLYN_PROJECT_ROOT', __DIR__);
} elseif (file_exists(__DIR__ . '/../../../vendor/autoload.php')) {
    define('CATLYN_PROJECT_ROOT', __DIR__ . '/../../..');
} elseif (getenv('CATLYN_PROJECT_ROOT')) {
    define('CATLYN_PROJECT_ROOT', getenv('CATLYN_PROJECT_ROOT'));
} else {
    throw new \Exception('Unknown configuration! Catlyn project root not found, please set env variable CATLYN_PROJECT_ROOT.');
}

include CATLYN_PROJECT_ROOT . '/vendor/autoload.php';
\Catlyn\Bootstrap::setProjectRoot();
\Catlyn\Bootstrap::bootstrap();

if (!defined('CATLYN_TEST')) {
    define('CATLYN_TEST', true);
}
