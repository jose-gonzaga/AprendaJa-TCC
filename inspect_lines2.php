<?php
$lines = file("C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html");
echo "=== Lines 200-270 ===\n";
for ($i = 199; $i < 270 && $i < count($lines); $i++) {
    echo ($i+1) . ": " . $lines[$i] . "\n";
}
?>