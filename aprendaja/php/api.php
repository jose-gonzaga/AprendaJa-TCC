<?php
// =============================================
// API PRINCIPAL - api.php
// Cursos, tutoriais, favoritos, progresso
// =============================================

require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

$acao = $_POST['acao'] ?? $_GET['acao'] ?? '';
$db = getDB();

switch ($acao) {

    // ---- LISTAR CATEGORIAS ----
    case 'categorias':
        $stmt = $db->query("SELECT * FROM categorias ORDER BY nome");
        echo json_encode(['sucesso' => true, 'dados' => $stmt->fetchAll()]);
        break;

    // ---- LISTAR CURSOS ----
    case 'cursos':
        $cat = $_GET['categoria'] ?? null;
        if ($cat) {
            $stmt = $db->prepare("SELECT c.*, cat.nome as categoria_nome FROM cursos c
                JOIN categorias cat ON c.categoria_id = cat.id
                WHERE c.ativo = 1 AND c.categoria_id = ? ORDER BY c.titulo");
            $stmt->execute([$cat]);
        } else {
            $stmt = $db->query("SELECT c.*, cat.nome as categoria_nome FROM cursos c
                JOIN categorias cat ON c.categoria_id = cat.id
                WHERE c.ativo = 1 ORDER BY c.titulo");
        }
        echo json_encode(['sucesso' => true, 'dados' => $stmt->fetchAll()]);
        break;

    // ---- DETALHES CURSO ----
    case 'curso_detalhe':
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $db->prepare("SELECT c.*, cat.nome as categoria_nome FROM cursos c
            JOIN categorias cat ON c.categoria_id = cat.id WHERE c.id = ?");
        $stmt->execute([$id]);
        $curso = $stmt->fetch();

        $stmt2 = $db->prepare("SELECT m.*, COUNT(a.id) as total_aulas FROM modulos m
            LEFT JOIN aulas a ON a.modulo_id = m.id WHERE m.curso_id = ? GROUP BY m.id ORDER BY m.ordem");
        $stmt2->execute([$id]);
        $modulos = $stmt2->fetchAll();

        echo json_encode(['sucesso' => true, 'curso' => $curso, 'modulos' => $modulos]);
        break;

    // ---- LISTAR TUTORIAIS ----
    case 'tutoriais':
        $cat = $_GET['categoria'] ?? null;
        $busca = $_GET['busca'] ?? null;
        $sql = "SELECT t.*, cat.nome as categoria_nome FROM tutoriais t
                JOIN categorias cat ON t.categoria_id = cat.id WHERE 1=1";
        $params = [];
        if ($cat) { $sql .= " AND t.categoria_id = ?"; $params[] = $cat; }
        if ($busca) { $sql .= " AND t.titulo LIKE ?"; $params[] = "%$busca%"; }
        $sql .= " ORDER BY t.visualizacoes DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        echo json_encode(['sucesso' => true, 'dados' => $stmt->fetchAll()]);
        break;

    // ---- FAVORITAR ----
    case 'favoritar':
        if (!usuarioLogado()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Faça login primeiro.']); exit; }
        $uid = $_SESSION['usuario_id'];
        $curso_id = !empty($_POST['curso_id']) ? (int)$_POST['curso_id'] : null;
        $tutorial_id = !empty($_POST['tutorial_id']) ? (int)$_POST['tutorial_id'] : null;

        // Verificar se já é favorito
        $stmt = $db->prepare("SELECT id FROM favoritos WHERE usuario_id = ? AND curso_id <=> ? AND tutorial_id <=> ?");
        $stmt->execute([$uid, $curso_id, $tutorial_id]);
        $existente = $stmt->fetch();

        if ($existente) {
            $db->prepare("DELETE FROM favoritos WHERE id = ?")->execute([$existente['id']]);
            echo json_encode(['sucesso' => true, 'favoritado' => false, 'mensagem' => 'Removido dos favoritos.']);
        } else {
            $db->prepare("INSERT INTO favoritos (usuario_id, curso_id, tutorial_id) VALUES (?,?,?)")
               ->execute([$uid, $curso_id, $tutorial_id]);
            echo json_encode(['sucesso' => true, 'favoritado' => true, 'mensagem' => 'Adicionado aos favoritos!']);
        }
        break;

    // ---- LISTAR FAVORITOS ----
    case 'meus_favoritos':
        if (!usuarioLogado()) { echo json_encode(['sucesso' => false]); exit; }
        $uid = $_SESSION['usuario_id'];
        $stmt = $db->prepare("SELECT f.*, c.titulo as curso_titulo, c.descricao as curso_desc,
            t.titulo as tutorial_titulo, t.descricao as tutorial_desc
            FROM favoritos f
            LEFT JOIN cursos c ON f.curso_id = c.id
            LEFT JOIN tutoriais t ON f.tutorial_id = t.id
            WHERE f.usuario_id = ?");
        $stmt->execute([$uid]);
        echo json_encode(['sucesso' => true, 'dados' => $stmt->fetchAll()]);
        break;

    // ---- PROGRESSO ----
    case 'meu_progresso':
        if (!usuarioLogado()) { echo json_encode(['sucesso' => false]); exit; }
        $uid = $_SESSION['usuario_id'];
        $stmt = $db->prepare("SELECT p.*, c.titulo, c.total_aulas FROM progresso p
            JOIN cursos c ON p.curso_id = c.id WHERE p.usuario_id = ?");
        $stmt->execute([$uid]);
        $progressos = $stmt->fetchAll();

        // Sequência de estudos
        $stmt2 = $db->prepare("SELECT COUNT(*) as dias FROM sequencia_estudos
            WHERE usuario_id = ? AND data_estudo >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
        $stmt2->execute([$uid]);
        $seq = $stmt2->fetch();

        // Conquistas
        $stmt3 = $db->prepare("SELECT cu.*, co.titulo, co.descricao, co.icone FROM conquistas_usuario cu
            JOIN conquistas co ON cu.conquista_id = co.id WHERE cu.usuario_id = ? ORDER BY cu.data_conquista DESC");
        $stmt3->execute([$uid]);
        $conquistas = $stmt3->fetchAll();

        echo json_encode([
            'sucesso' => true,
            'progressos' => $progressos,
            'sequencia' => $seq['dias'],
            'conquistas' => $conquistas
        ]);
        break;

    // ---- LISTAR AULAS ----
    case 'listar_aulas':
        $curso_id = (int)($_GET['curso_id'] ?? 0);
        if ($curso_id == 0) { echo json_encode(['sucesso' => false, 'mensagem' => 'Curso inválido.']); exit; }
        
        $stmt = $db->prepare("SELECT m.id as modulo_id, m.titulo as modulo_titulo, m.ordem as modulo_ordem,
                      a.id as aula_id, a.titulo as aula_titulo, a.descricao as aula_descricao,
                      a.conteudo as aula_conteudo, a.duracao_minutos, a.ordem as aula_ordem, a.tipo
              FROM modulos m
              LEFT JOIN aulas a ON a.modulo_id = m.id AND a.modulo_id IN (
                  SELECT modulo_id FROM aulas WHERE modulo_id IN (SELECT id FROM modulos WHERE curso_id = ?)
              )
              WHERE m.curso_id = ?
              ORDER BY m.ordem, a.ordem");
        $stmt->execute([$curso_id, $curso_id]);
        $modulos = $stmt->fetchAll();
        
        // Estrutura: agrupar aulas por módulo
        $modulos_completos = [];
        foreach ($modulos as $linha) {
            $mod_id = $linha['modulo_id'];
            if (!isset($modulos_completos[$mod_id])) {
                // Buscar dados do módulo
                $stmtMod = $db->prepare("SELECT id, titulo, descricao, ordem FROM modulos WHERE id = ?");
                $stmtMod->execute([$mod_id]);
                $modInfo = $stmtMod->fetch();
                $modulos_completos[$mod_id] = [
                    'modulo_id' => $mod_id,
                    'modulo_titulo' => $modInfo['titulo'] ?? 'Módulo ' . $mod_id,
                    'modulo_ordem' => $modInfo['ordem'] ?? 0,
                    'aulas' => []
                ];
            }
            $modulos_completos[$mod_id]['aulas'][] = [
                'aula_id' => $linha['aula_id'],
                'aula_titulo' => $linha['aula_titulo'] ?? 'Aula ' . $linha['aula_id'],
                'aula_descricao' => $linha['aula_descricao'] ?? '',
                'aula_conteudo' => $linha['aula_conteudo'] ?? '',
                'duracao_minutos' => $linha['duracao_minutos'] ?? 5,
                'aula_ordem' => $linha['aula_ordem'] ?? 0,
                'tipo' => $linha['tipo'] ?? 'texto'
            ];
        }
        
        // Ordenar módulos por ordem
        $modulos_ordenados = [];
        foreach (array_keys($modulos_completos) as $key) {
            $modulos_ordenados[] = $modulos_completos[$key];
        }
        usort($modulos_ordenados, function($a, $b) {
            return $a['modulo_ordem'] <=> $b['modulo_ordem'];
        });
        
        echo json_encode(['sucesso' => true, 'modulos' => $modulos_ordenados]);
        break;

    // ---- ATUALIZAR PROGRESSO ----
    case 'atualizar_progresso':
        if (!usuarioLogado()) { echo json_encode(['sucesso' => false]); exit; }
        $uid = $_SESSION['usuario_id'];
        $curso_id = (int)($_POST['curso_id'] ?? 0);
        $percentual = (int)($_POST['percentual'] ?? 0);
        $aulas_concluidas = (int)($_POST['aulas_concluidas'] ?? 0);

        $stmt = $db->prepare("INSERT INTO progresso (usuario_id, curso_id, percentual, aulas_concluidas)
            VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE percentual=?, aulas_concluidas=?, ultima_aula=NOW()");
        $stmt->execute([$uid, $curso_id, $percentual, $aulas_concluidas, $percentual, $aulas_concluidas]);

        // Registrar dia de estudo
        $db->prepare("INSERT IGNORE INTO sequencia_estudos (usuario_id, data_estudo) VALUES (?, CURDATE())")
           ->execute([$uid]);

        echo json_encode(['sucesso' => true]);
        break;

    // ---- PERFIL ----
    case 'perfil':
        if (!usuarioLogado()) { echo json_encode(['sucesso' => false]); exit; }
        $uid = $_SESSION['usuario_id'];
        $stmt = $db->prepare("SELECT id, nome, email, data_nascimento, telefone, foto_perfil, created_at FROM usuarios WHERE id = ?");
        $stmt->execute([$uid]);
        echo json_encode(['sucesso' => true, 'usuario' => $stmt->fetch()]);
        break;

    // ---- ATUALIZAR PERFIL ----
    case 'atualizar_perfil':
        if (!usuarioLogado()) { echo json_encode(['sucesso' => false]); exit; }
        $uid = $_SESSION['usuario_id'];
        $nome = trim($_POST['nome'] ?? '');
        $telefone = trim($_POST['telefone'] ?? '');
        $data_nascimento = $_POST['data_nascimento'] ?? null;

        if (empty($nome)) { echo json_encode(['sucesso' => false, 'mensagem' => 'Nome obrigatório.']); exit; }

        $db->prepare("UPDATE usuarios SET nome=?, telefone=?, data_nascimento=? WHERE id=?")
           ->execute([$nome, $telefone, $data_nascimento ?: null, $uid]);
        $_SESSION['usuario_nome'] = $nome;

        echo json_encode(['sucesso' => true, 'mensagem' => 'Perfil atualizado com sucesso!']);
        break;

    default:
        echo json_encode(['erro' => 'Ação inválida.']);
}
?>