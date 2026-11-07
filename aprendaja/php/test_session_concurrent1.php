<?php
declare(strict_types=1);

$sessionId = 'testlock2';
session_id($sessionId);
session_start();

echo "Session 1 started: " . session_id() . "\n";
echo "Session status: " . session_status() . "\n";

echo "Session 1 locked. Waiting 3 seconds...\n";
sleep(3);

echo "Session 1 writing data...\n";
$_SESSION['test'] = 'data1';

session_write_close();
echo "Session 1 closed\n";