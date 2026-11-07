<?php
declare(strict_types=1);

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

echo "Config loaded\n"; ob_flush(); flush();

$config->checkPermissions();
echo "checkPermissions done\n"; ob_flush(); flush();

$config->checkErrors();
echo "checkErrors done\n"; ob_flush(); flush();

$config->checkServers();
echo "checkServers done\n"; ob_flush(); flush();

$server = $config->selectServer();
echo "selectServer: $server\n"; ob_flush(); flush();

$cfg = $config->settings;
echo "cfg loaded\n"; ob_flush(); flush();

echo "Before Session::setUp\n"; ob_flush(); flush();

$start = microtime(true);
\PhpMyAdmin\Session::setUp($config, $errorHandler);
$duration = microtime(true) - $start;
echo "Session::setUp completed in {$duration}s\n"; ob_flush(); flush();

echo "Session ID: " . session_id() . PHP_EOL;
echo "Session status: " . session_status() . PHP_EOL;
echo "Session data: "; var_dump($_SESSION);
session_write_close();
echo "session_write_close done\n";