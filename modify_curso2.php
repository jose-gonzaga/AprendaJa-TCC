<?php
$file = 'C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html';
$content = file_get_contents($file);
$lines = explode("\n", $content);

// Line 219 (1-based) - change modulo.modulo_id to modulo.id
// Line 372 (1-based) - change primeiroModulo.modulo_id to primeiroModulo.id

for ($i = 0; $i < count($lines); $i++) {
    // Line 219 (index 218)
    if ($i == 218) {
        // Replace modulo.modulo_id with modulo.id in this line
        $lines[$i] = str_replace('modulo.modulo_id', 'modulo.id', $lines[$i]);
        echo "Line 219 modified: " . substr($lines[$i], 0, 80) . "...\n";
    }
    // Line 372 (index 371)
    if ($i == 371) {
        // Replace primeiroModulo.modulo_id with primeiroModulo.id in this line
        $lines[$i] = str_replace('primeiroModulo.modulo_id', 'primeiroModulo.id', $lines[$i]);
        echo "Line 372 modified: " . substr($lines[$i], 0, 80) . "...\n";
    }
}

$new_content = implode("\n", $lines);
file_put_contents($file, $new_content);
echo "File modified successfully.\n";