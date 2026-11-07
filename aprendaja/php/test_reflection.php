<?php
declare(strict_types=1);
ob_start();

$GLOBALS['PMA_PHP_SELF'] = '/phpmyadmin/index.php';

define('ROOT_PATH', __DIR__ . DIRECTORY_SEPARATOR);
define('PHPMYADMIN', true);
define('PMA_PHP_SELF', '/phpmyadmin/index.php');

require_once ROOT_PATH . 'libraries/constants.php';

if (! @is_readable(AUTOLOAD_FILE)) {
    die('<p>File <samp>' . AUTOLOAD_FILE . '</samp> missing or not readable.</p>');
}

require AUTOLOAD_FILE;

global $route, $containerBuilder, $request;

use PhpMyAdmin\Common;
use PhpMyAdmin\Routing;
use PhpMyAdmin\DatabaseInterface;
use PhpMyAdmin\Plugins;
use PhpMyAdmin\Config;
use PhpMyAdmin\Core;
use PhpMyAdmin\ErrorHandler;
use PhpMyAdmin\Session;

global $containerBuilder, $errorHandler, $config, $server, $dbi, $request;
global $lang, $cfg, $isConfigLoading, $auth_plugin, $route, $theme;
global $urlParams, $isMinimumCommon, $sql_query, $token_mismatch;

$request = \PhpMyAdmin\Http\Factory\ServerRequestFactory::createFromGlobals();
$route = \PhpMyAdmin\Routing::getCurrentRoute();
$containerBuilder = \PhpMyAdmin\Core::getContainerBuilder();
$errorHandler = $containerBuilder->get('error_handler');

\PhpMyAdmin\Common::cleanupPathInfo();
register_shutdown_function(["PhpMyAdmin\\Config", "fatalErrorHandler"]);

$config = $containerBuilder->get('config');

\PhpMyAdmin\Session::setUp($config, $errorHandler);

$config->checkPermissions();
$config->checkErrors();
$config->checkServers();
$server = $config->selectServer();
$cfg = $config->settings;

$theme = \PhpMyAdmin\ThemeManager::initializeTheme();

$dbi = DatabaseInterface::load();
$containerBuilder->set(DatabaseInterface::class, $dbi);
$containerBuilder->setAlias('dbi', DatabaseInterface::class);

if (! empty($cfg['Server'])) {
    $config->getLoginCookieValidityFromCache($server);
    $auth_plugin = \PhpMyAdmin\Plugins::getAuthPlugin();
    
    // Use reflection to call private method
    $reflection = new ReflectionClass('PhpMyAdmin\Common');
    $method = $reflection->getMethod('connectToDatabaseServer');
    $method->setAccessible(true);
    $method->invoke(null, $dbi, $auth_plugin);
    echo "DB connection OK\n"; ob_flush(); flush();
}

$response = \PhpMyAdmin\ResponseRenderer::getInstance();
if ($response->isAjax() && $request->isPost() && $token_mismatch) {
    $response->setRequestStatus(false);
    $response->addJSON('message', \PhpMyAdmin\Message::error(__('Error: Token mismatch')));
    exit;
}

echo "After DB connection, before routing\n"; ob_flush(); flush();

$dispatcher = Routing::getDispatcher();
Routing::callControllerForRoute($request, $route, $dispatcher, $containerBuilder);

echo "After routing\n"; ob_flush(); flush();

ob_end_flush();