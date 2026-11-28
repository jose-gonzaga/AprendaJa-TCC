<?php
$conn = new PDO('mysql:host=localhost;dbname=aprendaja','root','');
$stmt = $conn->query('SELECT id, titulo, total_aulas FROM cursos');
while ($row = $stmt->fetch()) {
    echo $row['titulo'] . ' ID: ' . $row['id'] . ' Total: ' . $row['total_aulas'] . "\n";
}
?>