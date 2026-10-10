<?php
$ports = [3306,3307,3308];
foreach($ports as $p){
    $pdo = @new PDO("mysql:host=127.0.0.1;port=$p;dbname=aprendaja;charset=utf8mb4", "root", "");
    if($pdo){
        echo "Port $p OK\n";
        break;
    } else {
        echo "Port $p failed\n";
    }
}