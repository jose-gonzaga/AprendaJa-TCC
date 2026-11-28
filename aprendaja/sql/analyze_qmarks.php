<?php
// Analyze the nature of '?' in lesson content
$pdo = new PDO("mysql:host=127.0.0.1;dbname=AprendaJaDB;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $pdo->query("SELECT id, titulo, conteudo FROM aulas ORDER BY id");
$lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "ANALISE DE CARACTERES '?' EM CADA LIÇÃO\n";
echo "========================================\n\n";

foreach ($lessons as $lesson) {
    $id = $lesson['id'];
    $titulo = $lesson['titulo'];
    $conteudo = $lesson['conteudo'];
    
    // Total de '?' no conteúdo
    $total_qmarks = substr_count($conteudo, '?');
    
    // Contar '?' que estão no início de linhas (bullet points "? Exemplo", "? Atividade", "? Dica")
    $lines = explode("\n", $conteudo);
    $bullet_qmarks = 0;
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if (strpos($trimmed, '? Exemplo') === 0 || 
            strpos($trimmed, '? Atividade') === 0 || 
            strpos($trimmed, '? Dica') === 0) {
            $bullet_qmarks++;
        }
    }
    
    // '?' de encoding corrompido (os restantes)
    $encoding_qmarks = $total_qmarks - $bullet_qmarks;
    
    // Verificar se há acentos (caracteres > 127 em UTF-8 são seqüências de 2+ bytes)
    // Em vez de verificar byte a byte, verificamos se o título tem chars > 127
    $has_accented_chars = false;
    for ($i = 0; $i < strlen($titulo); $i++) {
        $c = $titulo[$i];
        if (ord($c) > 127) {
            $has_accented_chars = true;
            break;
        }
    }
    
    echo "ID $id: {$titulo}\n";
    echo "  Total '?': $total_qmarks\n";
    echo "  '?' Bullet points (início de linha): $bullet_qmarks\n";
    echo "  '?' Encoding corrompido: $encoding_qmarks\n";
    echo "  Título tem acentos: " . ($has_accented_chars ? "SIM" : "NÃO") . "\n";
    echo "\n";
}

// Agora verificar um conteúdo específico detalhadamente - ID 41 (Phishing e Golpes)
echo "=== DE VERIFICAÇÃO DETALHADA - ID 41 ===\n";
$id = 41;
$lesson = $lessons[$id - 28]; // 0-indexed a partir de 28
$conteudo = $lesson['conteudo'];
$titulo = $lesson['titulo'];

// Mostrar primeira parte do conteúdo
$lines = explode("\n", $conteudo);
echo "Título: $titulo\n";
echo "Primeiras 3 linhas do conteúdo:\n";
for ($i = 0; $i < min(3, count($lines)); $i++) {
    echo "  Linha $i: " . substr($lines[$i], 0, 80) . "\n";
}

// Contar '?' por linha
echo "\nContagem de '?' por linha (primeiras 10 linhas):\n";
for ($i = 0; $i < min(10, count($lines)); $i++) {
    $q_in_line = substr_count($lines[$i], '?');
    if ($q_in_line > 0) {
        echo "  Linha $i: $q_in_line '?' - " . substr($lines[$i], 0, 60) . "\n";
    }
}

echo "\n=== Verificação API ===\n";
// Testar API
$ch = curl_init("http://localhost/aprendaja/php/api.php?acao=listar_aulas&curso_id=1");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept-Charset: utf-8']);
$api_result = curl_exec($ch);
curl_close($ch);

$api_data = json_decode($api_result, true);
if ($api_data && $api_data['sucesso'] && isset($api_data['dados'])) {
    // Buscar aula ID 41
    foreach ($api_data['dados'] as $api_lesson) {
        if ($api_lesson['id'] == 41) {
            echo "API - Título: " . $api_lesson['titulo'] . "\n";
            echo "API - Conteúdo length: " . strlen($api_lesson['conteudo']) . " bytes\n";
            echo "API - Primeiros 100 chars: " . substr($api_lesson['conteudo'], 0, 100) . "\n";
            break;
        }
    }
}

echo "\n=== CONCLUSÃO ===\n";
$total_encoding_issues = 0;
foreach ($lessons as $l) {
    $lines = explode("\n", $l['conteudo']);
    $bullet_q = 0;
    foreach ($lines as $line) {
        if (strpos(trim($line), '? Exemplo') === 0 || strpos(trim($line), '? Atividade') === 0 || strpos(trim($line), '? Dica') === 0) {
            $bullet_q++;
        }
    }
    $enc_q = substr_count($l['conteudo'], '?') - $bullet_q;
    if ($enc_q > 0) {
        $total_encoding_issues++;
        echo "Lição {$l['id']}: {$enc_q} '?' de encoding corrompido\n";
    }
}
echo "Total de lições com '?' de encoding corrompido: $total_encoding_issues de " . count($lessons) . "\n";
?>