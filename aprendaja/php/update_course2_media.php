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
    
    // Update lesson 28: WhatsApp - Introdução
    $stmt = $pdo->prepare("UPDATE aulas SET video_url = ?, imagem_path = ? WHERE id = 28");
    $result = $stmt->execute([
        'https://www.youtube.com/watch?v=kQw_T3wUA',
        '../img/whatsapp_intro.png'
    ]);
    $affected28 = $stmt->rowCount();
    echo "Atualização ID 28: " . $affected28 . " linha(s) afetada(s)\n";
    
    // Update lesson 35: Backup
    $stmt = $pdo->prepare("UPDATE aulas SET video_url = ?, imagem_path = ? WHERE id = 35");
    $result = $stmt->execute([
        'https://www.youtube.com/watch?v=example_backup_whatsApp',
        '../img/backup_whatsApp.png'
    ]);
    $affected35 = $stmt->rowCount();
    echo "Atualização ID 35: " . $affected35 . " linha(s) afetada(s)\n";
    
    // Verify both updates
    echo "\nVerificando atualizações:\n";
    
    // Check ID 28
    $stmt = $pdo->prepare("SELECT id, titulo, video_url, imagem_path FROM aulas WHERE id = 28");
    $stmt->execute();
    $row28 = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "ID 28 - Título: " . $row28['titulo'] . "\n";
    echo "ID 28 - Vídeo: " . $row28['video_url'] . "\n";
    echo "ID 28 - Imagem: " . $row28['imagem_path'] . "\n";
    
    // Check ID 35
    $stmt = $pdo->prepare("SELECT id, titulo, video_url, imagem_path FROM aulas WHERE id = 35");
    $stmt->execute();
    $row35 = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "ID 35 - Título: " . $row35['titulo'] . "\n";
    echo "ID 35 - Vídeo: " . $row35['video_url'] . "\n";
    echo "ID 35 - Imagem: " . $row35['imagem_path'] . "\n";
    
    echo "\nTotal de atualizações: " . ($affected28 + $affected35) . " linhas\n";
    echo "Ambas atualizadas com sucesso!\n";
    
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage() . "\n";
}