<?php
// =============================================
// API PRINCIPAL - api.php
// Cursos, tutoriais, favoritos, progresso
// =============================================

require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');

// Helper: processa upload de arquivos (imagem, documento, video)
function processarUploadAula($files, $campo, $tipo) {
    if (!isset($files[$campo]) || $files[$campo]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $file = $files[$campo];
    $config = [
        'imagem' => [
            'ext' => ['jpg', 'jpeg', 'png', 'webp'],
            'mime' => ['image/jpeg', 'image/png', 'image/webp'],
            'max_size' => 5 * 1024 * 1024,
            'pasta' => 'imagens'
        ],
        'documento' => [
            'ext' => ['pdf', 'doc', 'docx'],
            'mime' => ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
            'max_size' => 10 * 1024 * 1024,
            'pasta' => 'documentos'
        ],
        'video' => [
            'ext' => ['mp4', 'webm'],
            'mime' => ['video/mp4', 'video/webm'],
            'max_size' => 100 * 1024 * 1024,
            'pasta' => 'videos'
        ],
    ];
    if (!isset($config[$tipo])) return null;
    $cfg = $config[$tipo];
    if ($file['size'] > $cfg['max_size']) return null;
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $cfg['ext'])) return null;
    
    // Validar MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, $cfg['mime'])) return null;
    
    // Validação adicional de conteúdo real do arquivo
    if ($tipo === 'imagem') {
        $imgInfo = @getimagesize($file['tmp_name']);
        if ($imgInfo === false) return null;
        // Verificar se o MIME detectado pelo getimagesize corresponde
        $imgMime = $imgInfo['mime'] ?? '';
        if (!in_array($imgMime, $cfg['mime'])) return null;
    } elseif ($tipo === 'documento') {
        // Validar header PDF
        if ($ext === 'pdf') {
            $header = file_get_contents($file['tmp_name'], false, null, 0, 5);
            if ($header !== '%PDF-') return null;
        }
        // Para doc/docx, verificar assinatura ZIP (OOXML)
        if (in_array($ext, ['docx', 'doc'])) {
            $header = file_get_contents($file['tmp_name'], false, null, 0, 4);
            if ($header !== 'PK\x03\x04' && $ext === 'docx') return null;
        }
    } elseif ($tipo === 'video') {
        // Validar header MP4/WebM
        $header = file_get_contents($file['tmp_name'], false, null, 0, 12);
        if ($ext === 'mp4') {
            // MP4: deve conter 'ftyp' nos primeiros bytes
            if (strpos($header, 'ftyp') === false) return null;
        } elseif ($ext === 'webm') {
            // WebM/MKV: signature EBML
            if (strpos($header, "\x1a\x45\xdf\xa3") === false) return null;
        }
    }
    
    $nomeSeguro = bin2hex(random_bytes(8)) . '_' . time() . '.' . $ext;
    $pastaDestino = __DIR__ . '/../uploads/' . $cfg['pasta'] . '/';
    if (!is_dir($pastaDestino)) mkdir($pastaDestino, 0755, true);
    $caminhoCompleto = $pastaDestino . $nomeSeguro;
    if (!move_uploaded_file($file['tmp_name'], $caminhoCompleto)) return null;
    return '/aprendaja/uploads/' . $cfg['pasta'] . '/' . $nomeSeguro;
}

$acao = $_POST['acao'] ?? $_GET['acao'] ?? '';
$db = getDB();

// Ações que NÃO precisam de CSRF (leitura ou autenticação)
$csrfExempt = [
    'categorias', 'cursos', 'curso_detalhe', 'tutoriais',
    'meu_progresso', 'meus_favoritos', 'perfil',
    'admin_verificar', 'admin_dashboard', 'admin_usuarios_listar',
    'admin_cursos_listar', 'admin_modulos_listar', 'admin_aulas_listar',
    'admin_aula_obter', 'admin_tutoriais_listar',
    'csrf_token', 'listar_aulas'
];

// Para endpoints que precisam de CSRF, validar token
if (!in_array($acao, $csrfExempt)) {
    requireCsrf();
}

