<?php
require_once __DIR__ . '/php/config.php';
$db = getDB();

// Test 1: Verify login still works for user 1 after password reset (we just changed it to 'nova_senha_123')
echo "=== Teste 1: Login com nova senha ===\n";
$stmt = $db->prepare("SELECT id, nome, senha, is_admin FROM usuarios WHERE email = ?");
$stmt->execute(['teste@aprendaja.com']);
$user = $stmt->fetch();
if ($user) {
    $success = password_verify('nova_senha_123', $user['senha']);
    echo "password_verify 'nova_senha_123': " . ($success ? "true" : "false") . "\n";
    if ($success) {
        $_SESSION["usuario_id"] = $user["id"];
        $_SESSION["usuario_nome"] = $user["nome"];
        $_SESSION["usuario_is_admin"] = (int)$user["is_admin"];
        echo "Login session set: usuario_id=" . $_SESSION["usuario_id"] . ", nome=" . $_SESSION["usuario_nome"] . "\n";
    }
}

// Test 2: Verify cadastro still works
echo "\n=== Teste 2: Cadastro de novo usuário ===\n";
$nome = 'Usuario Teste Cadastro';
$email = 'testeelementario@login.com';
$senha = 'senha456';
$data_nascimento = null;
$telefone = '';

// Check if email already exists
$stmt = $db->prepare("SELECT id FROM usuarios WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    echo "Email already exists\n";
} else {
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT INTO usuarios (nome, email, senha, data_nascimento, telefone) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nome, $email, $senhaHash, $data_nascimento, $telefone]);
    $id = $db->lastInsertId();
    echo "User registered with ID: $id\n";
    
    // Verify login with new user
    $stmt2 = $db->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
    $stmt2->execute([$email]);
    $user2 = $stmt2->fetch();
    $success = password_verify($senha, $user2['senha']);
    echo "password_verify with new user: " . ($success ? "true" : "false") . "\n";
    echo "New user login would: " . ($success ? "SUCCEED" : "FAIL") . "\n";
}

// Test 3: Verify password recovery flow for new user
echo "\n=== Teste 3: Recuperar senha para novo usuário ===\n";
$stmt = $db->prepare("INSERT INTO password_resets (email, token) VALUES (?, ?)");
$token = bin2hex(random_bytes(32));
$stmt->execute([$email, $token]);
echo "Token stored for new user\n";

// Verify the token can be used (simulating reset)
$stmt = $db->prepare("SELECT COUNT(*) as count FROM password_resets WHERE email = ? AND token = ?");
$stmt->execute([$email, $token]);
$row = $stmt->fetch();
echo "Token valid in DB: " . ($row['count'] > 0 ? "yes" : "no") . " (count: " . $row['count'] . ")\n";
?>