<?php
// Test API listar_aulas for each course
$db = new PDO("mysql:host=127.0.0.1;dbname=AprendaJaDB","root","");

// Course 1 - should have modulos 1-5 and aulas starting from ID 49
echo "=== CURSO 1 ===\n";
$stmt = $db->prepare("SELECT * FROM modulos WHERE curso_id = 1 ORDER BY ordem, id");
$stmt->execute();
$modulos = $stmt->fetchAll();
echo "Modulos count: " . count($modulos) . "\n";
foreach ($modulos as $m) {
    echo "Modulo ID: " . $m['id'] . " Titulo: " . $m['titulo'] . "\n";
    $stmtA = $db->prepare("SELECT * FROM aulas WHERE modulo_id = ? ORDER BY ordem, id");
    $stmtA->execute([$m['id']]);
    $aulas = $stmtA->fetchAll();
    echo "  Aulas: " . count($aulas) . "\n";
    foreach ($aulas as $a) {
        echo "    Aula ID: " . $a['id'] . " Titulo: " . $a['titulo'] . " Modulo: " . $a['modulo_id'];
        if (!empty($a['imagem_path'])) echo " Imagem: " . $a['imagem_path'];
        if (!empty($a['video_url'])) echo " Video: " . $a['video_url'];
        echo "\n";
    }
}

// Course 2 - WhatsApp
echo "\n=== CURSO 2 ===\n";
$stmt = $db->prepare("SELECT * FROM modulos WHERE curso_id = 2 ORDER BY ordem, id");
$stmt->execute();
$modulos = $stmt->fetchAll();
echo "Modulos count: " . count($modulos) . "\n";
foreach ($modulos as $m) {
    echo "Modulo ID: " . $m['id'] . " Titulo: " . $m['titulo'] . "\n";
    $stmtA = $db->prepare("SELECT * FROM aulas WHERE modulo_id = ? ORDER BY ordem, id");
    $stmtA->execute([$m['id']]);
    $aulas = $stmtA->fetchAll();
    echo "  Aulas: " . count($aulas) . "\n";
    foreach ($aulas as $a) {
        echo "    Aula ID: " . $a['id'] . " Titulo: " . $a['titulo'] . " Modulo: " . $a['modulo_id'];
        if (!empty($a['imagem_path'])) echo " Imagem: " . $a['imagem_path'];
        if (!empty($a['video_url'])) echo " Video: " . $a['video_url'];
        echo "\n";
    }
}

// Course 3
echo "\n=== CURSO 3 ===\n";
$stmt = $db->prepare("SELECT * FROM modulos WHERE curso_id = 3 ORDER BY ordem, id");
$stmt->execute();
$modulos = $stmt->fetchAll();
echo "Modulos count: " . count($modulos) . "\n";
foreach ($modulos as $m) {
    echo "Modulo ID: " . $m['id'] . " Titulo: " . $m['titulo'] . "\n";
    $stmtA = $db->prepare("SELECT * FROM aulas WHERE modulo_id = ? ORDER BY ordem, id");
    $stmtA->execute([$m['id']]);
    $aulas = $stmtA->fetchAll();
    echo "  Aulas: " . count($aulas) . "\n";
    foreach ($aulas as $a) {
        echo "    Aula ID: " . $a['id'] . " Titulo: " . $a['titulo'] . " Modulo: " . $a['modulo_id'];
        if (!empty($a['imagem_path'])) echo " Imagem: " . $a['imagem_path'];
        if (!empty($a['video_url'])) echo " Video: " . $a['video_url'];
        echo "\n";
    }
}

// Course 4
echo "\n=== CURSO 4 ===\n";
$stmt = $db->prepare("SELECT * FROM modulos WHERE curso_id = 4 ORDER BY ordem, id");
$stmt->execute();
$modulos = $stmt->fetchAll();
echo "Modulos count: " . count($modulos) . "\n";
foreach ($modulos as $m) {
    echo "Modulo ID: " . $m['id'] . " Titulo: " . $m['titulo'] . "\n";
    $stmtA = $db->prepare("SELECT * FROM aulas WHERE modulo_id = ? ORDER BY ordem, id");
    $stmtA->execute([$m['id']]);
    $aulas = $stmtA->fetchAll();
    echo "  Aulas: " . count($aulas) . "\n";
    foreach ($aulas as $a) {
        echo "    Aula ID: " . $a['id'] . " Titulo: " . $a['titulo'] . " Modulo: " . $a['modulo_id'];
        if (!empty($a['imagem_path'])) echo " Imagem: " . $a['imagem_path'];
        if (!empty($a['video_url'])) echo " Video: " . $a['video_url'];
        echo "\n";
    }
}
?>