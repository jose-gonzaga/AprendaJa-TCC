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
echo "5. Shutdown function registered\n"; ob_flush(); flush();

$config = $containerBuilder->get('config');
echo "6. Config loaded\n"; ob_flush(); flush();

\PhpMyAdmin\Session::setUp($config, $errorHandler);
echo "7. Session setup done\n"; ob_flush(); flush();

$config->checkPermissions();
echo "8. checkPermissions\n"; ob_flush(); flush();

$config->checkErrors();
echo "9. checkErrors\n"; ob_flush(); flush();

\PhpMyAdmin\Common::checkServerConfiguration();
echo "10. checkServerConfiguration\n"; ob_flush(); flush();

\PhpMyAdmin\Common::checkRequest();
echo "11. checkRequest\n"; ob_flush(); flush();

$config->checkServers();
echo "12. checkServers\n"; ob_flush(); flush();

$server = $config->selectServer();
echo "13. selectServer: $server\n"; ob_flush(); flush();

$cfg = $config->settings;
echo "14. cfg loaded\n"; ob_flush(); flush();

$theme = \PhpMyAdmin\ThemeManager::initializeTheme();
echo "15. Theme initialized\n"; ob_flush(); flush();

$dbi = \PhpMyAdmin\DatabaseInterface::load();
echo "16. DatabaseInterface loaded\n"; ob_flush(); flush();

$containerBuilder->set(\PhpMyAdmin\DatabaseInterface::class, $dbi);
$containerBuilder->setAlias('dbi', \PhpMyAdmin\DatabaseInterface::class);
echo "17. dbi set in container\n"; ob_flush(); flush();

if (! empty($cfg['Server'])) {
    echo "17. Server config not empty\n"; ob_flush(); flush();

    $config->getLoginCookieValidityFromCache($server);
    echo "18. getLoginCookieValidityFromCache\n"; ob_flush(); flush();

    $auth_plugin = \PhpMyAdmin\Plugins::getAuthPlugin();
    echo "18. Auth plugin obtained\n"; ob_flush(); flush();

    echo "19. Before connectToDatabaseServer\n"; ob_flush(); flush();

    \PhpMyAdmin\Common::connectToDatabaseServer($dbi, $auth_plugin);
    echo "19. connectToDatabaseServer done\n"; ob_flush(); flush();
}

echo "Done up to here\n";
ob_end_flush();