<?php
declare(strict_types=1);
ob_start();

$GLOBALS['PMA_PHP_SELF'] = '/phpmyadmin/index.php';

define('ROOT_PATH', 'C:\xampp\phpMyAdmin\\');
define('PHPMYADMIN', true);
define('PMA_PHP_SELF', '/phpmyadmin/index.php');

require_once 'C:\xampp\phpMyAdmin\libraries\constants.php';
require_once 'C:\xampp\phpMyAdmin\vendor\autoload.php';

use PhpMyAdmin\Common;
use PhpMyAdmin\Routing;

global $route, $containerBuilder, $request;

echo "Before Common::run()\n"; ob_flush(); flush();

Common::run();

echo "After Common::run()\n"; ob_flush(); flush();

$dispatcher = Routing::getDispatcher();
Routing::callControllerForRoute($request, $route, $dispatcher, $containerBuilder);

echo "After routing\n"; ob_flush(); flush();

ob_end_flush();