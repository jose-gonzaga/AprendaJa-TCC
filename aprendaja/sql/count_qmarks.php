<?php
// Contar aulas com '?' gravado literalmente
$pdo = new PDO("mysql:host=127.0.0.1;dbname=AprendaJaDB;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $pdo->query("SELECT id, titulo, conteudo FROM aulas ORDER BY id");
$lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);

$with_qmarks = 0;
foreach ($lessons as $lesson) {
    $id = $lesson['id'];
    $conteudo = $lesson['conteudo'];
    $qmarks = substr_count($conteudo, '?');
    if ($qmarks > 0) {
        $with_qmarks++;
        echo "ID $id - Título: " . substr($lesson['titulo'], 0, 40) . "... - Qmarks: $qmarks\n";
    }
}

echo "\nTotal de aulas com '?' gravado literalmente: $with_qmarks de " . count($lessons) . "\n";
?>