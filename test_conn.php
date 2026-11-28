<?php
$pdo = new PDO("mysql:host=localhost;dbname=AprendaJaDB;charset=utf8mb4", "root", "");
echo "Conexão OK\n";
$pdo = null;