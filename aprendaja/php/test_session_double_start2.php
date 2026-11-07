<?php
declare(strict_types=1);
ob_start();

$sessionId = 'testlock4';
session_id($sessionId);

echo "First session_start()...\n";
session_start();
echo "First session_start() done. Session ID: " . session_id() . "\n"; ob_flush(); flush();

echo "Writing data...\n";
$_SESSION['test'] = 'data';

echo "session_write_close()...\n";
session_write_close();
echo "session_write_close() done\n"; ob_flush(); flush();

echo "Waiting 2 seconds...\n";
sleep(2);

echo "Second session_start()...\n";
session_start();
echo "Second session_start() done\n"; ob_flush(); flush();

session_write_close();
echo "Done\n"; ob_flush(); flush();

ob_end_flush();