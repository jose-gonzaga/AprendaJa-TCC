<?php
$lines = file("C:\\xampp\\htdocs\\aprendaja\\html\\curso-detalhe.html");
$start = 416; // 0-based, line 417
$end = 446; // exclusive

echo "EXTRACTING lines " . ($start+1) . " to " . $end . ":\n";
for($i=$start;$i<$end && $i<count($lines);$i++){
    echo "Line " . ($i+1) . ": " . $lines[$i] . "\n";
}
?>