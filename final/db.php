<?php
// one database connection, require it wherever the database is needed
$dsn  = "mysql:host=localhost;dbname=peyada;charset=utf8mb4";
$user = "root";
$pass = "";

$pdo = new PDO($dsn, $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
