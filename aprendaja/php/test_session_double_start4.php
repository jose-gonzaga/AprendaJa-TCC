<?php
declare(strict_types=1);
ob_start();

$sessionId = 'testlock6';
session_id($sessionId);

session_start();
session_write_close();
sleep(2);
session_start();
session_write_close();

echo "Done\n";
ob_end_flush();