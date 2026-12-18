<?php
// Model (Arpon): orders as the rider sees them
class Order {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    private function run($sql, $values) {
        $s = $this->pdo->prepare($sql);
        $s->execute($values);
        return $s;
    }
    public function search($area, $type, $maxKm) {
        return $this->run("SELECT * FROM orders WHERE status = 'Open'
            AND (? = 'all' OR area = ?) AND (? = 'all' OR type = ?) AND distance <= ?",
            [$area, $area, $type, $type, $maxKm])->fetchAll(PDO::FETCH_ASSOC);
    }
    public function active($rider) {
        return $this->run("SELECT * FROM orders WHERE rider_id = ? AND status <> 'Delivered'", [$rider])->fetch(PDO::FETCH_ASSOC);
    }
    public function accept($id, $rider) {
        if (!$this->active($rider)) {
            $this->run("UPDATE orders SET status = 'Accepted', rider_id = ? WHERE id = ? AND status = 'Open'", [$rider, $id]);
        }
    }
    public function next($rider) {
        $order = $this->active($rider);
        if (!$order) { return; }
        $after = ["Accepted" => "Picked up", "Picked up" => "On the way", "On the way" => "Delivered"];
        $new = $after[$order["status"]];
        $this->pdo->beginTransaction();
        $s = $this->run("UPDATE orders SET status = ? WHERE id = ? AND status = ?", [$new, $order["id"], $order["status"]]);
        if ($new === "Delivered" && $s->rowCount() === 1) {
            $this->run("UPDATE riders SET balance = balance + ? WHERE user_id = ?", [$order["fare"], $rider]);
        }
        $this->pdo->commit();
    }
    public function stats($rider) {
        return $this->run("SELECT COUNT(*) AS total, COALESCE(SUM(fare), 0) AS earned
            FROM orders WHERE rider_id = ? AND status = 'Delivered'", [$rider])->fetch(PDO::FETCH_ASSOC);
    }
}
