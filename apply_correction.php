<?php
$file = 'C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html';
$content = file_get_contents($file);

// Read confirmed from teammate investigation:
// Line 219: aulasPorModulo[modulo.modulo_id] = modulo.aulas.map(a =>({id: a.aula_id,
// Line 372: const aulasPrimeiroModulo = aulasPorModulo[primeiroModulo.modulo_id];

// Correction 1
$old1 = 'aulasPorModulo[modulo.modulo_id] = modulo.aulas.map(a =>{id: a.aula_id,';
$new1 = 'aulasPorModulo[modulo.id] = modulo.aulas.map(a =>{id: a.id,';

// Correction 2
$old2 = 'aulasPorModulo[primeiroModulo.modulo_id]';
$new2 = 'aulasPorModulo[primeiroModulo.id]';

echo "Arquivo atual:\n";
echo "Linha 219: " . strpos($content, 'aulasPorModulo[modulo.modulo_id]') !== false ? "ENCONTRADA" : "NÃO ENCONTRADA" . "\n";
echo "Linha 372: " . strpos($content, 'aulasPorModulo[primeiroModulo.modulo_id]') !== false ? "ENCONTRADA" : "NÃO ENCONTRADA" . "\n";

// Correction 1
if (strpos($content, $old1) !== false) {
    $content = str_replace($old1, $new1, $content);
    echo "Correção 1 APLICADA\n";
} else if (strpos($content, 'aulasPorModulo[modulo.modulo_id]') !== false) {
    // Try alternative pattern
    if (strpos($content, 'aulasPorModulo[modulo.modulo_id] = modulo.aulas.map(a =>{id: a.aula_id,') !== false) {
        $content = str_replace('aulasPorModulo[modulo.modulo_id] = modulo.aulas.map(a =>{id: a.aula_id,', $new1, $content);
        echo "Correção 1 APLICADA (padrão alternativo)\n";
    } else {
        echo "Correção 1: padrão não identificado\n";
    }
} else {
    echo "Correção 1: texto antigo não encontrado\n";
}

// Correction 2
if (strpos($content, $old2) !== false) {
    $content = str_replace($old2, $new2, $content);
    echo "Correção 2 APLICADA\n";
} else if (strpos($content, 'aulasPorModulo[primeiroModulo.modulo_id]') !== false) {
    if (strpos($content, 'aulasPorModulo[primeiroModulo.modulo_id]') !== false) {
        $content = str_replace('aulasPorModulo[primeiroModulo.modulo_id]', $new2, $content);
        echo "Correção 2 APLICADA (padrão direto)\n";
    }
} else {
    echo "Correção 2: texto antigo não encontrado\n";
}

// Save
if (strpos($content, $old1) !== false || strpos($content, $old2) !== false || 
    strpos($content, 'aulasPorModulo[modulo.modulo_id]') !== false || strpos($content, 'aulasPorModulo[primeiroModulo.modulo_id]') !== false) {
    file_put_contents($file, $content);
    echo "Arquivo salvo.\n";
} else {
    echo "Nenhuma alteração foi feita.\n";
}
?>