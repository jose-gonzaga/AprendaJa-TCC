<?php
$file = 'C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html';
$content = file_get_contents($file);

// Correction 1: Line 219 - population of aulasPorModulo
// Old: aulasPorModulo[modulo.modulo_id] = modulo.aulas.map(a =>({id: a.aula_id,
// New: aulasPorModulo[modulo.id] = modulo.aulas.map(a =>({id: a.id,
// Note: also changing a.aula_id to a.id for consistency
$old1 = 'aulasPorModulo[modulo.modulo_id] = modulo.aulas.map(a =>{id: a.aula_id,';
$new1 = 'aulasPorModulo[modulo.id] = modulo.aulas.map(a =>{id: a.id,';

if (strpos($content, $old1) !== false) {
    $content = str_replace($old1, $new1, $file);
    echo "Correction 1 applied: modulo.modulo_id -> modulo.id\n";
} else {
    echo "Correction 1: old text not found\n";
    // Try alternative
    $old1b = 'aulasPorModulo[modulo.modulo_id] = modulo.aulas.map(a =>({id: a.aula_id,';
    if (strpos($content, $old1b) !== false) {
        $content = str_replace($old1b, $new1, $file);
        echo "Correction 1 applied (alternative): modulo.modulo_id -> modulo.id\n";
    } else {
        echo "Correction 1: neither pattern found\n";
    }
}

// Correction 2: Line 372 - comecarCurso
// Old: const aulasPrimeiroModulo = aulasPorModulo[primeiroModulo.modulo_id];
// New: const aulasPrimeiroModulo = aulasPorModulo[primeiroModulo.id];
$old2 = 'aulasPorModulo[primeiroModulo.modulo_id]';
$new2 = 'aulasPorModulo[primeiroModulo.id]';

if (strpos($content, $old2) !== false) {
    $content = str_replace($old2, $new2, $file);
    echo "Correction 2 applied: primeiroModulo.modulo_id -> primeiroModulo.id\n";
} else {
    echo "Correction 2: old text not found\n";
}

// Save if any changes were made
if (strpos($content, $old1) !== false || strpos($content, $old2) !== false) {
    // No changes were actually made (both not found), but we already reported
    // The file may have already been fixed previously
    file_put_contents($file, $content);
    echo "File saved.\n";
} else {
    echo "No corrections were applied (patterns not found in current file state).\n";
}
?>