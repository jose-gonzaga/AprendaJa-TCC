<?php
declare(strict_types=1);

$sessionId = 'testlock';
session_id($sessionId);
session_start();

echo "Session started: " . session_id() . "\n";
echo "Session status: " . session_status() . "\n";

echo "Session file locked. Waiting 5 seconds...\n";
sleep(5);

session_write_close();
echo "Session closed\n";