<?php
$lines = file("C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html");
echo "Total lines: " . count($lines) . "\n\n";
echo "=== Lines 359-385 (comecarCurso) ===\n";
for ($i = 358; $i < 385 && $i < count($lines); $i++) {
    echo ($i+1) . ": " . $lines[$i] . "\n";
}
?>