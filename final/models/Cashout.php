<?php
// Model (Arpon): balance and cashouts table
require_once __DIR__ . "/../db.php";

function cashoutBalance($id) {
    return (int) q("SELECT balance FROM riders WHERE user_id = ?", [$id])->fetchColumn();
}
function cashoutHistory($id) {
    return q("SELECT * FROM cashouts WHERE rider_id = ? ORDER BY id DESC", [$id])->fetchAll(PDO::FETCH_ASSOC);
}
function cashoutCreate($id, $method, $account, $amount) {
    db()->beginTransaction();
    // the balance goes down only if there is enough money
    $done = q("UPDATE riders SET balance = balance - ? WHERE user_id = ? AND balance >= ?", [$amount, $id, $amount]);
    if ($done->rowCount() === 0) { db()->rollBack(); return false; }
    q("INSERT INTO cashouts (rider_id, method, account, amount) VALUES (?, ?, ?, ?)", [$id, $method, $account, $amount]);
    db()->commit();
    return true;
}
