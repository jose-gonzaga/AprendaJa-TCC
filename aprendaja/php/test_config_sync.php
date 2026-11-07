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

global $containerBuilder, $errorHandler, $config;

$containerBuilder = \PhpMyAdmin\Core::getContainerBuilder();
$errorHandler = $containerBuilder->get('error_handler');
$config = $containerBuilder->get('config');

echo "1. Config loaded\n"; ob_flush(); flush();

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

// Check if global cfg is synced
echo "GLOBALS['cfg']['Servers'] count: " . count($GLOBALS['cfg']['Servers'] ?? []) . "\n";
echo "GLOBALS['cfg']['Server']: "; var_dump($GLOBALS['cfg']['Server'] ?? 'NOT SET');
echo "config->settings['Server']: "; var_dump($config->settings['Server'] ?? 'NOT SET');
echo "config->settings['Servers'] count: " . count($config->settings['Servers'] ?? []) . "\n";
echo "GLOBALS['cfg']['Servers'] count: " . count($GLOBALS['cfg']['Servers'] ?? []) . "\n";
ob_end_flush();