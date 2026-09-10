<?php
// =============================================
// CONFIGURAÇÃO DO BANCO DE DADOS
// Arquivo: php/config.php
// =============================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'aprendaja');
define('DB_USER', 'root');       // Altere para o seu usuário MySQL
define('DB_PASS', '');           // Altere para a sua senha MySQL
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
        header('Location: ' . BASE_URL . 'pages/login.php');
        exit;
    }
}

// Dados do usuário logado
function getUsuarioLogado() {
    if (!usuarioLogado()) return null;
    $db = getDB();
    $stmt = $db->prepare("SELECT id, nome, email, foto_perfil FROM usuarios WHERE id = ?");
    $stmt->execute([$_SESSION['usuario_id']]);
    return $stmt->fetch();
}
?>
<?php
// Evita que erros apareçam de forma bruta na tela
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Configurações do Banco de Dados no XAMPP
$db_host = "localhost";
$db_user = "root";
$db_pass = ""; // Padrão do XAMPP é vazio
$db_name = "aprendaja"; // Certifique-se de que criou este banco no phpMyAdmin

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Retorna um erro formatado em JSON para o JavaScript não quebrar
    header('Content-Type: application/json');
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao conectar ao banco de dados: ' . $e->getMessage()]);
    exit;
}
?>
