<?php
// Debug simples de encoding
$pdo = new PDO("mysql:host=127.0.0.1;dbname=AprendaJaDB;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $pdo->query("SELECT id, titulo, conteudo FROM aulas WHERE id = 41");
$lesson = $stmt->fetch(PDO::FETCH_ASSOC);

$conteudo = $lesson['conteudo'];
$titulo = $lesson['titulo'];

// Mostrar em hex
$hex = [];
for ($i = 0; $i < min(200, strlen($conteudo)); $i++) {
    $hex[] = sprintf("%02X", ord($conteudo[$i]));
}
echo "ID 41 - Título: $titulo\n";
echo "Conteúdo bytes hex: " . implode(' ', $hex) . "\n";
echo "Length: " . strlen($conteudo) . " bytes\n";

// Contar point
$qmarks = substr_count($conteudo, '?');
echo "Qmarks: $qmarks\n";

// Mostrar primeira linha do conteúdo
$lines = explode("\n", $conteudo);
echo "Primeira linha: " . substr($lines[0], 0, 80) . "\n";
?>