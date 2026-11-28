<?php
$file = 'C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html';
$content = file_get_contents($file);

// Exact old block from lines 366-381
$old = 'if (modulares && modulares.length > 0) {
  const primeiroModulo = modulares[0];
  const aulasPrimeiroModulo = aulasPorModulo[primeiroModulo.id];
  if (aulasPrimeiroModulo && aulasPrimeiroModulo.length >0) {
    const primeiraAula = aulasPrimeiroModulo && aulasPrimeiroModulo.length > 0
      ? aulasPrimeiroModulo[0]
      : { id: 49 };  // aula 49 do curso Pacote Office
    window.location.href = cursoId == 1 ? `sala-de-aula.html?curso=1&aula=49` : `sala-de-aula.html?curso=${cursoId}&aula=${primeiraAula.id}`;
  } else {
    mostrarToast(\'Nenhuma aula disponível neste módulo.\', \'aviso\');
  }
} else {
  mostrarToast(\'Curso sem módulos cadastrados.\', \'aviso\');
}';

// New block
$new = 'if (modulares && modulares.length > 0) {
    const primeiroModulo = modulares[0];
    const aulasPrimeiroModulo = aulasPorModulo[primeiroModulo.id];
    if (aulasPrimeiroModulo && aulasPrimeiroModulo.length > 0) {
      const primeiraAula = aulasPrimeiroModulo[0];
      if (!primeiraAula || !primeiraAula.id) {
        mostrarToast(\'Nenhuma aula disponível neste curso.\', \'aviso\');
        return;
      }
      window.location.href = `sala-de-aula.html?curso=${cursoId}&aula=${primeiraAula.id}`;
    } else {
      mostrarToast(\'Nenhuma aula disponível neste módulo.\', \'aviso\');
    }
  } else {
    mostrarToast(\'Curso sem módulos cadastrados.\', \'aviso\');
  }';

if (strpos($content, $old) !== false) {
    $content = str_replace($old, $new, $content);
    file_put_contents($file, $content);
    echo "CORRECAO APLICADA COM SUCESSO!\n";
} else {
    echo "Texto antigo nao encontrado.\n";
    // Debug: show what's around lines 366-381
    $lines = explode("\\n", $content);
    for ($i = 365; $i <= 382; $i++) {
        echo ($i+1) . ": " . substr($lines[$i] ?? 'N/A', 0, 120) . "\n";
    }
}
?>