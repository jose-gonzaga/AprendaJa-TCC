<?php

require_once __DIR__ . '/config.php';
sendNoCacheHeaders();

header('Content-Type: application/json; charset=utf-8');

$acao = $_POST['acao'] ?? $_GET['acao'] ?? '';

switch ($acao) {

    case 'cadastrar':
        validarCsrf();
        $nome  = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $data_nascimento = $_POST['data_nascimento'] ?? $_POST['nascimento'] ?? null;
        if ($data_nascimento === '') $data_nascimento = null;
        $telefone = trim($_POST['telefone'] ?? '');

        if (empty($nome) || empty($email) || empty($senha)) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha todos os campos obrigatórios.']);
            exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'E-mail inválido.']);
            exit;
        }
        if (strlen($senha) < 6) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'A senha deve ter pelo menos 6 caracteres.']);
            exit;
        }

        $db = getDB();
        $stmt = $db->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Este e-mail já está cadastrado.']);
            exit;
        }

        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO usuarios (nome, email, senha, data_nascimento, telefone) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nome, $email, $senhaHash, $data_nascimento ?: null, $telefone ?: null]);
        $id = $db->lastInsertId();

        $_SESSION['usuario_id'] = $id;
        $_SESSION['usuario_nome'] = $nome;
        $_SESSION['usuario_is_admin'] = 0;
        session_write_close();

        echo json_encode(['sucesso' => true, 'mensagem' => 'Cadastro realizado com sucesso!', 'nome' => $nome]);
        break;

    case 'login':
        validarCsrf();
        $email = trim($_POST['email'] ?? '');
        $rateLimit = checkLoginRateLimit($email);
        if (!$rateLimit['allowed']) {
            $waitMin = ceil($rateLimit['wait'] / 60);
            echo json_encode(['sucesso' => false, 'mensagem' => "Muitas tentativas. Aguarde {$waitMin} minutos."]);
            exit;
        }

        $senha = $_POST['senha'] ?? '';

        if (empty($email) || empty($senha)) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha e-mail e senha.']);
            exit;
        }

        $db = getDB();
        $stmt = $db->prepare("SELECT id, nome, senha, is_admin FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        $success = false;
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_is_admin'] = (int)$usuario['is_admin'];
            $success = true;
        }

        recordLoginAttempt($email, $success);
        session_write_close();

        if ($success) {
            echo json_encode(['sucesso' => true, 'mensagem' => 'Login realizado!', 'nome' => $usuario['nome'], 'is_admin' => (int)$usuario['is_admin']]);
        } else {
            echo json_encode(['sucesso' => false, 'mensagem' => 'E-mail ou senha incorretos.']);
        }
        break;

    case 'logout':
        validarCsrf();
        // Limpar apenas as variáveis de sessão de autenticação, não destruir a sessão inteira
unset($_SESSION['usuario_id']);
unset($_SESSION['usuario_nome']);
unset($_SESSION['usuario_is_admin']);
        echo json_encode(['sucesso' => true]);
        break;

    case 'verificar':
        if (usuarioLogado()) {
            $usuario = getUsuarioLogado();
            echo json_encode(['logado' => true, 'usuario' => $usuario]);
        } else {
            echo json_encode(['logado' => false]);
        }
        break;

    case 'recuperar_senha':
        validarCsrf();
        $email = trim($_POST['email'] ?? '');
        $emailHash = md5(strtolower(trim($email)));
        $tmpDir = sys_get_temp_dir();
        $limitFile = $tmpDir . 'recover_' . $emailHash . '.txt';
        $maxAttempts = 3;
        $windowMin = 10;

        if (file_exists($limitFile)) {
            $content = file_get_contents($limitFile);
            $lastAttempt = isset($content) ? (int)$content : 0;
            $now = time();
            if ($now - $lastAttempt < $windowMin * 60) {
                $attempts = isset($content) ? explode('|', $content) : [];
                $count = count($attempts);
                if ($count >= $maxAttempts) {
                    $waitSec = ($windowMin * 60) - ($now - $lastAttempt);
                    echo json_encode(['sucesso' => false, 'mensagem' => "Aguardar {$waitSec} segundos antes de tentar novamente."]);
                    exit;
                }
            }
        }
        file_put_contents($limitFile, time());

        if (empty($email)) {
            echo json_encode(['sucesso' => true, 'mensagem' => 'Se o e-mail estiver cadastrado, as instruções para recuperação estarão disponíveis.']);
            exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['sucesso' => true, 'mensagem' => 'Se o e-mail estiver cadastrado, as instruções para recuperação estarão disponíveis.']);
            exit;
        }
        $db = getDB();
        $stmt = $db->prepare("SELECT id, nome FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        $token = bin2hex(random_bytes(32));
        if ($usuario) {
            $stmt = $db->prepare("DELETE FROM password_resets WHERE email = ?");
            $stmt->execute([$email]);
            $stmt = $db->prepare("INSERT INTO password_resets (email, token) VALUES (?, ?)");
            $stmt->execute([$email, $token]);
            $resetUrl = BASE_URL . 'html/reset_senha.html?email=' . urlencode($email) . '&token=' . $token;
            echo json_encode(['sucesso' => true, 'mensagem' => 'Se o e-mail estiver cadastrado, as instruções para recuperação estarão disponíveis.', 'resetUrl' => $resetUrl]);
        } else {
            echo json_encode(['sucesso' => true, 'mensagem' => 'Se o e-mail estiver cadastrado, as instruções para recuperação estarão disponíveis.']);
        }
        break;

    case 'resetar_senha':
        validarCsrf();
        $token = $_POST['token'] ?? '';
        $nova_senha = $_POST['nova_senha'] ?? '';
        if (empty($token) || empty($nova_senha)) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Token e nova senha são obrigatórios.']);
            exit;
        }
        if (strlen($nova_senha) < 6) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'A senha deve ter pelo menos 6 caracteres.']);
            exit;
        }
        $db = getDB();
        $stmt = $db->prepare("SELECT email FROM password_resets WHERE token = ? AND created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)");
        $stmt->execute([$token]);
        $reset = $stmt->fetch();
        if (!$reset) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Token inválido ou expirado.']);
            exit;
        }
        $email = $reset['email'];
        $stmt = $db->prepare("UPDATE usuarios SET senha = ? WHERE email = ?");
        $nova_senhaHash = password_hash($nova_senha, PASSWORD_DEFAULT);
        $stmt->execute([$nova_senhaHash, $email]);
        $stmt = $db->prepare("DELETE FROM password_resets WHERE email = ?");
        $stmt->execute([$email]);
        $stmt = $db->prepare("SELECT id, nome, is_admin FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user) {
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nome'] = $user['nome'];
            $_SESSION['usuario_is_admin'] = (int)$user['is_admin'];
            if (function_exists('session_write_close')) {
                session_write_close();
            }
        }
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Senha redefinida com sucesso!',
            'nome' => $user['nome'] ?? '',
            'is_admin' => isset($user['is_admin']) ? (int)$user['is_admin'] : 0
        ]);
        break;

    default:
        echo json_encode(['erro' => 'Ação inválida.']);
}
?>
