<?php
// Inicia a sessão para logar o usuário automaticamente após o cadastro ou login
if (!isset($_SESSION)) {
    session_start();
}

// Configura o servidor para responder em formato JSON (necessário para o JavaScript Fetch)
header('Content-Type: application/json');

// Inclui as configurações de conexão com o banco de dados
require_once 'config.php';

// Pega a ação enviada pelo formulário (pode ser 'login' ou 'cadastro')
$acao = isset($_POST['acao']) ? $_POST['acao'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ==========================================
    // LOGICA DE CADASTRO
    // ==========================================
    if ($acao === 'cadastro') {
        $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $telefone = isset($_POST['telefone']) ? trim($_POST['telefone']) : '';
        $data_nascimento = isset($_POST['data_nascimento']) ? $_POST['data_nascimento'] : null;
        $senha = isset($_POST['senha']) ? $_POST['senha'] : '';

        // Validação básica dos campos obrigatórios
        if (empty($nome) || empty($email) || empty($senha)) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Por favor, preencha os campos obrigatórios (Nome, E-mail e Senha).']);
            exit;
        }

        try {
            // Verifica se o e-mail já existe cadastrado no banco de dados
            $checarEmail = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email");
            $checarEmail->bindParam(':email', $email);
            $checarEmail->execute();

            if ($checarEmail->rowCount() > 0) {
                echo json_encode(['sucesso' => false, 'mensagem' => 'Este e-mail já está cadastrado! Tente fazer login.']);
                exit;
            }

            // Criptografa a senha para o padrão seguro exigido pelo banco ($2y$10$...)
            $senha_criptografada = password_hash($senha, PASSWORD_DEFAULT);

            // Insere o novo usuário respeitando as colunas exatas da sua tabela SQL
            $sql = "INSERT INTO usuarios (nome, email, senha, telefone, data_nascimento) 
                    VALUES (:nome, :email, :senha, :telefone, :data_nascimento)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':senha', $senha_criptografada);
            $stmt->bindParam(':telefone', $telefone);
            $stmt->bindParam(':data_nascimento', $data_nascimento);
            
            if ($stmt->execute()) {
                // Guarda os dados na sessão para logar o usuário imediatamente
                $_SESSION['usuario_id'] = $pdo->lastInsertId();
                $_SESSION['usuario_nome'] = $nome;

                echo json_encode([
                    'sucesso' => true, 
                    'mensagem' => 'Cadastro realizado com sucesso!', 
                    'nome' => $nome
                ]);
                exit;
            }

        } catch (PDOException $e) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao salvar no banco de dados: ' . $e->getMessage()]);
            exit;
        }
    }

    // ==========================================
    // LOGICA DE LOGIN
    // ==========================================
    if ($acao === 'login') {
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $senha = isset($_POST['senha']) ? $_POST['senha'] : '';

        if (empty($email) || empty($senha)) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha o e-mail e a senha!']);
            exit;
        }

        try {
            // Busca o usuário na tabela
            $stmt = $pdo->prepare("SELECT id, nome, senha FROM usuarios WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            $usuario = $stmt->fetch();

            // Verifica se o usuário existe e se a senha descriptografada bate com a do banco
            if ($usuario && password_verify($senha, $usuario['senha'])) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];

                echo json_encode([
                    'sucesso' => true,
                    'nome' => $usuario['nome']
                ]);
                exit;
            }

            // Mensagem genérica por segurança para não dar pistas se o erro é no e-mail ou na senha
            echo json_encode(['sucesso' => false, 'mensagem' => 'E-mail ou senha incorretos.']);
            exit;

        } catch (PDOException $e) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Erro interno no sistema de autenticação.']);
            exit;
        }
    }
}

// Se o arquivo for acessado incorretamente
echo json_encode(['sucesso' => false, 'mensagem' => 'Método de requisição inválido.']);
exit;
?>
