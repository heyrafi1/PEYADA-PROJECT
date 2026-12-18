<?php
// Model (Arpon): balance and cash out history
class Cashout {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function balance($id) {
        $s = $this->pdo->prepare("SELECT balance FROM riders WHERE user_id = ?");
        $s->execute([$id]);
        return (int) $s->fetchColumn();
    }
    public function history($id) {
        $s = $this->pdo->prepare("SELECT * FROM cashouts WHERE rider_id = ? ORDER BY id DESC");
        $s->execute([$id]);
        return $s->fetchAll(PDO::FETCH_ASSOC);
    }
    public function create($id, $method, $account, $amount) {
        $this->pdo->beginTransaction();
        // balance goes down only if there is enough money
        $s = $this->pdo->prepare("UPDATE riders SET balance = balance - ? WHERE user_id = ? AND balance >= ?");
        $s->execute([$amount, $id, $amount]);
        if ($s->rowCount() === 0) { $this->pdo->rollBack(); return false; }
        $s = $this->pdo->prepare("INSERT INTO cashouts (rider_id, method, account, amount) VALUES (?, ?, ?, ?)");
        $s->execute([$id, $method, $account, $amount]);
        $this->pdo->commit();
        return true;
    }
}
