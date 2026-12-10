<?php

/**
 * Pimcore
 *
 * This source file is available under two different licenses:
 * - GNU General Public License version 3 (GPLv3)
 * - Pimcore Commercial License (PCL)
 * Full copyright and license information is available in
 * LICENSE.md which is distributed with this source code.
 *
 *  @copyright  Copyright (c) Pimcore GmbH (http://www.pimcore.org)
 *  @license    http://www.pimcore.org/license     GPLv3 and PCL
 */

use Catlyn\Tests\Support\Util\Autoloader;

$catlynTestsSupportDir = '';

if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    include __DIR__ . '/../vendor/autoload.php';
    $catlynTestDir = __DIR__ . '/../vendor/catlyn/catlyn/tests';
} elseif (file_exists(__DIR__ . '/../../../../vendor/autoload.php')) {
    include __DIR__ . '/../../../../vendor/autoload.php';
    $catlynTestDir = __DIR__ . '/../../../../vendor/catlyn/catlyn/tests';
} elseif (getenv('CATLYN_PROJECT_ROOT') != '' && file_exists(getenv('CATLYN_PROJECT_ROOT') . '/vendor/autoload.php')) {
    include getenv('CATLYN_PROJECT_ROOT') . '/vendor/autoload.php';
    $catlynTestDir = getenv('CATLYN_PROJECT_ROOT') . '/vendor/catlyn/catlyn/tests';
} elseif (getenv('CATLYN_PROJECT_ROOT') != '') {
    throw new \Exception('Invalid Catlyn project root "' . getenv('CATLYN_PROJECT_ROOT') . '"');
} else {
    throw new \Exception('Unknown configuration! Catlyn project root not found, please set env variable CATLYN_PROJECT_ROOT.');
}

$catlynTestsSupportDir = $catlynTestDir . '/Support';

include $catlynTestsSupportDir . '/Util/Autoloader.php';

\Catlyn\Bootstrap::setProjectRoot();
\Catlyn\Bootstrap::bootstrap();

//error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT & ~E_WARNING);
Autoloader::addNamespace('Catlyn\Tests\Support', $catlynTestsSupportDir);

Autoloader::addNamespace('Catlyn\Model\DataObject', CATLYN_CLASS_DIRECTORY . '/DataObject');
Autoloader::addNamespace('Catlyn\EcommerceBundle\Tests', __DIR__);
Autoloader::addNamespace('Catlyn\EcommerceBundle\Tests', __DIR__ . '/_support');

if (!defined('TESTS_PATH')) {
    define('TESTS_PATH', __DIR__);
}

if (!defined('CATLYN_TEST')) {
    define('CATLYN_TEST', true);
}
