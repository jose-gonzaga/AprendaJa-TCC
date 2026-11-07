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
\PhpMyAdmin\Common::checkServerConfiguration();
\PhpMyAdmin\Common::checkRequest();
$config->checkServers();
$server = $config->selectServer();
$cfg = $config->settings;

$theme = \PhpMyAdmin\ThemeManager::initializeTheme();
$dbi = \PhpMyAdmin\DatabaseInterface::load();

$containerBuilder->set(\PhpMyAdmin\DatabaseInterface::class, $dbi);
$containerBuilder->setAlias('dbi', \PhpMyAdmin\DatabaseInterface::class);

if (! empty($cfg['Server'])) {
    $config->getLoginCookieValidityFromCache($server);
    $auth_plugin = \PhpMyAdmin\Plugins::getAuthPlugin();
    \PhpMyAdmin\Common::connectToDatabaseServer($dbi, $auth_plugin);
}

$response = \PhpMyAdmin\ResponseRenderer::getInstance();
$response->setRequestStatus(true);

\PhpMyAdmin\Common::run();

echo "Common::run() completed\n"; ob_flush(); flush();

$dispatcher = \PhpMyAdmin\Routing::getDispatcher();
\PhpMyAdmin\Routing::callControllerForRoute($request, $route, $dispatcher, $containerBuilder);

echo "Done up to here\n";
ob_end_flush();