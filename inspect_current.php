<?php
$lines = file("C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html");
echo "Total lines: " . count($lines) . "\n\n";
// Find comecarCurso
foreach ($lines as $i => $line) {
    if (strpos($line, 'comecarCurso') !== false || strpos($line, 'primeiroModulo') !== false || strpos($line, 'window.location.href') !== false || strpos($line, 'aulasPorModulo') !== false) {
        echo ($i+1) . ": " . $lines[$i] . "\n";
    }
}
?>