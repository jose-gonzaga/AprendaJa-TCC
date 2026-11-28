<?php
// Verify the current state of aulasPorModulo patterns in curso-detalhe.html
$content = file_get_contents("C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html");

// Count occurrences of each pattern
$patterns = [
    "aulasPorModulo[modulo.id]" => 0,
    "aulasPorModulo[modulo.modulo_id]" => 0,
    "aulasPorModulo[primeiroModulo.id]" => 0,
];

// Also check the populate patterns
$populatePatterns = [
    "modulo.id]" => 0,
    "modulo.modulo_id]" => 0,
    "aula.id]" => 0,
    "aula.aula_id]" => 0,
];

// Count populate patterns in the file
if (preg_match_all("/aulasPorModulo\s*=\s*\{\s*\n\s*modulares\.forEach.*?aulasPorModulo\[(.*?)\]\s*=\s*modulares\.forEach.*?a\.aulas\.map/s", $content, $matches, PREG_SET_ORDER)) {
    foreach ($matches as $m) {
        // Just count
    }
}

// Simpler approach: just check for the key patterns
$lines = explode("\n", $content);
foreach ($lines as $line) {
    if (strpos($line, "aulasPorModulo") !== false) {
        // Count key patterns
        if (strpos($line, "modulo.id") !== false) $patterns["aulasPorModulo[modulo.id]"]++;
        if (strpos($line, "modulo.modulo_id") !== false) $patterns["aulasPorModulo[modulo.modulo_id]"]++;
        if (strpos($line, "primeiroModulo.id") !== false) $patterns["aulasPorModulo[primeiroModulo.id]"]++;
    }
}

echo "Padrões encontrados em curso-detalhe.html:\n";
foreach ($patterns as $pattern => $count) {
    echo "  $pattern: $count ocorrências\n";
}

// Now check the actual comecarCurso function area
echo "\n--- Buscando linha com 'aulasPorModulo[primeiroModulo.id]' ---\n";
if (preg_match("/aulasPorModulo\\[primeiroModulo\\.id\\]/", $content, $m)) {
    echo "Padrão 'aulasPorModulo[primeiroModulo.id]' ENCONTRADO\n";
    // Find line number
    $lines = explode("\n", $content);
    foreach ($lines as $i => $line) {
        if (strpos($line, "aulasPorModulo[primeiroModulo.id]") !== false) {
            echo "Linha " . ($i+1) . ": " . substr($line, 0, 100) . "\n";
        }
    }
} else {
    echo "Padrão 'aulasPorModulo[primeiroModulo.id]' NÃO ENCONTRADO\n";
}
?>