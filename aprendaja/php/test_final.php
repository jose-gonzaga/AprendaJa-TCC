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
use PhpMyAdmin\Config;
use PhpMyAdmin\Core;
use PhpMyAdmin\ErrorHandler;
use PhpMyAdmin\Session;
use PhpMyAdmin\LanguageManager;
use PhpMyAdmin\ThemeManager;
use PhpMyAdmin\DatabaseInterface;
use PhpMyAdmin\Plugins;
use PhpMyAdmin\Routing;

global $containerBuilder, $errorHandler, $config, $server, $dbi, $request;
global $lang, $cfg, $isConfigLoading, $auth_plugin, $route, $theme;
global $urlParams, $isMinimumCommon, $sql_query, $token_mismatch;

echo "1. Starting...\n"; ob_flush(); flush();

$request = \PhpMyAdmin\Http\Factory\ServerRequestFactory::createFromGlobals();
echo "1. Request created\n"; ob_flush(); flush();

$route = \PhpMyAdmin\Routing::getCurrentRoute();
echo "2. Route: $route\n"; ob_flush(); flush();

$containerBuilder = \PhpMyAdmin\Core::getContainerBuilder();
echo "3. Container builder\n"; ob_flush(); flush();

$errorHandler = $containerBuilder->get('error_handler');
echo "4. Error handler\n"; ob_flush(); flush();

\PhpMyAdmin\Common::cleanupPathInfo();
echo "5. cleanupPathInfo\n"; ob_flush(); flush();

register_shutdown_function(["PhpMyAdmin\\Config", "fatalErrorHandler"]);
echo "6. Shutdown function registered\n"; ob_flush(); flush();

$config = $containerBuilder->get('config');
echo "7. Config loaded\n"; ob_flush(); flush();

echo "Before Session::setUp\n"; ob_flush(); flush();
$start = microtime(true);
\PhpMyAdmin\Session::setUp($config, $errorHandler);
$duration = microtime(true) - $start;
echo "Session setup done in {$duration}s\n"; ob_flush(); flush();

$config->checkPermissions();
echo "checkPermissions done\n"; ob_flush(); flush();

$config->checkErrors();
echo "checkErrors done\n"; ob_flush(); flush();

\PhpMyAdmin\Common::checkServerConfiguration();
echo "checkServerConfiguration\n"; ob_flush(); flush();

\PhpMyAdmin\Common::checkRequest();
echo "checkRequest\n"; ob_flush(); flush();

$config->checkServers();
echo "checkServers done\n"; ob_flush(); flush();

$server = $config->selectServer();
echo "selectServer: $server\n"; ob_flush(); flush();

$cfg = $config->settings;
echo "cfg loaded\n"; ob_flush(); flush();

$theme = \PhpMyAdmin\ThemeManager::initializeTheme();
echo "Theme initialized\n"; ob_flush(); flush();

$dbi = \PhpMyAdmin\DatabaseInterface::load();
echo "DatabaseInterface loaded\n"; ob_flush(); flush();

$containerBuilder->set(\PhpMyAdmin\DatabaseInterface::class, $dbi);
$containerBuilder->setAlias('dbi', \PhpMyAdmin\DatabaseInterface::class);
echo "dbi set in container\n"; ob_flush(); flush();

if (! empty($cfg['Server'])) {
    echo "Server config not empty\n"; ob_flush(); flush();

    $config->getLoginCookieValidityFromCache($server);
    echo "getLoginCookieValidityFromCache\n"; ob_flush(); flush();

    $auth_plugin = \PhpMyAdmin\Plugins::getAuthPlugin();
    echo "Auth plugin obtained\n"; ob_flush(); flush();

    echo "Before connectToDatabaseServer\n"; ob_flush(); flush();

    // Use reflection to call private method
    $reflection = new ReflectionClass('PhpMyAdmin\Common');
    $method = $reflection->getMethod('connectToDatabaseServer');
    $method->setAccessible(true);
    $method->invoke(null, $dbi, $auth_plugin);
    echo "connectToDatabaseServer done\n"; ob_flush(); flush();
}

echo "Before ResponseRenderer::getInstance()\n"; ob_flush(); flush();
$response = \PhpMyAdmin\ResponseRenderer::getInstance();
echo "ResponseRenderer::getInstance() done\n"; ob_flush(); flush();

$response->setRequestStatus(true);
echo "setRequestStatus done\n"; ob_flush(); flush();

echo "Before Common::run()\n"; ob_flush(); flush();

$start = microtime(true);
\PhpMyAdmin\Common::run();
$duration = microtime(true) - $start;
echo "Common::run() completed in {$duration}s\n"; ob_flush(); flush();

echo "Done up to here\n";
ob_end_flush();