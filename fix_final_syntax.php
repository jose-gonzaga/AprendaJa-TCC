<?php
$file = 'C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html';
$content = file_get_contents($file);

// Find the problematic area: line 382 has `});` but comecarCurso() is never closed
// We need to add `}` after line 382 to close comecarCurso()

$old = "});\n\n </script></body></html>";
$new = "});\n}\n\n </script></body></html>";

if (strpos($content, $old) !== false) {
    $content = str_replace($old, $new, $content);
    file_put_contents($file, $content);
    echo "CORRECAO APLICADA: chave } adicionada para fechar comecarCurso()\n";
} else {
    echo "Pattern nao encontrado. Procurando alternativas...\n";
    // Try with just );
    if (strpos($content, "});\n</script>") !== false) {
        $content = str_replace("});\n</script>", "});\n}\n</script>", $content);
        file_put_contents($file, $content);
        echo "CORRECAO APLICADA (variante): chave } adicionada\n";
    } else {
        echo "Nao foi possível aplicar a correção automaticamente.\n";
        // Show the end of file
        $pos = strrpos($content, "comecarCurso");
        if ($pos !== false) {
            echo "Conteudo apos comecarCurso:\n";
            echo substr($content, $pos) . "\n";
        }
    }
}
?>