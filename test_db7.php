<?php
$conn = new PDO('mysql:host=localhost;dbname=aprendaja','root','');
$stmt = $conn->query("SELECT id, titulo, conteudo, HEX(conteudo) as hex_conteudo FROM aulas WHERE id = 28");
$aula = $stmt->fetch();
echo "ID: " . $aula['id'] . "\n";
echo "Titulo: " . $aula['titulo'] . "\n";
echo "Conteudo length: " . strlen($aula['conteudo']) . "\n";
echo "Conteudo:\n" . $aula['conteudo'] . "\n";
echo "\nHEX Conteudo:\n" . $aula['hex_conteudo'] . "\n";
// Check for any img-related content
$lower = strtolower($aula['conteudo']);
if (strpos($lower, 'img') !== false) echo "Contains 'img': YES\n";
else echo "Contains 'img': NO\n";
if (strpos($lower, 'src') !== false) echo "Contains 'src': YES\n";
else echo "Contains 'src': NO\n";
if (strpos($lower, 'http') !== false) echo "Contains 'http': YES\n";
else echo "Contains 'http': NO\n";
if (strpos($lower, 'word') !== false) echo "Contains 'word': YES\n";
else echo "Contains 'word': NO\n";
if (strpos($lower, 'Microsoft') !== false) echo "Contains 'Microsoft': YES\n";
else echo "Contains 'Microsoft': NO\n";
if (strpos($lower, 'image') !== false) echo "Contains 'image': YES\n";
else echo "Contains 'image': NO\n";
?>