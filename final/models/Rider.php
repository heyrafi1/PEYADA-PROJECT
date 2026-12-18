<?php
// Model: only database work
class Rider {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT u.name, u.phone, r.vehicle, r.plate, r.bio
            FROM users u JOIN riders r ON r.user_id = u.id WHERE u.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        // name and phone are in users, the rest is in riders
        $stmt = $this->pdo->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?");
        $stmt->execute([$data["name"], $data["phone"], $id]);

        $stmt = $this->pdo->prepare("UPDATE riders SET vehicle = ?, plate = ?, bio = ? WHERE user_id = ?");
        $stmt->execute([$data["vehicle"], $data["plate"], $data["bio"], $id]);
    }

    // called when a new rider signs up
    public function create($id, $vehicle) {
        $stmt = $this->pdo->prepare("INSERT INTO riders (user_id, vehicle) VALUES (?, ?)");
        $stmt->execute([$id, $vehicle]);
    }
}
