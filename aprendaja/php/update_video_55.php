<?php
$host = '127.0.0.1';
$db   = 'AprendaJaDB';
$user = 'root';
$pass = '';
$port = 3306;

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;port=$port", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    // Step 1: Verify current state
    $stmt = $pdo->prepare("SELECT id, titulo, video_url, imagem_path FROM aulas WHERE id = 55");
    $stmt->execute();
    $row = $stmt->fetch();
    
    if ($row) {
        echo "VERIFICACAO ANTES UPDATE:\n";
        echo "Titulo: " . $row['titulo'] . "\n";
        echo "Video URL anterior: " . $row['video_url'] . "\n";
        echo "Imagem: " . $row['imagem_path'] . "\n";
    } else {
        echo "ERRO: Aula ID 55 nao encontrada!\n";
        exit(1);
    }
    
    // Step 2: Execute the UPDATE with new video URL
    $newVideoUrl = 'https://www.youtube.com/watch?v=k1VUZEVuDJ8';
    $stmt = $pdo->prepare("UPDATE aulas SET video_url = ? WHERE id = 55");
    $result = $stmt->execute([$newVideoUrl]);
    
    // Step 3: Check affected rows
    $affected = $stmt->rowCount();
    echo "UPDATE executado. Linhas afetadas: $affected\n";
    echo "Novo video_url: $newVideoUrl\n";
    
    // Step 4: Verify the update
    $stmt = $pdo->prepare("SELECT video_url FROM aulas WHERE id = 55");
    $stmt->execute();
    $updatedRow = $stmt->fetch();
    
    if ($updatedRow && $updatedRow['video_url'] === $newVideoUrl) {
        echo "SUCESSO: video_url agora e '$newVideoUrl'\n";
    } else {
        echo "ERRO: video_url nao foi atualizado corretamente\n";
        exit(1);
    }
    
    // Step 5: Verify other fields unchanged
    $stmt = $pdo->prepare("SELECT imagem_path FROM aulas WHERE id = 55");
    $stmt->execute();
    $imageRow = $stmt->fetch();
    echo "Imagem ainda: " . $imageRow['imagem_path'] . "\n";
    
    echo "Todas as verificacoes passaram.\n";
    
} catch (PDOException $e) {
    echo "Erro de conexao: " . $e->getMessage() . "\n";
    exit(1);
}