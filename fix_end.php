<?php
$file = 'C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html';
$content = file_get_contents($file);

// Find the orphaned else block
$old = "});\n} else {\n    mostrarToast('Curso sem módulos cadastrados.', 'aviso');\n  }\n});\n}";
$new = "});\n}";

if (strpos($content, $old) === false) {
    echo "OLD TEXT NOT FOUND\n";
    // Show what's around line 391
    $lines = explode("\n", $content);
    for ($i = 388; $i <= min(396, count($lines)); $i++) {
        echo "Linha " . $i . ": " . $lines[$i-1] . "\n";
    }
} else {
    $content = str_replace($old, $new, $content);
    file_put_contents($file, $content);
    echo "FIXED SUCCESSFULLY\n";
}