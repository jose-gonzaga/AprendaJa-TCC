<?php
declare(strict_types=1);

define('ROOT_PATH', 'C:\xampp\phpMyAdmin\\');
define('PHPMYADMIN', true);
define('PMA_NO_SESSION', false);

require_once ROOT_PATH . 'libraries\constants.php';
require_once ROOT_PATH . 'vendor\autoload.php';

use PhpMyAdmin\Config;
use PhpMyAdmin\Core;
use PhpMyAdmin\ErrorHandler;
use PhpMyAdmin\Session;

global $containerBuilder, $errorHandler, $config;

$containerBuilder = \PhpMyAdmin\Core::getContainerBuilder();
$errorHandler = $containerBuilder->get('error_handler');
$config = $containerBuilder->get('config');

echo "Before Session::setUp\n";
\PhpMyAdmin\Session::setUp($config, $errorHandler);
echo "Session::setUp completed\n";