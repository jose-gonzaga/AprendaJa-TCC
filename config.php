<?php
/**
 * Configuração do AprendaJá
 * XAMPP padrão: usuário root sem senha, banco AprendaJaDB
 */

if (session_status() === PHP_SESSION_NONE) {
    $sessionSecure = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] === '443';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $sessionSecure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'AprendaJaDB');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('BASE_URL', 'http://localhost/aprendaja/');
define('SITE_NAME', 'AprendaJá');

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'sucesso' => false,
                'mensagem' => 'Erro de conexão com o banco de dados. Verifique se o MySQL está ativo e se o banco AprendaJaDB foi importado.'
            ]);
            exit;
        }
    }
    return $pdo;
}

function usuarioLogado() {
    return !empty($_SESSION['usuario_id']);
}

function usuarioId() {
    return isset($_SESSION['usuario_id']) ? (int)$_SESSION['usuario_id'] : 0;
}

function usuarioEhAdmin() {
    return !empty($_SESSION['usuario_is_admin']);
}

function exigirLogin() {
    if (!usuarioLogado()) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Faça login para continuar.']);
        exit;
    }
}

function exigirAdmin() {
    exigirLogin();
    if (!usuarioEhAdmin()) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado. Apenas administradores.']);
        exit;
    }
}

function getCsrfTokenValue() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validarCsrf() {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if ($token === '' || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        echo json_encode(['sucesso' => false, 'mensagem' => 'Token CSRF inválido.']);
        exit;
    }
    return true;
}

/**
 * Rate limit simples de login (por e-mail + IP)
 */
function checkLoginRateLimit($email) {
    $key = 'login_attempts_' . md5(strtolower($email) . '_' . ($_SERVER['REMOTE_ADDR'] ?? ''));
    if (!isset($_SESSION[$key])) {
        $_SESSION[$key] = ['count' => 0, 'first' => time()];
    }
    $data = &$_SESSION[$key];
    // reseta após 15 minutos
    if (time() - $data['first'] > 900) {
        $data = ['count' => 0, 'first' => time()];
    }
    if ($data['count'] >= 8) {
        $wait = 900 - (time() - $data['first']);
        return ['allowed' => false, 'wait' => max(0, $wait)];
    }
    $data['count']++;
    return ['allowed' => true, 'wait' => 0];
}

function getUsuarioLogado() {
    if (!usuarioLogado()) {
        return null;
    }
    static $usuario = null;
    if ($usuario !== null) {
        return $usuario;
    }
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT id, nome, email, foto_perfil, is_admin FROM usuarios WHERE id = ?");
        $stmt->execute([usuarioId()]);
        $usuario = $stmt->fetch() ?: null;
    } catch (Exception $e) {
        $usuario = null;
    }
    return $usuario;
}

function recordLoginAttempt($email, $success) {
    if (!$success) {
        return;
    }
    $key = 'login_attempts_' . md5(strtolower($email) . '_' . ($_SERVER['REMOTE_ADDR'] ?? ''));
    unset($_SESSION[$key]);
}

function jsonOk($extra = []) {
    echo json_encode(array_merge(['sucesso' => true], $extra));
    exit;
}

function jsonErro($mensagem, $extra = []) {
    echo json_encode(array_merge(['sucesso' => false, 'mensagem' => $mensagem], $extra));
    exit;
}

function sendNoCacheHeaders() {
    if (!headers_sent()) {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');
    }
}

