<?php
$file = 'C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html';
$lines = file($file);

// Lines 366-381 (1-indexed) = indices 365-380 (0-indexed)
// We need to replace lines 366 through 381

$old_start = 365; // 0-indexed, line 366
$old_end = 382;   // 0-indexed, line 382 (exclusive)

$new_lines = [
    "if (modulares && modulares.length > 0) {\n",
    "    const primeiroModulo = modulares[0];\n",
    "    const aulasPrimeiroModulo = aulasPorModulo[primeiroModulo.id];\n",
    "    if (aulasPrimeiroModulo && aulasPrimeiroModulo.length > 0) {\n",
    "      const primeiraAula = aulasPrimeiroModulo[0];\n",
    "      if (!primeiraAula || !primeiraAula.id) {\n",
    "        mostrarToast('Nenhuma aula disponível neste curso.', 'aviso');\n",
    "        return;\n",
    "      }\n",
    "      window.location.href = 'sala-de-aula.html?curso=' + cursoId + '&aula=' + primeiraAula.id;\n",
    "    } else {\n",
    "      mostrarToast('Nenhuma aula disponível neste módulo.', 'aviso');\n",
    "    }\n",
    "  } else {\n",
    "    mostrarToast('Curso sem módulos cadastrados.', 'aviso');\n",
    "  }\n",
];

// Replace lines
array_splice($lines, $old_start, $old_end - $old_start, $new_lines);

file_put_contents($file, $lines);
echo "Correcao aplicada com sucesso!\n";
echo "Linhas substituídas: " . ($old_end - $old_start) . " antigas, " . count($new_lines) . " novas\n";
?>