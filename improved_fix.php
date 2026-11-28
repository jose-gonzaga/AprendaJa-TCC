<?php
$file = 'C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html';
$content = file_get_contents($file);

// Before text - the current comecarCurso module selection logic
$old = 'if (modulares && modulares.length > 0) {
  const primeiroModulo = modulares[0];
  const aulasPrimeiroModulo = aulasPorModulo[primeiroModulo.id];
  if (aulasPrimeiroModulo && aulasPrimeiroModulo.length > 0) {
    const primeiraAula = aulasPrimeiroModulo && aulasPrimeiroModulo.length > 0
      ? aulasPrimeiroModulo[0]
      : { id: 49 };  // fallback: direct URL access with aula=49 works
    window.location.href = `sala-de-aula.html?curso=${cursoId}&aula=${primeiraAula.id}`;
  } else {
    mostrarToast(\'Nenhuma aula disponível neste módulo.\', \'aviso\');
  }
} else {
  mostrarToast(\'Curso sem módulos cadastrados.\', \'aviso\');
}';

// After text - dynamic module searching
$new = '// Dynamic module searching: find first module with aulas\nlet moduloEncontrado = null;\nfor (const modulo of modulares || []) {\n  const aulasDoModulo = aulasPorModulo[modulo.id];\n  if (aulasDoModulo && aulasDoModulo.length > 0) {\n    moduloEncontrado = modulo;\n    break;\n  }\n}\n\nif (moduloEncontrado) {\n  const aulasDoModulo = aulasPorModulo[moduloEncontrado.id];\n  const primeiraAula = aulasDoModulo[0];\n  window.location.href = `sala-de-aula.html?curso=${cursoId}&aula=${primeiraAula.id}`;\n} else {\n  mostrarToast(\'Nenhuma aula disponível neste curso.\', \'aviso\');\n}';

// Apply the replacement
if (strpos($content, $old) !== false) {
    $content = str_replace($old, $new, $content);
    file_put_contents($file, $content);
    echo "Melhoria aplicada com sucesso!\n";
} else {
    echo "Padrão antigo não encontrado no arquivo.\n";
    // Show what patterns are present
    echo "Contains 'modulares[0]': " . (strpos($content, 'modulares[0]') !== false ? "SIM" : "NÃO") . "\n";
    echo "Contains 'primeiroModulo.id': " . (strpos($content, 'primeiroModulo.id') !== false ? "SIM" : "NÃO") . "\n";
}
?>