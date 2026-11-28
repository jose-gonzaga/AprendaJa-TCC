<?php
// Apply the two corrections to curso-detalhe.html
$file = 'C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html';
$content = file_get_contents($file);

echo "File size: " . strlen($content) . " bytes\n";
echo "File exists: " . (file_exists($file) ? "yes" : "no") . "\n\n";

// Correction 1: Line 219
$before1 = 'aulasPorModulo[modulo.modulo_id] = modulo.aulas.map(a =>{id: a.aula_id,';
$after1 = 'aulasPorModulo[modulo.id] = modulo.aulas.map(a =>{id: a.id,';

$pos1 = strpos($content, $before1);
echo "Correction 1:\n";
echo "  Looking for: " . substr($before1, 0, 50) . "...\n";
echo "  Position found: " . ($pos1 !== false ? $pos1 : "NOT FOUND") . "\n\n";

// Correction 2: Line 372
$before2 = 'const aulasPrimeiroModulo = aulasPorModulo[primeiroModulo.modulo_id];';
$after2 = 'const aulasPrimeiroModulo = aulasPorModulo[primeiroModulo.id];';

$pos2 = strpos($content, $before2);
echo "Correction 2:\n";
echo "  Looking for: " . substr($before2, 0, 50) . "...\n";
echo "  Position found: " . ($pos2 !== false ? $pos2 : "NOT FOUND") . "\n\n";

// Apply corrections if found
$modified = false;

if ($pos1 !== false) {
    $content = str_replace($before1, $after1, $content);
    echo "Correction 1 APPLIED: $before1 => $after1\n";
    $modified = true;
} else {
    echo "Correction 1 NOT APPLIED: before text not found in file\n";
}

if ($pos2 !== false) {
    $content = str_replace($before2, $after2, $content);
    echo "Correction 2 APPLIED: $before2 => $after2\n";
    $modified = true;
} else {
    echo "Correction 2 NOT APPLIED: before text not found in file\n";
}

if ($modified) {
    file_put_contents($file, $content);
    echo "\nFile written successfully.\n";
} else {
    echo "\nNo corrections were applied.\n";
}