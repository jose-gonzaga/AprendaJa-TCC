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
    
    // Update imagem_path for lesson 55 to include relative path
    $stmt = $pdo->prepare("UPDATE aulas SET imagem_path = '../img/excel.png' WHERE id = 55");
    $result = $stmt->execute();
    
    $affected = $stmt->rowCount();
    echo "UPDATE executado. Linhas afetadas: $affected\n";
    
    // Verify
    $stmt = $pdo->prepare("SELECT imagem_path FROM aulas WHERE id = 55");
    $stmt->execute();
    $row = $stmt->fetch();
    echo "Novo imagem_path: '{$row['imagem_path']}'\n";
    
    if ($row['imagem_path'] === '../img/excel.png') {
        echo "SUCESSO: Caminho da imagem corrigido!\n";
    } else {
        echo "ERRO: Caminho não foi atualizado!\n";
    }
    
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage() . "\n";
}