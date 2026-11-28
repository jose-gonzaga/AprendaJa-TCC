<?php
/**
 * API principal do AprendaJá
 */

require_once __DIR__ . '/config.php';
sendNoCacheHeaders();

header('Content-Type: application/json; charset=utf-8');

$acao = $_POST['acao'] ?? $_GET['acao'] ?? '';
$db = getDB();

switch ($acao) {

    /* ========== SEGURANÇA ========== */
    case 'csrf_token':
        $token = getCsrfTokenValue();
        setcookie('csrf_token', $token, [
            'expires' => time() + 3600,
            'path' => '/',
            'httponly' => false,
            'samesite' => 'Lax'
        ]);
        jsonOk(['token' => $token]);
        break;

    /* ========== CATÁLOGO PÚBLICO ========== */
    case 'categorias':
        $stmt = $db->query('SELECT id, nome, descricao, icone, cor FROM categorias ORDER BY nome');
        jsonOk(['dados' => $stmt->fetchAll()]);
        break;

    case 'cursos':
        $stmt = $db->query("
            SELECT c.id, c.titulo, c.descricao, c.categoria_id, c.nivel, c.total_aulas,
                   c.tempo_estimado, c.publico_alvo, c.imagem, c.ativo,
                   cat.nome AS categoria_nome
            FROM cursos c
            LEFT JOIN categorias cat ON cat.id = c.categoria_id
            WHERE c.ativo = 1
            ORDER BY c.id
        ");
        jsonOk(['dados' => $stmt->fetchAll()]);
        break;

    case 'curso_detalhe':
        $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
        if ($id <= 0) jsonErro('Curso inválido.');
        $stmt = $db->prepare("
            SELECT c.*, cat.nome AS categoria_nome
            FROM cursos c
            LEFT JOIN categorias cat ON cat.id = c.categoria_id
            WHERE c.id = ?
        ");
        $stmt->execute([$id]);
        $curso = $stmt->fetch();
        if (!$curso) jsonErro('Curso não encontrado.');
        // Resposta compatível com o front (sucesso + campos no root ou em dados)
        echo json_encode(array_merge(['sucesso' => true, 'dados' => $curso], $curso));
        exit;

    case 'listar_aulas':
        $cursoId = (int)($_GET['curso_id'] ?? $_POST['curso_id'] ?? 0);
        if ($cursoId <= 0) jsonErro('Curso inválido.');

        $stmt = $db->prepare('SELECT * FROM modulos WHERE curso_id = ? ORDER BY ordem, id');
        $stmt->execute([$cursoId]);
        $modulos = $stmt->fetchAll();

        $stmtA = $db->prepare('SELECT * FROM aulas WHERE modulo_id = ? ORDER BY ordem, id');
        foreach ($modulos as &$m) {
            $stmtA->execute([$m['id']]);
            $m['aulas'] = $stmtA->fetchAll();
        }
        unset($m);

        jsonOk(['modulos' => $modulos, 'dados' => $modulos]);
        break;

    case 'tutoriais':
        $stmt = $db->query("
            SELECT t.*, cat.nome AS categoria_nome
            FROM tutoriais t
            LEFT JOIN categorias cat ON cat.id = t.categoria_id
            ORDER BY t.id DESC
        ");
        jsonOk(['dados' => $stmt->fetchAll()]);
        break;

    /* ========== PROGRESSO / FAVORITOS (logado) ========== */
    case 'meu_progresso':
        if (!usuarioLogado()) {
            jsonOk(['progressos' => []]);
        }
        $uid = usuarioId();
        $stmt = $db->prepare('SELECT * FROM progresso WHERE usuario_id = ?');
        $stmt->execute([$uid]);
        jsonOk(['progressos' => $stmt->fetchAll()]);
        break;

    case 'certificados_gerar':
        exigirLogin();
        validarCsrf();
        $uid = usuarioId();
        $cursoId = (int)($_POST['curso_id'] ?? 0);

        if ($cursoId <= 0) jsonErro('Curso inválido.');

        // Verificar se já existe certificado para este usuário e curso
        $stmt = $db->prepare('SELECT id FROM certificados WHERE usuario_id = ? AND curso_id = ?');
        $stmt->execute([$uid, $cursoId]);
        if ($stmt->fetch()) jsonErro('Certificado já emitido para este curso.');

        // Contar aulas totais do curso
        $stmt = $db->prepare('SELECT total_aulas FROM cursos WHERE id = ?');
        $stmt->execute([$cursoId]);
        $curso = $stmt->fetch();
        if (!$curso) jsonErro('Curso não encontrado.');
        $totalAulas = (int)$curso['total_aulas'];

        // Contar aulas concluídas em progresso_aulas
        $stmt = $db->prepare('SELECT COUNT(*) FROM progresso_aulas WHERE usuario_id = ? AND curso_id = ?');
        $stmt->execute([$uid, $cursoId]);
        $concluidas = (int)$stmt->fetchColumn();

        // Verificar se todas as aulas foram concluídas
        if ($concluidas < $totalAulas) jsonErro('É necessário concluir todas as aulas do curso antes de emitir o certificado.');

        // Gerar código de validação único
        $codigoValidacao = bin2hex(random_bytes(16));

        // Obter carga horária do curso
        $stmt = $db->prepare('SELECT tempo_estimado FROM cursos WHERE id = ?');
        $stmt->execute([$cursoId]);
        $cargaHoraria = $stmt->fetchColumn() ?: 'a definir';

        // Obter nome do curso
        $stmt = $db->prepare('SELECT titulo FROM cursos WHERE id = ?');
        $stmt->execute([$cursoId]);
        $cursoTitulo = $stmt->fetchColumn();

        // Registrar certificado no banco
        $stmt = $db->prepare("
            INSERT INTO certificados (usuario_id, curso_id, codigo_validacao, carga_horaria)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$uid, $cursoId, $codigoValidacao, $cargaHoraria]);

        // Gerar PDF do certificado
        $nomeArquivo = "certificado_{$uid}_{$cursoId}_{$codigoValidacao}.pdf";
        $caminhoArquivo = "uploads/certificados/{$nomeArquivo}";

        // Criar diretório se não existir
        if (!is_dir("uploads/certificados")) {
            mkdir("uploads/certificados", 0755, true);
        }

        // Conteúdo do certificado em HTML
        $dataEmissao = date('d/m/Y');
        $nomeAluno = getUsuarioLogado()['nome'];
        $conteudoPDF = '
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        @page {
            size: A4 landscape;
            margin: 2cm 2cm 2cm 2cm;
        }
        body {
            font-family: "Segoe UI", Tahoma, Arial, sans-serif;
            background: white;
            margin: 0;
            padding: 0;
        }
        .certificado {
            width: 100%;
            height: 100%;
            background: linear-gradient(rgba(255,255,255,1), #f5f5f5);
            border: 5px solid #2d5aa0;
            padding: 2cm;
            position: relative;
        }
        .logo {
            width: 80px;
            height: 80px;
            background: #2d5aa0;
            margin: 0 auto 1.5cm;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 24px;
            margin-bottom: 2cm;
        }
        .titulo {
            text-align: center;
            font-size: 28px;
            color: #2d5aa0;
            font-weight: bold;
            margin-bottom: 0.5cm;
            letter-spacing: 2px;
        }
        .conteudo {
            text-align: center;
            margin: 1cm 0;
        }
        .nome-aluno {
            font-size: 20px;
            font-weight: bold;
            margin: 0.5cm 0;
            display: block;
        }
        .curso-nome {
            font-size: 16px;
            color: #555;
            margin-bottom: 1cm;
            display: block;
        }
        .dados {
            text-align: left;
            margin: 0.5cm 0;
            font-size: 14px;
        }
        .linha {
            display: flex;
            justify-content: space-between;
            margin: 0.3cm 0;
            font-size: 14px;
        }
        .footer {
            margin-top: 2cm;
            text-align: center;
            font-size: 12px;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 1cm;
        }
        .codigo {
            font-size: 11px;
            color: #555;
            margin-top: 0.5cm;
            word-break: break-all;
        }
    </style>
</head>
<body>
    <div class="certificado">
        <div class="logo">AprendaJá</div>
        <h2 class="titulo">Certificado de Conclusão</h2>
        <div class="conteudo">
            <span class="nome-aluno">{$nomeAluno}</span>
            <span class="curso-nome">curso {$cursoTitulo}</span>
        </div>
        <div class="dados">
            <div class="linha"><span>Data de Emissão:</span><span>{$dataEmissao}</span></div>
            <div class="linha"><span>Carga Horária:</span><span>{$cargaHoraria} horas</span></div>
            <div class="linha"><span>Código de Validação:</span><span>{$codigoValidacao}</span></div>
        </div>
        <div class="footer">
            AprendaJá - Educação a Distância <br>
            Rua dos Falcões, 100 - São Paulo - SP <br>
            CNA: 6202-3/01
        </div>
        <div class="codigo">Para validar: www.aprenderaja.com.br/certificado/{$codigoValidacao}</div>
    </div>
</body>
</html>';

        // Gerar PDF usando DomPDF (se disponível) ou salvar HTML para conversão posterior
        // Como pode não haver DomPDF instalado, salvamos o HTML e informamos o caminho
        file_put_contents($caminhoArquivo, $conteudoPDF);

        jsonOk([
            'mensagem' => 'Certificado emitido com sucesso!',
            'certificado' => [
                'nome' => $nomeAluno,
                'curso' => $cursoTitulo,
                'data' => date('d/m/Y'),
                'carga_horaria' => $cargaHoraria,
                'codigo_validacao' => $codigoValidacao,
                'arquivo_pdf' => $caminhoArquivo
            ]
        ]);
        break;

    case 'atualizar_progresso':
        exigirLogin();
        validarCsrf();
        $uid = usuarioId();
        $cursoId = (int)($_POST['curso_id'] ?? 0);
        $aulaId  = (int)($_POST['aula_id'] ?? 0);
        $percentual = (int)($_POST['percentual'] ?? 0);
        $aulasConcluidas = (int)($_POST['aulas_concluidas'] ?? 0);

        if ($cursoId <= 0) jsonErro('Curso inválido.');

        if ($aulaId > 0) {
            $stmt = $db->prepare('INSERT IGNORE INTO progresso_aulas (usuario_id, curso_id, aula_id) VALUES (?, ?, ?)');
            $stmt->execute([$uid, $cursoId, $aulaId]);
        }

        // recalcula percentual se não veio pronto
        if ($percentual <= 0) {
            $stmt = $db->prepare('SELECT COUNT(*) FROM aulas a JOIN modulos m ON m.id = a.modulo_id WHERE m.curso_id = ?');
            $stmt->execute([$cursoId]);
            $total = (int)$stmt->fetchColumn();
            $stmt = $db->prepare('SELECT COUNT(*) FROM progresso_aulas WHERE usuario_id = ? AND curso_id = ?');
            $stmt->execute([$uid, $cursoId]);
            $feitos = (int)$stmt->fetchColumn();
            $percentual = $total > 0 ? (int)round(($feitos / $total) * 100) : 0;
            $aulasConcluidas = $feitos;
        }

        $stmt = $db->prepare("
            INSERT INTO progresso (usuario_id, curso_id, percentual, aulas_concluidas, aula_id, ultima_aula)
            VALUES (?, ?, ?, ?, ?, NOW())
            ON DUPLICATE KEY UPDATE
                percentual = VALUES(percentual),
                aulas_concluidas = VALUES(aulas_concluidas),
                aula_id = VALUES(aula_id),
                ultima_aula = NOW()
        ");
        $stmt->execute([$uid, $cursoId, $percentual, $aulasConcluidas, $aulaId ?: null]);

        // sequência de estudos
        try {
            $stmt = $db->prepare('INSERT IGNORE INTO sequencia_estudos (usuario_id, data_estudo) VALUES (?, CURDATE())');
            $stmt->execute([$uid]);
        } catch (Exception $e) { /* tabela opcional */ }

        jsonOk(['mensagem' => 'Progresso atualizado.', 'percentual' => $percentual]);
        break;

    case 'favoritar':
        exigirLogin();
        validarCsrf();
        $uid = usuarioId();
        $cursoId = isset($_POST['curso_id']) && $_POST['curso_id'] !== '' ? (int)$_POST['curso_id'] : null;
        $tutorialId = isset($_POST['tutorial_id']) && $_POST['tutorial_id'] !== '' ? (int)$_POST['tutorial_id'] : null;

        if (!$cursoId && !$tutorialId) jsonErro('Informe o curso ou tutorial.');

        if ($cursoId) {
            $stmt = $db->prepare('SELECT id FROM favoritos WHERE usuario_id = ? AND curso_id = ?');
            $stmt->execute([$uid, $cursoId]);
            $existente = $stmt->fetch();
            if ($existente) {
                $db->prepare('DELETE FROM favoritos WHERE id = ?')->execute([$existente['id']]);
                jsonOk(['mensagem' => 'Removido dos favoritos.', 'favoritado' => false]);
            } else {
                $db->prepare('INSERT INTO favoritos (usuario_id, curso_id) VALUES (?, ?)')->execute([$uid, $cursoId]);
                jsonOk(['mensagem' => 'Salvo nos favoritos.', 'favoritado' => true]);
            }
        } else {
            $stmt = $db->prepare('SELECT id FROM favoritos WHERE usuario_id = ? AND tutorial_id = ?');
            $stmt->execute([$uid, $tutorialId]);
            $existente = $stmt->fetch();
            if ($existente) {
                $db->prepare('DELETE FROM favoritos WHERE id = ?')->execute([$existente['id']]);
                jsonOk(['mensagem' => 'Removido dos favoritos.', 'favoritado' => false]);
            } else {
                $db->prepare('INSERT INTO favoritos (usuario_id, tutorial_id) VALUES (?, ?)')->execute([$uid, $tutorialId]);
                jsonOk(['mensagem' => 'Salvo nos favoritos.', 'favoritado' => true]);
            }
        }
        break;

    case 'meus_favoritos':
        exigirLogin();
        $uid = usuarioId();
        $stmt = $db->prepare("
            SELECT f.id, f.curso_id, f.tutorial_id, f.created_at,
                   c.titulo AS curso_titulo, c.descricao AS curso_descricao, c.imagem AS curso_imagem,
                   t.titulo AS tutorial_titulo, t.descricao AS tutorial_descricao, t.imagem AS tutorial_imagem
            FROM favoritos f
            LEFT JOIN cursos c ON c.id = f.curso_id
            LEFT JOIN tutoriais t ON t.id = f.tutorial_id
            WHERE f.usuario_id = ?
            ORDER BY f.created_at DESC
        ");
        $stmt->execute([$uid]);
        jsonOk(['dados' => $stmt->fetchAll()]);
        break;

    /* ========== ADMIN ========== */
    case 'admin_dashboard':
        exigirAdmin();
        $dados = [
            'usuarios'   => (int)$db->query('SELECT COUNT(*) FROM usuarios')->fetchColumn(),
            'cursos'     => (int)$db->query('SELECT COUNT(*) FROM cursos')->fetchColumn(),
            'modulos'    => (int)$db->query('SELECT COUNT(*) FROM modulos')->fetchColumn(),
            'aulas'      => (int)$db->query('SELECT COUNT(*) FROM aulas')->fetchColumn(),
            'tutoriais'  => (int)$db->query('SELECT COUNT(*) FROM tutoriais')->fetchColumn(),
        ];
        jsonOk(['dados' => $dados]);
        break;

    case 'admin_usuarios_listar':
        exigirAdmin();
        $stmt = $db->query('SELECT id, nome, email, is_admin, created_at FROM usuarios ORDER BY id');
        jsonOk(['dados' => $stmt->fetchAll()]);
        break;

    case 'admin_usuarios_excluir':
        exigirAdmin();
        validarCsrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 1) jsonErro('Não é possível excluir este usuário.');
        $db->prepare('DELETE FROM usuarios WHERE id = ?')->execute([$id]);
        jsonOk(['mensagem' => 'Usuário excluído.']);
        break;

    case 'admin_cursos_listar':
        exigirAdmin();
        $stmt = $db->query("
            SELECT c.*, cat.nome AS categoria_nome
            FROM cursos c
            LEFT JOIN categorias cat ON cat.id = c.categoria_id
            ORDER BY c.id
        ");
        jsonOk(['dados' => $stmt->fetchAll()]);
        break;

    case 'admin_cursos_criar':
    case 'admin_cursos_editar':
        exigirAdmin();
        validarCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $titulo = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $categoria_id = (int)($_POST['categoria_id'] ?? 0) ?: null;
        $nivel = trim($_POST['nivel'] ?? 'Iniciante');
        $tempo = trim($_POST['tempo_estimado'] ?? '');
        $publico = trim($_POST['publico_alvo'] ?? '');
        $imagem = trim($_POST['imagem'] ?? '');
        $ativo = isset($_POST['ativo']) ? 1 : 0;

        if ($titulo === '') jsonErro('Título é obrigatório.');

        if ($acao === 'admin_cursos_criar' || $id <= 0) {
            $stmt = $db->prepare("
                INSERT INTO cursos (titulo, descricao, categoria_id, nivel, tempo_estimado, publico_alvo, imagem, ativo)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$titulo, $descricao, $categoria_id, $nivel, $tempo, $publico, $imagem, $ativo]);
            jsonOk(['mensagem' => 'Curso criado.', 'id' => (int)$db->lastInsertId()]);
        } else {
            $stmt = $db->prepare("
                UPDATE cursos SET titulo=?, descricao=?, categoria_id=?, nivel=?, tempo_estimado=?,
                    publico_alvo=?, imagem=?, ativo=? WHERE id=?
            ");
            $stmt->execute([$titulo, $descricao, $categoria_id, $nivel, $tempo, $publico, $imagem, $ativo, $id]);
            jsonOk(['mensagem' => 'Curso atualizado.']);
        }
        break;

    case 'admin_cursos_excluir':
        exigirAdmin();
        validarCsrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) jsonErro('ID inválido.');
        $db->prepare('DELETE FROM cursos WHERE id = ?')->execute([$id]);
        jsonOk(['mensagem' => 'Curso excluído.']);
        break;

    case 'admin_modulos_listar':
        exigirAdmin();
        $cursoId = (int)($_GET['curso_id'] ?? $_POST['curso_id'] ?? 0);
        if ($cursoId > 0) {
            $stmt = $db->prepare('SELECT * FROM modulos WHERE curso_id = ? ORDER BY ordem, id');
            $stmt->execute([$cursoId]);
        } else {
            $stmt = $db->query('SELECT * FROM modulos ORDER BY curso_id, ordem, id');
        }
        jsonOk(['dados' => $stmt->fetchAll()]);
        break;

    case 'admin_modulos_criar':
    case 'admin_modulos_editar':
        exigirAdmin();
        validarCsrf();
        // aceita FormData ou JSON
        $input = $_POST;
        $raw = file_get_contents('php://input');
        if ($raw) {
            $json = json_decode($raw, true);
            if (is_array($json)) $input = array_merge($input, $json);
        }
        $id = (int)($input['id'] ?? 0);
        $curso_id = (int)($input['curso_id'] ?? 0);
        $titulo = trim($input['titulo'] ?? '');
        $descricao = trim($input['descricao'] ?? '');
        $ordem = (int)($input['ordem'] ?? 1);

        if ($titulo === '' || $curso_id <= 0) jsonErro('Título e curso são obrigatórios.');

        if ($id > 0 || $acao === 'admin_modulos_editar') {
            if ($id <= 0) jsonErro('ID do módulo inválido.');
            $stmt = $db->prepare('UPDATE modulos SET curso_id=?, titulo=?, descricao=?, ordem=? WHERE id=?');
            $stmt->execute([$curso_id, $titulo, $descricao, $ordem, $id]);
            jsonOk(['mensagem' => 'Módulo atualizado.']);
        } else {
            $stmt = $db->prepare('INSERT INTO modulos (curso_id, titulo, descricao, ordem) VALUES (?, ?, ?, ?)');
            $stmt->execute([$curso_id, $titulo, $descricao, $ordem]);
            jsonOk(['mensagem' => 'Módulo criado.', 'id' => (int)$db->lastInsertId()]);
        }
        break;

    case 'admin_modulos_excluir':
        exigirAdmin();
        validarCsrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) jsonErro('ID inválido.');
        $db->prepare('DELETE FROM modulos WHERE id = ?')->execute([$id]);
        jsonOk(['mensagem' => 'Módulo excluído.']);
        break;

    case 'admin_aulas_listar':
        exigirAdmin();
        $moduloId = (int)($_GET['modulo_id'] ?? $_POST['modulo_id'] ?? 0);
        if ($moduloId > 0) {
            $stmt = $db->prepare('SELECT * FROM aulas WHERE modulo_id = ? ORDER BY ordem, id');
            $stmt->execute([$moduloId]);
        } else {
            $stmt = $db->query('SELECT * FROM aulas ORDER BY modulo_id, ordem, id');
        }
        jsonOk(['dados' => $stmt->fetchAll()]);
        break;

    case 'admin_aula_obter':
        exigirAdmin();
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $db->prepare('SELECT * FROM aulas WHERE id = ?');
        $stmt->execute([$id]);
        $aula = $stmt->fetch();
        if (!$aula) jsonErro('Aula não encontrada.');
        jsonOk(['dados' => $aula]);
        break;

    case 'admin_aulas_criar':
    case 'admin_aulas_editar':
        exigirAdmin();
        validarCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $modulo_id = (int)($_POST['modulo_id'] ?? 0);
        $titulo = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $conteudo = $_POST['conteudo'] ?? '';
        $arquivo_path = trim($_POST['arquivo_path'] ?? '');
        $video_url = trim($_POST['video_url'] ?? '');
        $imagem_path = trim($_POST['imagem_path'] ?? '');
        $duracao = (int)($_POST['duracao_minutos'] ?? 0);
        $ordem = (int)($_POST['ordem'] ?? 1);
        $tipo = trim($_POST['tipo'] ?? 'texto');

        if ($titulo === '' || $modulo_id <= 0) jsonErro('Título e módulo são obrigatórios.');

        if ($id > 0 || $acao === 'admin_aulas_editar') {
            if ($id <= 0) jsonErro('ID da aula inválido.');
            $stmt = $db->prepare("
                UPDATE aulas SET modulo_id=?, titulo=?, descricao=?, conteudo=?, arquivo_path=?,
                    video_url=?, imagem_path=?, duracao_minutos=?, ordem=?, tipo=? WHERE id=?
            ");
            $stmt->execute([$modulo_id, $titulo, $descricao, $conteudo, $arquivo_path, $video_url, $imagem_path, $duracao, $ordem, $tipo, $id]);
            jsonOk(['mensagem' => 'Aula atualizada.']);
        } else {
            $stmt = $db->prepare("
                INSERT INTO aulas (modulo_id, titulo, descricao, conteudo, arquivo_path, video_url, imagem_path, duracao_minutos, ordem, tipo)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$modulo_id, $titulo, $descricao, $conteudo, $arquivo_path, $video_url, $imagem_path, $duracao, $ordem, $tipo]);
            jsonOk(['mensagem' => 'Aula criada.', 'id' => (int)$db->lastInsertId()]);
        }
        break;

    case 'admin_aulas_excluir':
        exigirAdmin();
        validarCsrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) jsonErro('ID inválido.');
        $db->prepare('DELETE FROM aulas WHERE id = ?')->execute([$id]);
        jsonOk(['mensagem' => 'Aula excluída.']);
        break;

    case 'admin_tutoriais_listar':
        exigirAdmin();
        $stmt = $db->query("
            SELECT t.*, cat.nome AS categoria_nome
            FROM tutoriais t
            LEFT JOIN categorias cat ON cat.id = t.categoria_id
            ORDER BY t.id DESC
        ");
        jsonOk(['dados' => $stmt->fetchAll()]);
        break;

    case 'admin_tutoriais_criar':
    case 'admin_tutoriais_editar':
        exigirAdmin();
        validarCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $titulo = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $categoria_id = (int)($_POST['categoria_id'] ?? 0) ?: null;
        $duracao = (int)($_POST['duracao_minutos'] ?? 5);
        $conteudo = $_POST['conteudo'] ?? '';
        $imagem = trim($_POST['imagem'] ?? '');

        if ($titulo === '') jsonErro('Título é obrigatório.');

        if ($id > 0 || $acao === 'admin_tutoriais_editar') {
            if ($id <= 0) jsonErro('ID inválido.');
            $stmt = $db->prepare("
                UPDATE tutoriais SET titulo=?, descricao=?, categoria_id=?, duracao_minutos=?, conteudo=?, imagem=?
                WHERE id=?
            ");
            $stmt->execute([$titulo, $descricao, $categoria_id, $duracao, $conteudo, $imagem, $id]);
            jsonOk(['mensagem' => 'Tutorial atualizado.']);
        } else {
            $stmt = $db->prepare("
                INSERT INTO tutoriais (titulo, descricao, categoria_id, duracao_minutos, conteudo, imagem)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$titulo, $descricao, $categoria_id, $duracao, $conteudo, $imagem]);
            jsonOk(['mensagem' => 'Tutorial criado.', 'id' => (int)$db->lastInsertId()]);
        }
        break;

    case 'admin_tutoriais_excluir':
        exigirAdmin();
        validarCsrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) jsonErro('ID inválido.');
        $db->prepare('DELETE FROM tutoriais WHERE id = ?')->execute([$id]);
        jsonOk(['mensagem' => 'Tutorial excluído.']);
        break;

    case 'certificados_consultar':
        exigirLogin();
        $uid = usuarioId();
        $stmt = $db->prepare('SELECT id, curso_id, codigo_validacao, data_emissao, carga_horaria FROM certificados WHERE usuario_id = ?');
        $stmt->execute([$uid]);
        $certificados = $stmt->fetchAll();
        // Obter nomes dos cursos
        $cursos = [];
        foreach ($certificados as $c) {
            $stmt2 = $db->prepare('SELECT titulo FROM cursos WHERE id = ?');
            $stmt2->execute([$c['curso_id']]);
            $cursoTitulo = $stmt2->fetchColumn();
            $cursos[$c['id']] = ['curso_id' => $c['curso_id'], 'curso_titulo' => $cursoTitulo, 'data_emissao' => $c['data_emissao'], 'codigo_validacao' => $c['codigo_validacao'], 'carga_horaria' => $c['carga_horaria']];
        }
        jsonOk(['dados' => $cursos]);
        break;

    case 'certificados_baixar':
        exigirLogin();
        $uid = usuarioId();
        $id = (int)($_POST['certificado_id'] ?? 0);
        if ($id <= 0) jsonErro('ID do certificado inválido.');

        // Verificar se o certificado pertence ao usuário logado
        $stmt = $db->prepare('SELECT arquivo_pdf FROM certificados WHERE id = ? AND usuario_id = ?');
        $stmt->execute([$uid, $id]);
        $cert = $stmt->fetch();
        if (!$cert) jsonErro('Certificado não encontrado ou não pertence ao usuário.');

        $caminho = $cert['arquivo_pdf'];
        if (!file_exists($caminho)) jsonErro('Arquivo do certificado não encontrado no servidor.');

        // Headers for PDF download
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="certificado.pdf"');
        header('Content-Length: ' . filesize($caminho));
        readfile($caminho);
        exit;
        break;

    default:
        jsonErro('Ação inválida: ' . $acao);
}
