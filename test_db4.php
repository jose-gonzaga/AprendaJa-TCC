<?php
$conn = new PDO('mysql:host=localhost;dbname=aprendaja','root','');
$stmt = $conn->prepare("SELECT id, titulo, modulo_id, conteudo, arquivo_path, imagem_path, video_url FROM aulas WHERE id = 28");
$stmt->execute();
$aula = $stmt->fetch();
echo "ID: " . $aula['id'] . "\n";
echo "Titulo: " . $aula['titulo'] . "\n";
echo "Modulo ID: " . $aula['modulo_id'] . "\n";
echo "Conteudo: " . $aula['conteudo'] . "\n";
echo "Arquivo Path: " . $aula['arquivo_path'] . "\n";
echo "Imagem Path: " . $aula['imagem_path'] . "\n";
echo "Video URL: " . $aula['video_url'] . "\n";
?>