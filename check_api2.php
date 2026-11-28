<?php
// Check the API curso_detalhe endpoint responses
// We'll simulate what the frontend does

$db = new PDO("mysql:host=127.0.0.1;dbname=AprendaJaDB","root","");

// Get course 1 detail
$stmt = $db->prepare("SELECT * FROM cursos WHERE id = 1");
$stmt->execute();
$curso = $stmt->fetch();
echo "Course 1: " . $curso['titulo'] . " ID: " . $curso['id'] . "\n\n";

// Get modules and aulas for course 1 (like the API does)
$stmt = $db->prepare("SELECT * FROM modulos WHERE curso_id = 1 ORDER BY ordem, id");
$stmt->execute();
$modulos = $stmt->fetchAll();

echo "Course 1 modules:\n";
foreach ($modulos as $m) {
    echo "  Module ID: " . $m['id'] . " Titulo: " . $m['titulo'] . "\n";
    
    $stmtA = $db->prepare("SELECT * FROM aulas WHERE modulo_id = ? ORDER BY ordem, id");
    $stmtA->execute([$m['id']]);
    $aulas = $stmtA->fetchAll();
    
    echo "    Aulas count: " . count($aulas) . "\n";
    foreach ($aulas as $a) {
        echo "      Aula ID: " . $a['id'] . " Titulo: " . $a['titulo'];
        echo " Imagem: " . ($a['imagem_path'] ? $a['imagem_path'] : '(null)');
        echo "\n";
    }
}

// Now simulate comecarCurso logic
echo "\n--- Simulating comecarCurso for Course 1 ---\n";
$primeiroModulo = $modulos[0]; // Module ID 1
echo "First module: " . $primeiroModulo['titulo'] . " ID: " . $primeiroModulo['id'] . "\n";

// OLD way (problematic):
$old_way = isset($primeiroModulo['aulas']) ? count($primeiroModulo['aulas']) : "property not set";
echo "First module has 'aulas' property: " . ($old_way !== "property not set" ? $old_way . " aulas" : "NO") . "\n";

// Check if modulares[0].aulas exists from the API format
// The API puts aulas in $m['aulas'] after the foreach loop
// But the modulares variable might be structured differently

// Let's check what the actual API returns for curso_detalhe
$stmt = $db->prepare("SELECT * FROM cursos WHERE id = 1");
$stmt->execute();
$curso = $stmt->fetch();
// The API does: echo json_encode(array_merge(['sucesso' => true, 'dados' => $curso], $curso));
// So it returns both 'sucesso', 'dados', and all the curso fields

// Now check: does the frontend's aguardarModulos use data.modulos or something else?
echo "\n--- Checking actual module data structure ---\n";
$stmt = $db->prepare("SELECT * FROM modulos WHERE curso_id = 1 ORDER BY ordem, id");
$stmt->execute();
$modulos = $stmt->fetchAll();
$firstMod = $modulos[0];
print_r($firstMod);
?>