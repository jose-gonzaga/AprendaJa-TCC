<?php
declare(strict_types=1);

session_id('4ceo9esgdjf7hicekdp0inqo2b');
session_start();

echo "Session ID: " . session_id() . "\n";
echo "Session status: " . session_status() . "\n";
var_dump($_SESSION);