<?php
// Verificar se o rebuild funcionou - conferir acentos e '?' de bullet vs encoding
$pdo = new PDO("mysql:host=127.0.0.1;dbname=AprendaJaDB;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $pdo->query("SELECT id, titulo, conteudo FROM aulas WHERE id IN (28, 36, 49) ORDER BY id");
$lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($lessons as $lesson) {
    $id = $lesson['id'];
    $titulo = $lesson['titulo'];
    $conteudo = $lesson['conteudo'];
    
    // Contar '?' totais
    $total_qmarks = substr_count($conteudo, '?');
    
    // Remover os '?' que são bullet points (no início de linhas)
    // Os bullet points no meu formato aparecem como "? Exemplo" no início
    // Vamos contar '?' que NÃO estão no início de linhas
    $lines = explode("\n", $conteudo);
    $bullet_qmarks = 0;
    foreach ($lines as $line) {
        if (strpos($line, '? Exemplo') === 0 || strpos($line, '? Atividade') === 0 || strpos($line, '? Dica') === 0) {
            $bullet_qmarks++;
        }
    }
    $real_qmarks = $total_qmarks - $bullet_qmarks;
    
    echo "ID $id - {$titulo}\n";
    echo "  Total de '?': $total_qmarks\n";
    echo "  '?' de bullet points: $bullet_qmarks\n";
    echo "  '?' de encoding (deveria ser 0): $real_qmarks\n";
    
    // Mostrar se há acentos verificando caracteres com código > 127
    $has_accented = false;
    for ($i = 0; $i < strlen($conteudo); $i++) {
        $c = $conteudo[$i];
        if (ord($c) > 127) {
            $has_accented = true;
            break;
        }
    }
    echo "  Tem acentos/chares especiais: " . ($has_accented ? "SIM" : "NÃO") . "\n";
    echo "\n";
}
?>