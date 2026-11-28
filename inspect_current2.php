<?php
$lines = file("C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html");
for ($i = 358; $i < 385 && $i < count($lines); $i++) {
    echo ($i+1) . ": [" . $lines[$i] . "]\n";
}
?>