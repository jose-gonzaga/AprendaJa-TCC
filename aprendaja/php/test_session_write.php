<?php
declare(strict_types=1);

$sessionId = 'testlock';
session_id($sessionId);
session_start();

echo "Session ID: " . session_id() . "\n";
echo "Session status: " . session_status() . "\n";

$_SESSION['test'] = 'data';
echo "Data written\n"; 

session_write_close();
echo "Written and closed\n";