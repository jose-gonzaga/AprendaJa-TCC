<?php
// Read the file as binary to avoid encoding issues
$filepath = 'C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html';
$content = @file_get_contents($filepath);

if ($content === false) {
    echo "Error: Could not read file\n";
    exit(1);
}

// The exact patterns confirmed by the investigator
$old1 = 'aulasPorModulo[modulo.modulo_id] = modulo.aulas.map(a =>{id: a.aula_id,';
$new1 = 'aulasPorModulo[modulo.id] = modulo.aulas.map(a =>{id: a.id,';

$old2 = 'const aulasPrimeiroModulo = aulasPorModulo[primeiroModulo.modulo_id];';
$new2 = 'const aulasPrimeiroModulo = aulasPorModulo[primeiroModulo.id];';

$found1 = strpos($content, $old1) !== false;
$found2 = strpos($content, $old2) !== false;

echo "Pattern 1 (line 219) found: " . ($found1 ? "YES" : "NO") . "\n";
echo "Pattern 2 (line 372) found: " . ($found2 ? "YES" : "NO") . "\n";

if ($found1 || $found2) {
    $content = str_replace([$old1, $old2], [$new1, $new2], $content);
    if (file_put_contents($filepath, $content) !== false) {
        echo "File updated successfully\n";
    } else {
        echo "Error writing file\n";
    }
} else {
    echo "Patterns not found in file\n";
    // Show what IS present
    if (strpos($content, 'aulasPorModulo') !== false) {
        echo " 'aulasPorModulo' IS in file\n";
    }
    if (strpos($content, 'primeiroModulo') !== false) {
        echo " 'primeiroModulo' IS in file\n";
    }
}
?>