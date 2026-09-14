<?php
// =============================================
// CONFIGURAÇÃO DO BANCO DE DADOS
// Arquivo: php/config.php
// =============================================

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'aprendaja');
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

// Iniciar sessão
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
        header('Location: ' . BASE_URL . 'html/index.html');
        exit;
    }
}
?>