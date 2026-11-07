<?php
declare(strict_types=1);

echo 'Directory permissions:' . PHP_EOL;
echo 'C:\xampp\tmp exists: ' . (is_dir('C:\xampp\tmp') ? 'yes' : 'no') . PHP_EOL;
echo 'C:\xampp\tmp writable: ' . (is_writable('C:\xampp\tmp') ? 'yes' : 'no') . PHP_EOL;
echo 'C:\xampp\tmp readable: ' . (is_readable('C:\xampp\tmp') ? 'yes' : 'no') . PHP_EOL;
echo PHP_EOL;
echo 'Session files in tmp:' . PHP_EOL;
$files = glob('C:\xampp\tmp\sess_*');
foreach (array_slice($files, 0, 10) as $f) {
    echo basename($f) . ' - size: ' . filesize($f) . ' - mtime: ' . date('H:i:s', filemtime($f)) . PHP_EOL;
}
echo PHP_EOL;
echo 'Current session config:' . PHP_EOL;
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