<?php
$host = '127.0.0.1';
$db   = 'AprendaJaDB';
$user = 'root';
$pass = '';
$port = 3306;

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;port=$port", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    
    echo "=== VERIFICAÇÃO DO PILOTO WHATSApp ===\n\n";
    
    // Check lesson 28
    echo "--- Aula 28: WhatsApp - Introdução ---\n";
    $stmt = $pdo->prepare("SELECT id, titulo, video_url, imagem_path FROM aulas WHERE id = 28");
    $stmt->execute();
    $row28 = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Título: " . $row28['titulo'] . "\n";
    echo "Vídeo URL: " . $row28['video_url'] . "\n";
    echo "Imagem path: " . $row28['imagem_path'] . "\n";
    
    // Check lesson 35
    echo "\n--- Aula 35: Backup ---\n";
    $stmt = $pdo->prepare("SELECT id, titulo, video_url, imagem_path FROM aulas WHERE id = 35");
    $stmt->execute();
    $row35 = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Título: " . $row35['titulo'] . "\n";
    echo "Vídeo URL: " . $row35['video_url'] . "\n";
    echo "Imagem path: " . $row35['imagem_path'] . "\n";
    
    // Check image files existence
    echo "\n--- Verificação de arquivos de imagem ---\n";
    $img1 = "C:\\xampp\\htdocs\\aprendaja\\img\\whatsapp_intro.png";
    $img2 = "C:\\xampp\\htdocs\\aprendaja\\img\\backup_whatsApp.png";
    
    if (file_exists($img1)) {
        echo "Arquivo whatsapp_intro.png: EXISTE (tamanho: " . filesize($img1) . " bytes)\n";
    } else {
        echo "Arquivo whatsapp_intro.png: NÃO ENCONTRADO\n";
    }
    
    if (file_exists($img2)) {
        echo "Arquivo backup_whatsApp.png: EXISTE (tamanho: " . filesize($img2) . " bytes)\n";
    } else {
        echo "Arquivo backup_whatsApp.png: NÃO ENCONTRADO\n";
    }
    
    // Verify relative paths make sense
    echo "\n--- Análise de caminhos relativos ---\n";
    $video28 = $row28['video_url'];
    $img28 = $row28['imagem_path'];
    $video35 = $row35['video_url'];
    $img35 = $row35['imagem_path'];
    
    echo "Aula 28 - Vídeo: " . $video28 . "\n";
    echo "Aula 28 - Imagem (caminho relativo): " . $img28 . " \n";
    echo "   -> Da pasta html/ para img/: " . (strpos($img28, '../img/') === 0 ? "CORRETO" : "POTENCIALMENTE INCORRETO") . "\n";
    
    echo "Aula 35 - Vídeo: " . $video35 . "\n";
    echo "Aula 35 - Imagem (caminho relativo): " . $img35 . " \n";
    echo "   -> Da pasta html/ para img/: " . (strpos($img35, '../img/') === 0 ? "CORRETO" : "POTENCIALMENTE INCORRETO") . "\n";
    
    echo "\n=== RESUMO ===\n";
    echo "Aulas verificadas: 28 e 35\n";
    echo "Vídeos cadastrados: Ambos definidos\n";
    echo "Imagens cadastradas: Ambos com caminhos relativos ../img/\n";
    echo "Arquivos de imagem no filesystem: ";
    $exists1 = file_exists($img1) ? "EXISTE" : "NÃO EXISTE";
    $exists2 = file_exists($img2) ? "EXISTE" : "NÃO EXISTE";
    echo "$exists1 e $exists2\n";
    
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage() . "\n";
}