switch ($acao) {

    // ---- OBTER TOKEN CSRF ----
    case 'csrf_token':
        if (usuarioLogado()) {
            echo json_encode(['sucesso' => true, 'token' => getCsrfToken()]);
        } else {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Não autenticado.']);
        }
        break;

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
            LEFT JOIN aulas a ON a.modulo_id = m.id WHERE m.curso_id = ? GROUP BY m.ordem");
        $stmt2->execute([$id]);
        $modulos = $stmt2->fetchAll();

        $totalAulas = 0;
        foreach ($modulos as $modulo) {
            $totalAulas += $modulo['total_aulas'];
        }
        $curso['total_aulas'] = $totalAulas;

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

        // Aulas concluídas (nova tabela progresso_aulas)
        $stmtAulas = $db->prepare("SELECT pa.curso_id, GROUP_CONCAT(pa.aula_id) as aulas_concluidas_ids
            FROM progresso_aulas pa WHERE pa.usuario_id = ? GROUP BY pa.curso_id");
        $stmtAulas->execute([$uid]);
        $aulasConcluidas = $stmtAulas->fetchAll();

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
            'aulas_concluidas' => $aulasConcluidas,
            'sequencia' => $seq['dias'],
            'conquistas' => $conquistas
        ]);
        break;

    // ---- LISTAR AULAS ----
    case 'listar_aulas':
        $curso_id = (int)($_GET['curso_id'] ?? 0);
        if ($curso_id == 0) { echo json_encode(['sucesso' => false, 'mensagem' => 'Curso inválido.']); exit; }
        
        $stmt = $db->prepare("SELECT 
                                m.id as modulo_id, 
                                m.titulo as modulo_titulo, 
                                m.ordem as modulo_ordem,
                                a.id as aula_id, 
                                a.titulo as aula_titulo, 
                                a.descricao as aula_descricao,
                                a.conteudo as aula_conteudo, 
                                a.duracao_minutos, 
                                a.ordem as aula_ordem, 
                                a.tipo,
                                a.arquivo_path, 
                                a.video_url, 
                                a.imagem_path
                          FROM modulos m
                          LEFT JOIN aulas a ON a.modulo_id = m.id
                          WHERE m.curso_id = ?
                          ORDER BY m.ordem, a.ordem");
        $stmt->execute([$curso_id]);
        $linhas = $stmt->fetchAll();
        
        // Estrutura: agrupar aulas por módulo
        $modulos_completos = [];
        foreach ($linhas as $linha) {
            $mod_id = $linha['modulo_id'];
            if (!isset($modulos_completos[$mod_id])) {
                // Dados do módulo já vêm na query principal
                $modulos_completos[$mod_id] = [
                    'modulo_id' => $mod_id,
                    'modulo_titulo' => $linha['modulo_titulo'] ?? 'Módulo ' . $mod_id,
                    'modulo_ordem' => $linha['modulo_ordem'] ?? 0,
                    'aulas' => []
                ];
            }
            // Só adiciona aula se existir (LEFT JOIN pode trazer NULL)
            if ($linha['aula_id'] !== null) {
                $modulos_completos[$mod_id]['aulas'][] = [
                    'aula_id' => $linha['aula_id'],
                    'aula_titulo' => $linha['aula_titulo'] ?? 'Aula ' . $linha['aula_id'],
                    'aula_descricao' => $linha['aula_descricao'] ?? '',
                    'aula_conteudo' => $linha['aula_conteudo'] ?? '',
                    'duracao_minutos' => $linha['duracao_minutos'] ?? 5,
                    'aula_ordem' => $linha['aula_ordem'] ?? 0,
                    'tipo' => $linha['tipo'] ?? 'texto',
                    'arquivo_path' => $linha['arquivo_path'] ?? null,
                    'video_url' => $linha['video_url'] ?? null,
                    'imagem_path' => $linha['imagem_path'] ?? null
                ];
            }
        }
        
        // Os módulos já vêm ordenados pelo SQL (ORDER BY m.ordem, a.ordem)
        // array_values preserva a ordem de inserção = ordem do SQL
        $modulos_ordenados = array_values($modulos_completos);
        
        echo json_encode(['sucesso' => true, 'modulos' => $modulos_ordenados]);
        break;

    // ---- ATUALIZAR PROGRESSO ----
    case 'atualizar_progresso':
        // Reabrir sessão para escrita (se necessário)
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        if (!usuarioLogado()) { echo json_encode(['sucesso' => false]); exit; }
        $uid = $_SESSION['usuario_id'];
        $curso_id = (int)($_POST['curso_id'] ?? 0);
        $percentual = (int)($_POST['percentual'] ?? 0);
        $aulas_concluidas = (int)($_POST['aulas_concluidas'] ?? 0);
        $aula_id = (int)($_POST['aula_id'] ?? 0);

        $stmt = $db->prepare("INSERT INTO progresso (usuario_id, curso_id, percentual, aulas_concluidas, aula_id)
            VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE percentual=?, aulas_concluidas=?, aula_id=?, ultima_aula=NOW()");
        $stmt->execute([$uid, $curso_id, $percentual, $aulas_concluidas, $aula_id, $percentual, $aulas_concluidas, $aula_id]);

        // Registrar aula concluída na nova tabela de histórico
        if ($aula_id > 0) {
            $db->prepare("INSERT IGNORE INTO progresso_aulas (usuario_id, curso_id, aula_id) VALUES (?,?,?)")
               ->execute([$uid, $curso_id, $aula_id]);
        }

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
        // Reabrir sessão para escrita (se necessário)
        if (session_status() === PHP_SESSION_NONE) session_start();
        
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

    // =============================================
    // ENDPOINTS ADMINISTRATIVOS
    // =============================================

    // ---- VERIFICAR SE É ADMIN ----
    case 'admin_verificar':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        echo json_encode(['sucesso' => true, 'admin' => true]);
        break;

    // ---- DASHBOARD ----
    case 'admin_dashboard':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $stats = [];
        $stats['usuarios'] = $db->query("SELECT COUNT(*) as total FROM usuarios")->fetch()['total'];
        $stats['cursos'] = $db->query("SELECT COUNT(*) as total FROM cursos")->fetch()['total'];
        $stats['modulos'] = $db->query("SELECT COUNT(*) as total FROM modulos")->fetch()['total'];
        $stats['aulas'] = $db->query("SELECT COUNT(*) as total FROM aulas")->fetch()['total'];
        $stats['tutoriais'] = $db->query("SELECT COUNT(*) as total FROM tutoriais")->fetch()['total'];
        echo json_encode(['sucesso' => true, 'dados' => $stats]);
        break;

    // ---- LISTAR USUÁRIOS ----
    case 'admin_usuarios_listar':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $stmt = $db->query("SELECT id, nome, email, is_admin, created_at FROM usuarios ORDER BY created_at DESC");
        echo json_encode(['sucesso' => true, 'dados' => $stmt->fetchAll()]);
        break;

    // ---- EXCLUIR USUÁRIO ----
    case 'admin_usuarios_excluir':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) { echo json_encode(['sucesso' => false, 'mensagem' => 'ID inválido.']); exit; }
        // Não permitir excluir a si mesmo
        if ($id == $_SESSION['usuario_id']) { echo json_encode(['sucesso' => false, 'mensagem' => 'Não pode excluir a si mesmo.']); exit; }
        $db->prepare("DELETE FROM usuarios WHERE id = ?")->execute([$id]);
        echo json_encode(['sucesso' => true, 'mensagem' => 'Usuário excluído.']);
        break;

    // ---- LISTAR CURSOS (ADMIN) ----
    case 'admin_cursos_listar':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $stmt = $db->query("SELECT c.*, cat.nome as categoria_nome FROM cursos c LEFT JOIN categorias cat ON c.categoria_id = cat.id ORDER BY c.id DESC");
        echo json_encode(['sucesso' => true, 'dados' => $stmt->fetchAll()]);
        break;

    // ---- CRIAR CURSO ----
    case 'admin_cursos_criar':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $titulo = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $categoria_id = (int)($_POST['categoria_id'] ?? 0);
        $nivel = trim($_POST['nivel'] ?? 'Iniciante');
        $tempo_estimado = trim($_POST['tempo_estimado'] ?? '');
        $publico_alvo = trim($_POST['publico_alvo'] ?? '');
        $imagem = trim($_POST['imagem'] ?? '');
        if (empty($titulo)) { echo json_encode(['sucesso' => false, 'mensagem' => 'Título obrigatório.']); exit; }
        $stmt = $db->prepare("INSERT INTO cursos (titulo, descricao, categoria_id, nivel, tempo_estimado, publico_alvo, imagem) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$titulo, $descricao, $categoria_id ?: null, $nivel, $tempo_estimado, $publico_alvo, $imagem]);
        echo json_encode(['sucesso' => true, 'mensagem' => 'Curso criado.', 'id' => $db->lastInsertId()]);
        break;

    // ---- EDITAR CURSO ----
    case 'admin_cursos_editar':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) { echo json_encode(['sucesso' => false, 'mensagem' => 'ID inválido.']); exit; }
        $titulo = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $categoria_id = (int)($_POST['categoria_id'] ?? 0);
        $nivel = trim($_POST['nivel'] ?? 'Iniciante');
        $tempo_estimado = trim($_POST['tempo_estimado'] ?? '');
        $publico_alvo = trim($_POST['publico_alvo'] ?? '');
        $imagem = trim($_POST['imagem'] ?? '');
        $ativo = isset($_POST['ativo']) ? 1 : 0;
        $stmt = $db->prepare("UPDATE cursos SET titulo=?, descricao=?, categoria_id=?, nivel=?, tempo_estimado=?, publico_alvo=?, imagem=?, ativo=? WHERE id=?");
        $stmt->execute([$titulo, $descricao, $categoria_id ?: null, $nivel, $tempo_estimado, $publico_alvo, $imagem, $ativo, $id]);
        echo json_encode(['sucesso' => true, 'mensagem' => 'Curso atualizado.']);
        break;

    // ---- EXCLUIR CURSO ----
    case 'admin_cursos_excluir':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) { echo json_encode(['sucesso' => false, 'mensagem' => 'ID inválido.']); exit; }
        // Verificar dependências
        $stmt = $db->prepare("SELECT COUNT(*) as total FROM modulos WHERE curso_id = ?");
        $stmt->execute([$id]);
        if ($stmt->fetch()['total'] > 0) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Curso possui módulos. Exclua-os primeiro.']);
            exit;
        }
        $stmt = $db->prepare("SELECT COUNT(*) as total FROM favoritos WHERE curso_id = ?");
        $stmt->execute([$id]);
        if ($stmt->fetch()['total'] > 0) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Curso está em favoritos. Remova antes.']);
            exit;
        }
        $stmt = $db->prepare("SELECT COUNT(*) as total FROM progresso WHERE curso_id = ?");
        $stmt->execute([$id]);
        if ($stmt->fetch()['total'] > 0) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Curso possui progresso de alunos. Não pode excluir.']);
            exit;
        }
        $db->prepare("DELETE FROM cursos WHERE id = ?")->execute([$id]);
        echo json_encode(['sucesso' => true, 'mensagem' => 'Curso excluído.']);
        break;

    // ---- LISTAR MÓDULOS (ADMIN) ----
    case 'admin_modulos_listar':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $curso_id = (int)($_GET['curso_id'] ?? 0);
        if ($curso_id <= 0) { echo json_encode(['sucesso' => false, 'mensagem' => 'Curso obrigatório.']); exit; }
        $stmt = $db->prepare("SELECT m.*, COUNT(a.id) as total_aulas FROM modulos m LEFT JOIN aulas a ON a.modulo_id = m.id WHERE m.curso_id = ? GROUP BY m.id ORDER BY m.ordem");
        $stmt->execute([$curso_id]);
        echo json_encode(['sucesso' => true, 'dados' => $stmt->fetchAll()]);
        break;

    // ---- CRIAR MÓDULO ----
    case 'admin_modulos_criar':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $curso_id = (int)($_POST['curso_id'] ?? 0);
        $titulo = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $ordem = (int)($_POST['ordem'] ?? 1);
        if ($curso_id <= 0 || empty($titulo)) { echo json_encode(['sucesso' => false, 'mensagem' => 'Curso e título obrigatórios.']); exit; }
        $stmt = $db->prepare("INSERT INTO modulos (curso_id, titulo, descricao, ordem) VALUES (?,?,?,?)");
        $stmt->execute([$curso_id, $titulo, $descricao, $ordem]);
        echo json_encode(['sucesso' => true, 'mensagem' => 'Módulo criado.', 'id' => $db->lastInsertId()]);
        break;

    // ---- EDITAR MÓDULO ----
    case 'admin_modulos_editar':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $id = (int)($_POST['id'] ?? 0);
        $titulo = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $ordem = (int)($_POST['ordem'] ?? 1);
        if ($id <= 0 || empty($titulo)) { echo json_encode(['sucesso' => false, 'mensagem' => 'Dados inválidos.']); exit; }
        $db->prepare("UPDATE modulos SET titulo=?, descricao=?, ordem=? WHERE id=?")->execute([$titulo, $descricao, $ordem, $id]);
        echo json_encode(['sucesso' => true, 'mensagem' => 'Módulo atualizado.']);
        break;

    // ---- EXCLUIR MÓDULO ----
    case 'admin_modulos_excluir':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) { echo json_encode(['sucesso' => false, 'mensagem' => 'ID inválido.']); exit; }
        $stmt = $db->prepare("SELECT COUNT(*) as total FROM aulas WHERE modulo_id = ?");
        $stmt->execute([$id]);
        if ($stmt->fetch()['total'] > 0) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Módulo possui aulas. Exclua-as primeiro.']);
            exit;
        }
        $db->prepare("DELETE FROM modulos WHERE id = ?")->execute([$id]);
        echo json_encode(['sucesso' => true, 'mensagem' => 'Módulo excluído.']);
        break;

    // ---- LISTAR AULAS (ADMIN) ----
    case 'admin_aulas_listar':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $modulo_id = (int)($_GET['modulo_id'] ?? 0);
        if ($modulo_id <= 0) { echo json_encode(['sucesso' => false, 'mensagem' => 'Módulo obrigatório.']); exit; }
        $stmt = $db->prepare("SELECT * FROM aulas WHERE modulo_id = ? ORDER BY ordem");
        $stmt->execute([$modulo_id]);
        echo json_encode(['sucesso' => true, 'dados' => $stmt->fetchAll()]);
        break;

    // ---- CRIAR AULA ----
    case 'admin_aulas_criar':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $modulo_id = (int)($_POST['modulo_id'] ?? 0);
        $titulo = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $conteudo = trim($_POST['conteudo'] ?? '');
        $duracao_minutos = (int)($_POST['duracao_minutos'] ?? 5);
        $ordem = (int)($_POST['ordem'] ?? 1);
        $tipo = trim($_POST['tipo'] ?? 'texto');
        $arquivo_path = trim($_POST['arquivo_path'] ?? '');
        $video_url = trim($_POST['video_url'] ?? '');
        $imagem_path = trim($_POST['imagem_path'] ?? '');
        if ($modulo_id <= 0 || empty($titulo)) { echo json_encode(['sucesso' => false, 'mensagem' => 'Módulo e título obrigatórios.']); exit; }

        // Processar uploads se enviados
        $upImagem = processarUploadAula($_FILES, 'upload_imagem', 'imagem');
        $upDocumento = processarUploadAula($_FILES, 'upload_documento', 'documento');
        $upVideo = processarUploadAula($_FILES, 'upload_video', 'video');
        if ($upImagem) $imagem_path = $upImagem;
        if ($upDocumento) $arquivo_path = $upDocumento;
        if ($upVideo) $video_url = $upVideo;

        $stmt = $db->prepare("INSERT INTO aulas (modulo_id, titulo, descricao, conteudo, duracao_minutos, ordem, tipo, arquivo_path, video_url, imagem_path) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$modulo_id, $titulo, $descricao, $conteudo, $duracao_minutos, $ordem, $tipo, $arquivo_path ?: null, $video_url ?: null, $imagem_path ?: null]);
        echo json_encode(['sucesso' => true, 'mensagem' => 'Aula criada.', 'id' => $db->lastInsertId()]);
        break;

    // ---- EDITAR AULA ----
    case 'admin_aulas_editar':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $id = (int)($_POST['id'] ?? 0);
        $titulo = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $conteudo = trim($_POST['conteudo'] ?? '');
        $duracao_minutos = (int)($_POST['duracao_minutos'] ?? 5);
        $ordem = (int)($_POST['ordem'] ?? 1);
        $tipo = trim($_POST['tipo'] ?? 'texto');
        $arquivo_path = trim($_POST['arquivo_path'] ?? '');
        $video_url = trim($_POST['video_url'] ?? '');
        $imagem_path = trim($_POST['imagem_path'] ?? '');
        if ($id <= 0 || empty($titulo)) { echo json_encode(['sucesso' => false, 'mensagem' => 'Dados inválidos.']); exit; }

        // Processar uploads se enviados (sobrescreve campos se houver upload)
        $upImagem = processarUploadAula($_FILES, 'upload_imagem', 'imagem');
        $upDocumento = processarUploadAula($_FILES, 'upload_documento', 'documento');
        $upVideo = processarUploadAula($_FILES, 'upload_video', 'video');
        if ($upImagem) $imagem_path = $upImagem;
        if ($upDocumento) $arquivo_path = $upDocumento;
        if ($upVideo) $video_url = $upVideo;

        $db->prepare("UPDATE aulas SET titulo=?, descricao=?, conteudo=?, duracao_minutos=?, ordem=?, tipo=?, arquivo_path=?, video_url=?, imagem_path=? WHERE id=?")
            ->execute([$titulo, $descricao, $conteudo, $duracao_minutos, $ordem, $tipo, $arquivo_path ?: null, $video_url ?: null, $imagem_path ?: null, $id]);
        echo json_encode(['sucesso' => true, 'mensagem' => 'Aula atualizada.']);
        break;

    // ---- EXCLUIR AULA ----
    case 'admin_aulas_excluir':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) { echo json_encode(['sucesso' => false, 'mensagem' => 'ID inválido.']); exit; }
        $db->prepare("DELETE FROM aulas WHERE id = ?")->execute([$id]);
        echo json_encode(['sucesso' => true, 'mensagem' => 'Aula excluída.']);
        break;

    // ---- OBTER AULA (para edição) ----
    case 'admin_aula_obter':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) { echo json_encode(['sucesso' => false, 'mensagem' => 'ID inválido.']); exit; }
        $stmt = $db->prepare("SELECT * FROM aulas WHERE id = ?");
        $stmt->execute([$id]);
        $aula = $stmt->fetch();
        if (!$aula) { echo json_encode(['sucesso' => false, 'mensagem' => 'Aula não encontrada.']); exit; }
        echo json_encode(['sucesso' => true, 'dados' => $aula]);
        break;

    // ---- LISTAR TUTORIAIS (ADMIN) ----
    case 'admin_tutoriais_listar':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $stmt = $db->query("SELECT t.*, cat.nome as categoria_nome FROM tutoriais t LEFT JOIN categorias cat ON t.categoria_id = cat.id ORDER BY t.id DESC");
        echo json_encode(['sucesso' => true, 'dados' => $stmt->fetchAll()]);
        break;

    // ---- CRIAR TUTORIAL ----
    case 'admin_tutoriais_criar':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $titulo = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $categoria_id = (int)($_POST['categoria_id'] ?? 0);
        $duracao_minutos = (int)($_POST['duracao_minutos'] ?? 5);
        $conteudo = trim($_POST['conteudo'] ?? '');
        $imagem = trim($_POST['imagem'] ?? '');
        if (empty($titulo)) { echo json_encode(['sucesso' => false, 'mensagem' => 'Título obrigatório.']); exit; }
        $stmt = $db->prepare("INSERT INTO tutoriais (titulo, descricao, categoria_id, duracao_minutos, conteudo, imagem) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$titulo, $descricao, $categoria_id ?: null, $duracao_minutos, $conteudo, $imagem]);
        echo json_encode(['sucesso' => true, 'mensagem' => 'Tutorial criado.', 'id' => $db->lastInsertId()]);
        break;

    // ---- EDITAR TUTORIAL ----
    case 'admin_tutoriais_editar':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $id = (int)($_POST['id'] ?? 0);
        $titulo = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $categoria_id = (int)($_POST['categoria_id'] ?? 0);
        $duracao_minutos = (int)($_POST['duracao_minutos'] ?? 5);
        $conteudo = trim($_POST['conteudo'] ?? '');
        $imagem = trim($_POST['imagem'] ?? '');
        if ($id <= 0 || empty($titulo)) { echo json_encode(['sucesso' => false, 'mensagem' => 'Dados inválidos.']); exit; }
        $db->prepare("UPDATE tutoriais SET titulo=?, descricao=?, categoria_id=?, duracao_minutos=?, conteudo=?, imagem=? WHERE id=?")
            ->execute([$titulo, $descricao, $categoria_id ?: null, $duracao_minutos, $conteudo, $imagem, $id]);
        echo json_encode(['sucesso' => true, 'mensagem' => 'Tutorial atualizado.']);
        break;

    // ---- EXCLUIR TUTORIAL ----
    case 'admin_tutoriais_excluir':
        if (!usuarioEhAdmin()) { echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']); exit; }
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) { echo json_encode(['sucesso' => false, 'mensagem' => 'ID inválido.']); exit; }
        $db->prepare("DELETE FROM tutoriais WHERE id = ?")->execute([$id]);
        echo json_encode(['sucesso' => true, 'mensagem' => 'Tutorial excluído.']);
        break;

    default:
        echo json_encode(['erro' => 'Ação inválida.']);
}
?>