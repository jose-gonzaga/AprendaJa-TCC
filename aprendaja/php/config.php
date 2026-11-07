<?php
// =============================================
// CONFIGURAÇÃO DO BANCO DE DADOS
// Arquivo: php/config.php
// =============================================

define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('DB_NAME') ?: 'AprendaJaDB');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

define('BASE_URL', 'http://localhost/aprendaja/');
define('SITE_NAME', 'Aprenda Já');

// Conexão PDO
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die(json_encode(['erro' => 'Erro de conexão com o banco de dados: ' . $e->getMessage()]));
        }
    }
    return $pdo;
}

// Iniciar sessão com configurações de cookie seguras
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
ini_set('session.cookie_httponly', true);
ini_set('session.use_strict_mode', true);
session_start();

// Verificar se usuário está logado
function usuarioLogado() {
    return isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id']);
}

// Redirecionar se não estiver logado
function requireLogin() {
    if (!usuarioLogado()) {
        header('Location: ' . BASE_URL . 'html/login.html');
        exit;
    }
}

// Dados do usuário logado
function getUsuarioLogado() {
    if (!usuarioLogado()) return null;
    $db = getDB();
    $stmt = $db->prepare("SELECT id, nome, email, foto_perfil, is_admin FROM usuarios WHERE id = ?");
    $stmt->execute([$_SESSION['usuario_id']]);
    return $stmt->fetch();
}

// Verificar se usuário é administrador
function usuarioEhAdmin() {
    return usuarioLogado() && isset($_SESSION['usuario_is_admin']) && $_SESSION['usuario_is_admin'] == 1;
}

// Requerer perfil de administrador
function requireAdmin() {
    if (!usuarioEhAdmin()) {
        header('Location: ' . BASE_URL . '/');
        exit;
    }
}

// =============================================
// CSRF PROTECTION
// =============================================

// Gerar/obter token CSRF para a sessão atual
function getCsrfToken() {
    global $session_usuario_id;
    if (!usuarioLogado()) return null;
    
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Validar token CSRF
function validateCsrfToken($token) {
    global $session_usuario_id;
    if (!usuarioLogado()) return false;
    if (empty($token) || empty($_SESSION['csrf_token'])) return false;
    return hash_equals($_SESSION['csrf_token'], $token);
}

// Middleware para endpoints que alteram estado (POST/PUT/DELETE)
function requireCsrf() {
    if (!usuarioLogado()) return false;
    
    // Obter token do header ou body
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? '';
    
    if (!validateCsrfToken($token)) {
        header('Content-Type: application/json');
        http_response_code(403);
        echo json_encode(['sucesso' => false, 'mensagem' => 'Token CSRF inválido.']);
        exit;
    }
    return true;
}

// Rate limiting para login
function checkLoginRateLimit($email) {
    $key = 'login_attempts_' . md5(strtolower($email));
    $now = time();
    
    if (!isset($_SESSION[$key])) {
        $_SESSION[$key] = ['count' => 0, 'first_attempt' => $now];
    }
    
    $attempts = $_SESSION[$key];
    
    // Reset se passou mais de 15 minutos
    if ($now - $attempts['first_attempt'] > 900) {
        $_SESSION[$key] = ['count' => 0, 'first_attempt' => $now];
        $attempts = $_SESSION[$key];
    }
    
    // Máximo 5 tentativas por 15 minutos
    if ($attempts['count'] >= 5) {
        $waitTime = 900 - ($now - $attempts['first_attempt']);
        return ['allowed' => false, 'wait' => $waitTime];
    }
    
    return ['allowed' => true];
}

function recordLoginAttempt($email, $success) {
    $key = 'login_attempts_' . md5(strtolower($email));
    if (isset($_SESSION[$key])) {
        if ($success) {
            unset($_SESSION[$key]); // Reset on success
        } else {
            $_SESSION[$key]['count']++;
        }
    }
}
?>