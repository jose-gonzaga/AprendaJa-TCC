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
$dbi = \PhpMyAdmin\DatabaseInterface::load();
$containerBuilder->set(\PhpMyAdmin\DatabaseInterface::class, $dbi);
$containerBuilder->setAlias('dbi', \PhpMyAdmin\DatabaseInterface::class);

if (! empty($cfg['Server'])) {
    $config->getLoginCookieValidityFromCache($server);
    $auth_plugin = \PhpMyAdmin\Plugins::getAuthPlugin();
    \PhpMyAdmin\Common::connectToDatabaseServer($dbi, $auth_plugin);
}

$response = \PhpMyAdmin\ResponseRenderer::getInstance();
if ($response->isAjax() && $request->isPost() && $token_mismatch) {
    $response->setRequestStatus(false);
    $response->addJSON('message', \PhpMyAdmin\Message::error(__('Error: Token mismatch')));
    exit;
}

echo "Done up to database connection\n"; ob_flush(); flush();

\PhpMyAdmin\Common::run();
echo "After Common::run()\n";

$dispatcher = \PhpMyAdmin\Routing::getDispatcher();
Routing::callControllerForRoute($request, $route, $dispatcher, $containerBuilder);

echo "After routing\n"; ob_flush(); flush();

ob_end_flush();