<?php
$conn = new PDO('mysql:host=localhost;dbname=aprendaja','root','');
$stmt = $conn->query('SELECT * FROM aulas ORDER BY id');
while ($row = $stmt->fetch()) {
    echo "Aula ID: " . $row['id'] . " - Titulo: " . $row['titulo'] . " - Modulo ID: " . $row['modulo_id'] . " - Ordem: " . $row['ordem'] . "\n";
}
?>