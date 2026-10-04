<?php
require 'php/config.php';
session_start();
$db = getDB();

// ===== TEST LOGIN =====
echo "=== TESTE LOGIN ===\n";

// Simular login do usuário Maria Silva (ID=1)
$email = 'maria@exemplo.com';
$senha = '123456';

$stmt = $db->prepare("SELECT id, nome, senha, is_admin FROM usuarios WHERE email = ?");
$stmt->execute([$email]);
$usuario = $stmt->fetch();

if ($usuario && password_verify($senha, $usuario['senha'])) {
    echo "Login SUCESSO!\n";
    echo "ID: {$usuario['id']}, Nome: {$usuario['nome']}, Admin: " . ($usuario['is_admin'] ? 'SIM' : 'NAO') . "\n";
    
    // Set session variables (como o auth.php faz)
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];
    $_SESSION['usuario_is_admin'] = (int)$usuario['is_admin'];
    
    // Test verificar endpoint
    echo "\n--- Testando session status ---\n";
    echo "usuarioLogado(): " . (isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id']) ? 'TRUE' : 'FALSE') . "\n";
    
    // Test logout
    echo "\n--- Testando LOGOUT ---\n";
    session_destroy();
    echo "Sessão destruída. usuarioLogado() após destroy: " . (isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id']) ? 'TRUE' : 'FALSE') . "\n";
    
    // Redirect would happen to index.html
    echo "Redirect para: index.html\n";
} else {
    echo "Login FALHOU!\n";
    if (!$usuario) {
        echo "Usuário não encontrado.\n";
    } else {
        echo "Senha incorreta.\n";
    }
}

// Test with non-existent user
echo "\n--- Testando login com usuário inexistente ---\n";
$stmt2 = $db->prepare("SELECT id, nome, senha, is_admin FROM usuarios WHERE email = 'naoexiste@exemplo.com'");
$stmt2->execute();
$user2 = $stmt2->fetch();
if (!$user2) {
    echo "Corretamente: usuário inexistente retornaria erro 'E-mail ou senha incorretos'\n";
}
?>