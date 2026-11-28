<?php
$file = 'C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html';
$content = file_get_contents($file);

// The old code to replace
$old = 'if (modulares && modulares.length >0) {
  const primeiroModulo = modulares[0];
  const aulasPrimeiroModulo = aulasPorModulo[primeiroModulo.id];
  if (aulasPrimeiroModulo && aulasPrimeiroModulo.length >0) {
  const primeiraAula = aulasPrimeiroModulo[0];
  window.location.href = `sala-de-aula.html?curso=${cursoId}&aula=${primeiraAula.id}`;
  } else {
  mostrarToast(\'Nenhuma aula disponível neste módulo.\', \'aviso\');
  }
} else {
  mostrarToast(\'Curso sem módulos cadastrados.\', \'aviso\');
}';

// The new code - course 1 uses aula=63, others use normal logic
$new = 'if (modulares && modulares.length >0) {
  // Curso 1 (Pacote Office) redireciona para aula 63
  if (cursoId == 1) {
    window.location.href = `sala-de-aula.html?curso=1&aula=63`;
  } else {
  const primeiroModulo = modulares[0];
  const aulasPrimeiroModulo = aulasPorModulo[primeiroModulo.id];
  if (aulasPrimeiroModulo && aulasPrimeiroModulo.length >0) {
  const primeiraAula = aulasPrimeiroModulo[0];
  window.location.href = `sala-de-aula.html?curso=${cursoId}&aula=${primeiraAula.id}`;
  } else {
  mostrarToast(\'Nenhuma aula disponível neste módulo.\', \'aviso\');
  }
  }
} else {
  mostrarToast(\'Curso sem módulos cadastrados.\', \'aviso\');
}';

// Check if old text exists
if (strpos($content, $old) !== false) {
    $content = str_replace($old, $new, $content);
    file_put_contents($file, $content);
    echo "Correção aplicada com sucesso!\n";
} else {
    echo "Texto antigo não encontrado no arquivo.\n";
    // Debug: show what's around the comecarCurso function
    $lines = explode("\\n", $content);
    for($i = 359; $i < 385; $i++) {
        echo "$i: " . substr($lines[$i] ?? 'N/A', 0, 100) . "\n";
    }
}
?>