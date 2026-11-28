<?php
$conn = new PDO('mysql:host=localhost;dbname=aprendaja','root','');
$stmt = $conn->query("SELECT id, titulo, modulo_id, conteudo, arquivo_path, imagem_path, video_url FROM aulas ORDER BY id");
while ($aula = $stmt->fetch()) {
    $hasImg = stripos($aula['conteudo'], '<img') !== false;
    $hasWord = stripos($aula['conteudo'], 'word') !== false || stripos($aula['conteudo'], 'Word') !== false;
    $hasWhatsApp = stripos($aula['conteudo'], 'whatsapp') !== false;
    echo "Aula ID: " . $aula['id'] . " - Titulo: " . $aula['titulo'] . "\n";
    echo "  Has img tag: " . ($hasImg ? "YES" : "NO") . "\n";
    echo "  Has word/Word: " . ($hasWord ? "YES" : "NO") . "\n";
    echo "  Has whatsapp: " . ($hasWhatsApp ? "YES" : "NO") . "\n";
    echo "  Conteudo (first 80): " . substr($aula['conteudo'], 0, 80) . "...\n";
    echo "  Imagem Path: " . $aula['imagem_path'] . "\n";
    echo "\n";
}
?>