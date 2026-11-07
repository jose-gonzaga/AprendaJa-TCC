<?php
declare(strict_types=1);
ob_start();

$sessionId = 'testlock5';
session_id($sessionId);

echo "Before first session_start()\n"; ob_flush(); flush();
session_start();
echo "First session_start() done. Session ID: " . session_id() . "\n"; ob_flush(); flush();

echo "Writing data...\n"; ob_flush(); flush();
$_SESSION['test'] = 'data';

session_write_close();
echo "session_write_close() done\n"; ob_flush(); flush();

echo "Waiting 2 seconds...\n"; ob_flush(); flush();
sleep(2);

echo "Second session_start()...\n"; ob_flush(); flush();
session_start();
echo "Second session_start() done\n"; ob_flush(); flush();

session_write_close();
echo "Done\n"; ob_flush(); flush();

ob_end_flush();