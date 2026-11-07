<?php
declare(strict_types=1);
ob_start();

$GLOBALS['PMA_PHP_SELF'] = '/phpmyadmin/index.php';

define('ROOT_PATH', 'C:\xampp\phpMyAdmin\\');
define('PHPMYADMIN', true);
define('PMA_PHP_SELF', '/phpmyadmin/index.php');

require_once 'C:\xampp\phpMyAdmin\libraries\constants.php';
require_once 'C:\xampp\phpMyAdmin\vendor\autoload.php';

use PhpMyAdmin\Config;
use PhpMyAdmin\Core;
use PhpMyAdmin\ErrorHandler;
use PhpMyAdmin\Session;

global $containerBuilder, $errorHandler, $config;

$containerBuilder = \PhpMyAdmin\Core::getContainerBuilder();
$errorHandler = $containerBuilder->get('error_handler');
$config = $containerBuilder->get('config');

$config->checkPermissions();
$config->checkErrors();
$config->checkServers();
$server = $config->selectServer();
$cfg = $config->settings;

$start = microtime(true);
\PhpMyAdmin\Session::setUp($config, $errorHandler);
$duration = microtime(true) - $start;

echo "Session::setUp completed in {$duration}s\n"; ob_flush(); flush();

echo "Session ID: " . session_id() . PHP_EOL;
echo "Session status: " . session_status() . PHP_EOL;
echo "Session data: "; var_dump($_SESSION);
session_write_close();
echo "session_write_close done\n";
ob_end_flush();