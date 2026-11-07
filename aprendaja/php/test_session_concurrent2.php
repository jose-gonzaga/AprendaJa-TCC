<?php
declare(strict_types=1);

$sessionId = 'testlock2';
session_id($sessionId);
session_start();

echo "Session 2 trying to start...\n";
echo "Session ID: " . session_id() . "\n";

echo "Session 2 waiting 1 second...\n";
sleep(1);

echo "Session 2 writing data...\n";
$_SESSION['test2'] = 'data2';

session_write_close();
echo "Session 2 closed\n";