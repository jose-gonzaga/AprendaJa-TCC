<?php
$file = 'C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html';
$content = file_get_contents($file);

// The exact before text confirmed by investigation
$old = ': { id: 63 };  // aula 63 do curso Pacote Office';
$old2 = 'window.location.href = cursoId == 1 ? `sala-de-aula.html?curso=1&aula=63` : `sala-de-aula.html?curso=${cursoId}&aula=${primeiraAula.id}`';

$new = ': { id: 49 };  // aula 49 do curso Pacote Office';
$new2 = 'window.location.href = cursoId == 1 ? `sala-de-aula.html?curso=1&aula=49` : `sala-de-aula.html?curso=${cursoId}&aula=${primeiraAula.id}`';

echo "Looking for old pattern 1: " . (strpos($content, $old) !== false ? "FOUND" : "NOT FOUND") . "\n";
echo "Looking for old pattern 2: " . (strpos($content, $old2) !== false ? "FOUND" : "NOT FOUND") . "\n";

if (strpos($content, $old) !== false || strpos($content, $old2) !== false) {
    $content = str_replace([$old, $old2], [$new, $new2], $content);
    file_put_contents($file, $content);
    echo "Correção aplicada com sucesso!\n";
} else {
    echo "Pattern(s) não encontrado(s) no arquivo.\n";
    // Show what IS present
    echo "Contém ': { id: 63 }': " . (strpos($content, ': { id: 63 }') !== false ? "SIM" : "NÃO") . "\n";
    echo "Contém ': { id: 49 }': " . (strpos($content, ': { id: 49 }') !== false ? "SIM" : "NÃO") . "\n";
    echo "Contém 'cursoId == 1 ?': " . (strpos($content, 'cursoId == 1') !== false ? "SIM" : "NÃO") . "\n";
}
?>