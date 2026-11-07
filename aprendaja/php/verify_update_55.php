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
    
    // Step 1: Verify lesson 55 exists
    $stmt = $pdo->prepare("SELECT id, titulo, video_url, imagem_path FROM aulas WHERE id = 55");
    $stmt->execute();
    $row = $stmt->fetch();
    
    if ($row) {
        echo "VERIFICACAO: Aula ID 55 existe\n";
        echo "Titulo: " . $row['titulo'] . "\n";
        echo "Imagem anterior: " . $row['imagem_path'] . "\n";
    } else {
        echo "ERRO: Aula ID 55 nao encontrada!\n";
        exit(1);
    }
    
    // Step 2: Execute the UPDATE
    $stmt = $pdo->prepare("UPDATE aulas SET imagem_path = 'excel.png' WHERE id = 55");
    $result = $stmt->execute();
    
    // Step 3: Check affected rows
    $affected = $stmt->rowCount();
    echo "UPDATE executado. Linhas afetadas: $affected\n";
    
    // Step 4: Verify the update
    $stmt = $pdo->prepare("SELECT imagem_path FROM aulas WHERE id = 55");
    $stmt->execute();
    $updatedRow = $stmt->fetch();
    
    if ($updatedRow && $updatedRow['imagem_path'] === 'excel.png') {
        echo "SUCESSO: imagem_path agora e 'excel.png'\n";
    } else {
        echo "ERRO: imagem_path nao foi atualizado corretamente\n";
        exit(1);
    }
    
    echo "Todas as verificacoes passaram.\n";
    
} catch (PDOException $e) {
    echo "Erro de conexao: " . $e->getMessage() . "\n";
    exit(1);
}