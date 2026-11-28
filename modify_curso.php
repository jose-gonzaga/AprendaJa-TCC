<?php
$file = 'C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html';
$content = file_get_contents($file);

// Debug: output relevant portions
echo "File size: " . strlen($content) . "\n";

// Check for modulo.modulo_id pattern
$pos1 = strpos($content, 'aulasPorModulo[modulo.modulo_id]');
echo "Position of aulasPorModulo[modulo.modulo_id]: $pos1\n";

// Check for the full line 219 pattern
$before1 = 'aulasPorModulo[modulo.modulo_id] = modulo.aulas.map(a =>({id: a.aula_id,';
$pos2 = strpos($content, $before1);
echo "Position of full before1: $pos2\n";

// Check for primeiroModulo.modulo_id pattern
$pos3 = strpos($content, 'primeiroModulo.modulo_id');
echo "Position of primeiroModulo.modulo_id: $pos3\n";

// Check for the full line 372 pattern
$before2 = 'const aulasPrimeiroModulo = aulasPorModulo[primeiroModulo.modulo_id];';
$pos4 = strpos($content, $before2);
echo "Position of full before2: $pos4\n";

// Also check with different pattern variations
$before1b = 'aulasPorModulo[modulo.modulo_id] = modulo.aulas.map(a =>({id: a.aula_id,';
echo "Looking for before1b...\n";
$pos5 = strpos($content, $before1b);
echo "Position of before1b: $pos5\n";

$before2b = 'const aulasPrimeiroModulo = aulasPorModulo[primeiroModulo.modulo_id];';
echo "Looking for before2b...\n";
$pos6 = strpos($content, $before2b);
echo "Position of before2b: $pos6\n";