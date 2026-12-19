<?php
// one database connection and one helper to run a query
function db() {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO("mysql:host=localhost;dbname=peyada;charset=utf8mb4", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    return $pdo;
}

function q($sql, $values = []) {
    $stmt = db()->prepare($sql);
    $stmt->execute($values);
    return $stmt;
}
