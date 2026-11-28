<?php
$conn = new PDO('mysql:host=localhost;dbname=aprendaja','root','');
// Get aulas for curso 2 (modulos 5 and 6)
$stmt = $conn->query("SELECT id, titulo, modulo_id, conteudo, arquivo_path, imagem_path, video_url FROM aulas WHERE modulo_id IN (5,6) ORDER BY modulo_id, ordem");
while ($aula = $stmt->fetch()) {
    echo "Aula ID: " . $aula['id'] . " - Titulo: " . $aula['titulo'] . "\n";
    echo "  Modulo ID: " . $aula['modulo_id'] . "\n";
    echo "  Conteudo: " . substr($aula['conteudo'], 0, 100) . "...\n";
    echo "  Arquivo Path: " . $aula['arquivo_path'] . "\n";
    echo "  Imagem Path: " . $aula['imagem_path'] . "\n";
    echo "  Video URL: " . $aula['video_url'] . "\n";
    echo "\n";
}
?>