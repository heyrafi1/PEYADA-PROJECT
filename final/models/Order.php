<?php
// Model (Arpon): orders as the rider sees them (orders table is shared with Arafat)
require_once __DIR__ . "/../db.php";

function orderSearch($area, $type, $maxKm) {
    return q("SELECT * FROM orders WHERE status = 'Open'
              AND (? = 'all' OR area = ?) AND (? = 'all' OR type = ?) AND distance <= ?",
             [$area, $area, $type, $type, $maxKm])->fetchAll(PDO::FETCH_ASSOC);
}
function orderActive($rider) {
    return q("SELECT * FROM orders WHERE rider_id = ? AND status <> 'Delivered'", [$rider])->fetch(PDO::FETCH_ASSOC);
}
function orderAccept($id, $rider) {
    if (!orderActive($rider)) {
        q("UPDATE orders SET status = 'Accepted', rider_id = ? WHERE id = ? AND status = 'Open'", [$rider, $id]);
    }
}
function orderNext($rider) {
    $order = orderActive($rider);
    if (!$order) { return; }
    $after = ["Accepted" => "Picked up", "Picked up" => "On the way", "On the way" => "Delivered"];
    $new = $after[$order["status"]];
    db()->beginTransaction();
    $done = q("UPDATE orders SET status = ? WHERE id = ? AND status = ?", [$new, $order["id"], $order["status"]]);
    if ($new === "Delivered" && $done->rowCount() === 1) {
        q("UPDATE riders SET balance = balance + ? WHERE user_id = ?", [$order["fare"], $rider]);
    }
    db()->commit();
}
function orderStats($rider) {
    return q("SELECT COUNT(*) AS total, COALESCE(SUM(fare), 0) AS earned
              FROM orders WHERE rider_id = ? AND status = 'Delivered'", [$rider])->fetch(PDO::FETCH_ASSOC);
}
