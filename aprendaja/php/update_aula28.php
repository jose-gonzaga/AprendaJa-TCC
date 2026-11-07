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
    
    // Update imagem_path for lesson 28
    $stmt = $pdo->prepare("UPDATE aulas SET imagem_path = '../img/whatsapp_intro_aprendaja.png' WHERE id = 28");
    $result = $stmt->execute();
    
    $affected = $stmt->rowCount();
    echo "Update da aula 28: $affected linha(s) afetada(s)\n";
    
    // Verify
    $stmt = $pdo->prepare("SELECT imagem_path FROM aulas WHERE id = 28");
    $stmt->execute();
    $row = $stmt->fetch();
    echo "Novo imagem_path: '{$row['imagem_path']}'\n";
    
    if ($row['imagem_path'] === '../img/whatsapp_intro_aprendaja.png') {
        echo "SUCESSO: Caminho da imagem da aula 28 corrigido!\n";
    } else {
        echo "ERRO: Caminho não foi atualizado!\n";
    }
    
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage() . "\n";
}