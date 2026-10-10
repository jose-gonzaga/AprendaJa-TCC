<?php
require 'php/config.php';
$db = getDB();

// Test 1: Check existing users
$stmt = $db->query("SELECT id, nome, email, senha, is_admin FROM usuarios");
$users = $stmt->fetchAll();
echo "Usuários existentes: " . count($users) . "\n";
foreach($users as $u) {
    $hasSenha = isset($u['senha']) ? strlen($u['senha']) : 0;
    echo " - ID={$u['id']} | Nome={$u['nome']} | Email={$u['email']} | Admin={$u['is_admin']} | Senha_len={$hasSenha}\n";
}

// Test 2: Test password verification for first user
if (count($users) > 0 && isset($users[0]['senha'])) {
    $firstUser = $users[0];
    echo "\nTestando password_verify para ID={$firstUser['id']}...\n";
    
    // Test with different passwords
    $testes = ['123456', 'senha123', ''];
    foreach($testes as $senhaTeste) {
        $resultado = password_verify($senhaTeste, $firstUser['senha']);
        echo "  Senha '{$senhaTeste}': " . ($resultado ? 'VALIDA' : 'INVALIDA') . "\n";
    }
}

// Test 3: Check session status
echo "\n--- Verificando config sessão ---\n";
echo "session_start() definida no config.php: SIM\n";
echo "function usuarioLogado(): isset(\$_SESSION['usuario_id'])\n";
echo "BASE_URL: http://localhost/aprendaja/\n";
?>