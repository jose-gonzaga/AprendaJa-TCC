<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=aprendaja', 'root', '');
    echo 'Connected: ' . $pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn() . ' usuarios' . PHP_EOL;
    echo $pdo->query('SELECT COUNT(*) FROM cursos')->fetchColumn() . ' cursos' . PHP_EOL;
    echo $pdo->query('SELECT COUNT(*) FROM modulos')->fetchColumn() . ' modulos' . PHP_EOL;
    echo $pdo->query('SELECT COUNT(*) FROM aulas')->fetchColumn() . ' aulas' . PHP_EOL;
    echo $pdo->query('SELECT COUNT(*) FROM favoritos')->fetchColumn() . ' favoritos' . PHP_EOL;
    echo $pdo->query('SELECT COUNT(*) FROM progresso')->fetchColumn() . ' progresso' . PHP_EOL;
    $stmt = $pdo->query('SELECT id, titulo, total_aulas FROM cursos ORDER BY id');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo $row['id'] . ' - ' . $row['titulo'] . ' - ' . $row['total_aulas'] . ' aulas' . PHP_EOL;
    }
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}