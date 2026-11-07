<?php
declare(strict_types=1);

$sessionId = '4ceo9esgdjf7hicekdp0inqo2b';
session_id($sessionId);
session_start();

echo "Session ID: " . session_id() . "\n";
echo "Session status: " . session_status() . "\n";
var_dump($_SESSION);