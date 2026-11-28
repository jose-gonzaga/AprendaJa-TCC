<?php
// Fix UTF-8 encoding issue in aula_conteudo field
// Converts problematic characters to HTML entities for browser compatibility
$pdo = new PDO("mysql:host=127.0.0.1;dbname=AprendaJaDB;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $pdo->query("SELECT id, titulo, conteudo FROM aulas ORDER BY id");
$lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);

$updated = 0;
foreach ($lessons as $lesson) {
    $id = $lesson['id'];
    $conteudo = $lesson['conteudo'];
    $titulo = $lesson['titulo'];
    
    // Check if conteudo contains question marks (mojibake indicator)
    if (strpos($conteudo, '?') !== false) {
        // Replace with version using HTML entities for acentos
        // This ensures browser displays correctly regardless of encoding
        $novo_conteudo = preg_replace(
            '/[áàãâ]/', '&atilde;', $conteudo
        );
        $novo_conteudo = preg_replace('/[ÁÀÃÂ]/', '&Aacute;', $novo_conteudo);
        $novo_conteudo = preg_replace('/[çÇ]/', '&ccedil;', $novo_conteudo);
        $novo_conteudo = preg_replace('/[éèêë]/', '&eacute;', $novo_conteudo);
        $novo_conteudo = preg_replace('/[ÉÈÊË]/', '&Eacute;', $novo_conteudo);
        $novo_conteudo = preg_replace('/[íìîï]/', '&iacute;', $novo_conteudo);
        $novo_conteudo = preg_replace('/[ÍÌÎÏ]/', '&Iacute;', $novo_conteudo);
        $novo_conteudo = preg_replace('/[óòôõ]/', '&otilde;', $novo_conteudo);
        $novo_conteudo = preg_replace('/[ÓÒÔÕ]/', '&Oacute;', $novo_conteudo);
        $novo_conteudo = preg_replace('/[úùûü]/', '&uacute;', $novo_conteudo);
        $novo_conteudo = preg_replace('/[ÚÙÛÜ]/', '&Uacute;', $novo_conteudo);
        
        if ($novo_conteudo !== $conteudo) {
            $pdo->prepare("UPDATE aulas SET conteudo = ? WHERE id = ?")
                ->execute([$novo_conteudo, $id]);
            $updated++;
            echo "Atualizada lição $id\n";
        }
    }
}

echo "\nTotal de lições atualizadas: $updated\n";
?>