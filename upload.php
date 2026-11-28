<?php
require_once __DIR__ . '/config.php';
sendNoCacheHeaders();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido']);
    exit;
}

if (!usuarioEhAdmin()) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado. Apenas administradores podem fazer upload.']);
    exit;
}

validarCsrf();

if (!isset($_FILES['arquivo']) || $_FILES['arquivo']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Nenhum arquivo enviado ou erro no upload.']);
    exit;
}

$file = $_FILES['arquivo'];
$tipo = $_POST['tipo'] ?? '';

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

if (!isset($config[$tipo])) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Tipo de arquivo inválido.']);
    exit;
}

$cfg = $config[$tipo];

if ($file['size'] > $cfg['max_size']) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Arquivo excede o tamanho máximo permitido.']);
    exit;
}

$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if (!in_array($ext, $cfg['ext'])) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Extensão de arquivo não permitida.']);
    exit;
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);
if (!in_array($mime, $cfg['mime'])) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Tipo MIME não permitido.']);
    exit;
}

$ext = $ext;
$nomeSeguro = bin2hex(random_bytes(8)) . '_' . time() . '.' . $ext;

$pastaDestino = __DIR__ . '/../uploads/' . $cfg['pasta'] . '/';
if (!is_dir($pastaDestino)) {
    mkdir($pastaDestino, 0755, true);
}

$caminhoCompleto = $pastaDestino . $nomeSeguro;

if (!move_uploaded_file($file['tmp_name'], $caminhoCompleto)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao mover arquivo.']);
    exit;
}

$caminhoRelativo = '/aprendaja/uploads/' . $cfg['pasta'] . '/' . $nomeSeguro;

echo json_encode([
    'sucesso' => true,
    'mensagem' => 'Upload realizado com sucesso.',
    'caminho' => $caminhoRelativo,
    'tipo' => $tipo
]);
