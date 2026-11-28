<?php
$pdo = new PDO("mysql:host=localhost;dbname=AprendaJaDB;charset=utf8mb4", "root", "");

// Listar tabelas
echo "Tabelas:\n";
$result = $pdo->query("SHOW TABLES");
while ($row = $result->fetch()) {
    echo "  - " . $row[0] . "\n";
}

// Contar aulas
echo "\nTotal de aulas:\n";
$stmt = $pdo->query("SELECT COUNT(*) as total FROM aulas");
$row = $stmt->fetch();
echo "  Total: " . $row['total'] . "\n";

// Aulas por módulo
echo "\nAulas por módulo:\n";
$stmt = $pdo->query("SELECT modulo_id, COUNT(*) as qtd FROM aulas GROUP BY modulo_id ORDER BY modulo_id");
while ($row = $stmt->fetch()) {
    echo "  Módulo " . $row['modulo_id'] . ": " . $row['qtd'] . " aulas\n";
}

// Módulos 5-11
echo "\nMódulos 5-11:\n";
$stmt = $pdo->query("SELECT id, titulo FROM modulos WHERE id BETWEEN 5 AND 11 ORDER BY id");
while ($row = $stmt->fetch()) {
    echo "  ID " . $row['id'] . ": " . $row['titulo'] . "\n";
}

// Usuario 2
echo "\nUsuario 2:\n";
$stmt = $pdo->query("SELECT id, nome FROM usuarios WHERE id = 2");
$row = $stmt->fetch();
echo "  ID " . $row['id'] . " - " . $row['nome'] . "\n";

// Cursos e módulos
echo "\nCursos e módulos:\n";
$stmt = $pdo->query("SELECT c.id, c.titulo, COUNT(a.id) as total_aulas FROM cursos c LEFT JOIN modulos m ON m.curso_id = c.id LEFT JOIN aulas a ON a.modulo_id = m.id GROUP BY c.id, c.titulo ORDER BY c.id");
while ($row = $stmt->fetch()) {
    echo "  Curso " . $row['id'] . ": " . $row['titulo'] . " - " . $row['total_aulas'] . " aulas\n";
}

$pdo = null;