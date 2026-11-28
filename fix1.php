<?php
$file = 'C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html';
$content = file_get_contents($file);

// Replace the problematic line in comecarCurso()
// Old: const aulasPrimeiroModulo = aulasPorModulo[primeiroModulo.id];
// New: const aulasPrimeiroModulo = primeiroModulo.aulas || [];
$old = "const aulasPrimeiroModulo = aulasPorModulo[primeiroModulo.id];";
$new = "const aulasPrimeiroModulo = primeiroModulo.aulas || [];";

if (strpos($content, $old) !== false) {
    $content = str_replace($old, $new, $file);
    file_put_contents($file, $content);
    echo "Fix 1 applied successfully\\n";
} else {
    echo "Old text not found\\n";
    // Try to find what's around line 427
    $lines = explode("\\n", $content);
    for ($i = 420; $i <= 435; $i++) {
        echo "$i: " . substr($lines[$i] ?? 'N/A', 0, 200) . "\\n";
    }
}
?>