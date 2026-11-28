<?php
$conn = new PDO('mysql:host=localhost;dbname=aprendaja','root','');
$stmt = $conn->query('SELECT * FROM modulos ORDER BY id');
while ($row = $stmt->fetch()) {
    echo "Modulo ID: " . $row['id'] . " - Titulo: " . $row['titulo'] . " - Curso ID: " . $row['curso_id'] . " - Ordem: " . $row['ordem'] . "\n";
}
?>