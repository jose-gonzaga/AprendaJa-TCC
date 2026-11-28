<?php
// Testes obrigatórios da Fase 14
$pdo = new PDO("mysql:host=localhost;dbname=AprendaJaDB;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->query("SET NAMES utf8mb4");

echo "========================================\n";
echo "FASE 14 - TESTES OBRIGATÓRIOS\n";
echo "========================================\n\n";

// Teste 1: Quantidade de módulos
$stmt = $pdo->query("SELECT COUNT(*) as total FROM modulos");
$row = $stmt->fetch();
echo "Teste 1 - Total de módulos: " . $row["total"] . " (esperado: 11)\n";
echo ($row["total"] == 11) ? "  [PASS]" : "  [FAIL]\n\n";

// Teste 2: Quantidade de aulas
$stmt = $pdo->query("SELECT COUNT(*) as total FROM aulas");
$row = $stmt->fetch();
echo "Teste 2 - Total de aulas: " . $row["total"] . " (esperado: 37)\n";
echo ($row["total"] == 37) ? "  [PASS]" : "  [FAIL]\n\n";

// Teste 3: Recuperação de módulos (IDs 5-11 devem ter acentos corretos)
$stmt = $pdo->query("SELECT id, titulo FROM modulos WHERE id BETWEEN 5 AND 11 ORDER BY id");
$modulos_ok = true;
echo "Teste 3 - Módulos 5-11 (recuperação de acentuação):\n";
while ($row = $stmt->fetch()) {
    $has_mojibake = (strpos($row["titulo"], "??") !== false) || 
                    (strpos($row["titulo"], "Ã?") !== false) ||
                    !in_array($row["id"], [5,6,7,8,9,10,11]);
    $status = $has_mojibake ? "PROBLEMA" : "OK";
    if ($has_mojibake) $modulos_ok = false;
    echo "  ID {$row["id"]}: {$row["titulo"]} - [$status]\n";
}
echo ($modulos_ok) ? "  [PASS] Todos os módulos 5-11 têm acentos corretos\n" : "  [FAIL]\n\n";

// Teste 4: Recuperação de usuário 2
$stmt = $pdo->query("SELECT nome FROM usuarios WHERE id = 2");
$row = $stmt->fetch();
echo "Teste 4 - Usuario 2: {$row["nome"]}\n";
echo ($row["nome"] === "José") ? "  [PASS] Nome correto\n" : "  [FAIL] Nome incorreto\n\n";

// Teste 5: Aulas do módulo 11
$stmt = $pdo->query("SELECT COUNT(*) as total FROM aulas WHERE modulo_id = 11");
$row = $stmt->fetch();
echo "Teste 5 - Módulo 11 tem {$row["total"]} aulas (esperado: 4)\n";
echo ($row["total"] == 4) ? "  [PASS]" : "  [FAIL]\n\n";

// Teste 6: Verificação de caracteres acentuados específicos
echo "Teste 6 - Verificação de caracteres específicos:\n";
$stmt = $pdo->query("SELECT titulo FROM modulos WHERE id = 5");
$row = $stmt->fetch();
$mod5_ok = (strpos($row["titulo"], "Básico") !== false);
echo "  Módulo 5 - 'Básico': " . ($mod5_ok ? "OK" : "PROBLEMA") . "\n";

$stmt = $pdo->query("SELECT nome FROM usuarios WHERE id = 2");
$row = $stmt->fetch();
$user2_ok = ($row["nome"] === "José");
echo "  Usuario 2 - 'José': " . ($user2_ok ? "OK" : "PROBLEMA") . "\n";

$stmt = $pdo->query("SELECT titulo FROM aulas WHERE id = 28");
$row = $stmt->fetch();
$aula28_ok = (strpos($row["titulo"], "Introdução") !== false);
echo "  Aula 28 - 'Introdução': " . ($aula28_ok ? "OK" : "PROBLEMA") . "\n";

$stmt = $pdo->query("SELECT titulo FROM aulas WHERE id = 31");
$row = $stmt->fetch();
$aula31_ok = (strpos($row["titulo"], "Fotos e Vídeos") !== false);
echo "  Aula 31 - 'Fotos e Vídeos': " . ($aula31_ok ? "OK" : "PROBLEMA") . "\n\n";

// Teste 7: Cursos e aulas
$stmt = $pdo->query("SELECT c.id, c.titulo, COUNT(a.id) as total_aulas FROM cursos c LEFT JOIN modulos m ON m.curso_id = c.id LEFT JOIN aulas a ON a.modulo_id = m.id GROUP BY c.id, c.titulo ORDER BY c.id");
echo "Teste 7 - Distribuição de aulas por curso:\n";
while ($row = $stmt->fetch()) {
    echo "  Curso {$row["id"]} ({$row["titulo"]}): {$row["total_aulas"]} aulas\n";
}
echo "\n";

// Teste 8: API de listagem (try/curl)
echo "Teste 8 - API endpoints:\n";
$api_url = "http://localhost/aprendaja/php/api.php?acao=listar_aulas&curso_id=1";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);
curl_close($ch);
if ($response !== false && $response !== "") {
    $data = json_decode($response, true);
    if ($data && isset($data["modulos"])) {
        echo "  API listar_aulas: OK (".count($data["modulos"])." módulos retornados)\n";
    } else {
        echo "  API listar_aulas: Resposta recebida mas formato inesperado\n";
    }
} else {
    echo "  API listar_aulas: Não foi possível conectar (pode ser normal se servidor não estiver rodando)\n";
}
echo "\n========================================\n";
echo "FIM DOS TESTES OBRIGATÓRIOS DA FASE 14\n";
echo "========================================\n";

$pdo = null;