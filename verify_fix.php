<?php
$file = 'C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html';
$content = file_get_contents($file);

// Check for the old problematic pattern
$old_pattern = "aulasPorModulo[primeiroModulo.id]";
$new_pattern = "primeiroModulo.aulas || []";

if (strpos($content, $old_pattern) !== false) {
    echo "OLD PATTERN FOUND - needs fixing\n";
    $content = str_replace($old_pattern, $new_pattern, $content);
    file_put_contents($file, $content);
    echo "Fix applied\n";
} else if (strpos($content, $new_pattern) !== false) {
    echo "NEW PATTERN ALREADY APPLIED\n";
} else {
    echo "NEITHER PATTERN FOUND - checking what's there\n";
    // Show lines around 427
    $lines = explode("\\n", $content);
    for ($i = 420; $i <= 435; $i++) {
        echo "$i: " . substr($lines[$i] ?? 'N/A', 0, 200) . "\\n";
    }
}
?>