<?php
declare(strict_types=1);

echo 'Apache PHP Session Config:' . PHP_EOL;
echo 'session.save_handler: ' . ini_get('session.save_handler') . PHP_EOL;
echo 'session.save_path: ' . ini_get('session.save_path') . PHP_EOL;
echo 'session.use_strict_mode: ' . ini_get('session.use_strict_mode') . PHP_EOL;
echo 'session.use_cookies: ' . ini_get('session.use_cookies') . PHP_EOL;
echo 'session.use_only_cookies: ' . ini_get('session.use_only_cookies') . PHP_EOL;
echo 'session.auto_start: ' . ini_get('session.auto_start') . PHP_EOL;
echo 'session.name: ' . ini_get('session.name') . PHP_EOL;
echo 'session.gc_maxlifetime: ' . ini_get('session.gc_maxlifetime') . PHP_EOL;
echo 'session.gc_probability: ' . ini_get('session.gc_probability') . PHP_EOL;
echo 'session.gc_divisor: ' . ini_get('session.gc_divisor') . PHP_EOL;
echo PHP_EOL;
echo 'PHP SAPI: ' . php_sapi_name() . PHP_EOL;
echo PHP_EOL;
echo 'Directory permissions:' . PHP_EOL;
echo 'C:\xampp\tmp exists: ' . (is_dir('C:\xampp\tmp') ? 'yes' : 'no') . PHP_EOL;
echo 'C:\xampp\tmp writable: ' . (is_writable('C:\xampp\tmp') ? 'yes' : 'no') . PHP_EOL;
echo 'C:\xampp\tmp readable: ' . (is_readable('C:\xampp\tmp') ? 'yes' : 'no') . PHP_EOL;
echo PHP_EOL;
echo 'Session files in tmp (last 10):' . PHP_EOL;
$files = glob('C:\xampp\tmp\sess_*');
$count = count($files);
echo "Total session files: $count" . PHP_EOL;
$files = array_slice($files, -10);
foreach ($files as $f) {
    echo basename($f) . ' - size: ' . filesize($f) . ' - mtime: ' . date('H:i:s', filemtime($f)) . PHP_EOL;
}
echo PHP_EOL;
echo 'Testing session_start()...' . PHP_EOL;
ob_start();
session_start();
echo 'session_id: ' . session_id() . PHP_EOL;
echo 'session_status: ' . session_status() . PHP_EOL;
echo 'session data: '; var_dump($_SESSION);
session_write_close();
echo 'session_write_close done' . PHP_EOL;
ob_end_flush();