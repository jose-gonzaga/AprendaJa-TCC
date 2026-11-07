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

global $containerBuilder, $errorHandler, $config, $server, $dbi, $request;
global $lang, $cfg, $isConfigLoading, $auth_plugin, $route, $theme;
global $urlParams, $isMinimumCommon, $sql_query, $token_mismatch;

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

echo "8. Before Session::setUp\n"; ob_flush(); flush();
\PhpMyAdmin\Session::setUp($config, $errorHandler);
echo "7. Session setup done\n"; ob_flush(); flush();

$config->checkPermissions();
echo "8. checkPermissions\n"; ob_flush(); flush();

$config->checkErrors();
echo "9. checkErrors\n"; ob_flush(); flush();

\PhpMyAdmin\Common::checkServerConfiguration();
echo "9. checkServerConfiguration\n"; ob_flush(); flush();

\PhpMyAdmin\Common::checkRequest();
echo "10. checkRequest\n"; ob_flush(); flush();

$config->checkServers();
echo "10. checkServers\n"; ob_flush(); flush();

$server = $config->selectServer();
echo "11. selectServer: $server\n"; ob_flush(); flush();

$cfg = $config->settings;
echo "12. cfg loaded\n"; ob_flush(); flush();

$theme = \PhpMyAdmin\ThemeManager::initializeTheme();
echo "13. Theme initialized\n"; ob_flush(); flush();

$dbi = \PhpMyAdmin\DatabaseInterface::load();
echo "14. DatabaseInterface loaded\n"; ob_flush(); flush();

$containerBuilder->set(\PhpMyAdmin\DatabaseInterface::class, $dbi);
$containerBuilder->setAlias('dbi', \PhpMyAdmin\DatabaseInterface::class);
echo "15. dbi set in container\n"; ob_flush(); flush();

if (! empty($cfg['Server'])) {
    echo "16. Server config not empty\n"; ob_flush(); flush();

    $config->getLoginCookieValidityFromCache($server);
    echo "17. getLoginCookieValidityFromCache\n"; ob_flush(); flush();

    $auth_plugin = \PhpMyAdmin\Plugins::getAuthPlugin();
    echo "18. Auth plugin obtained\n"; ob_flush(); flush();

    echo "19. Before connectToDatabaseServer\n"; ob_flush(); flush();

    // Use reflection to call private method
    $reflection = new ReflectionClass('PhpMyAdmin\Common');
    $method = $reflection->getMethod('connectToDatabaseServer');
    $method->setAccessible(true);
    $method->invoke(null, $dbi, $auth_plugin);
    echo "19. connectToDatabaseServer done\n"; ob_flush(); flush();
}

echo "Done up to here\n";
ob_end_flush();