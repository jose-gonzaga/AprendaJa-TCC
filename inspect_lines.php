<?php
$lines = file("C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html");
echo "Total lines: " . count($lines) . "\n\n";
echo "=== Lines 120-200 ===\n";
for ($i = 119; $i < 200 && $i < count($lines); $i++) {
    echo ($i+1) . ": " . $lines[$i] . "\n";
}
?>