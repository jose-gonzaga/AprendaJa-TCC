<?php
declare(strict_types=1);
ob_start();

define('PMA_NO_SESSION', true);

$GLOBALS['PMA_PHP_SELF'] = '/phpmyadmin/index.php';

define('ROOT_PATH', 'C:\xampp\phpMyAdmin\\');
define('PHPMYADMIN', true);
define('PMA_PHP_SELF', '/phpmyadmin/index.php');

require_once 'C:\xampp\phpMyAdmin\libraries\constants.php';

if (! @is_readable(AUTOLOAD_FILE)) {
    die('<p>File <samp>' . AUTOLOAD_FILE . '</samp> missing or not readable.</p>');
}

require AUTOLOAD_FILE;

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

// Check global cfg
echo "GLOBALS['cfg']['Servers'] count: " . count($GLOBALS['cfg']['Servers'] ?? []) . "\n";
echo "GLOBALS['cfg']['Server']['auth_type']: "; var_dump($GLOBALS['cfg']['Server']['auth_type'] ?? 'NOT SET');
echo "config->settings['Server']['auth_type']: "; var_dump($config->settings['Server']['auth_type'] ?? 'NOT SET');

$cfg = $config->settings;
echo "cfg loaded (again)\n"; ob_flush(); flush();

// Check auth plugin
$auth_plugin = \PhpMyAdmin\Plugins::getAuthPlugin();
echo "Auth plugin obtained\n"; ob_flush(); flush();

ob_end_flush();