<?php
// Model (Imran): queries for users and password_resets
class User {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    private function run($sql, $values) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($values);
        return $stmt;
    }
    public function findByEmail($email) {
        return $this->run("SELECT * FROM users WHERE email = ?", [$email])->fetch(PDO::FETCH_ASSOC);
    }
    public function findById($id) {
        return $this->run("SELECT * FROM users WHERE id = ?", [$id])->fetch(PDO::FETCH_ASSOC);
    }
    public function create($name, $email, $phone, $password, $role) {
        $this->run("INSERT INTO users (name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)",
            [$name, $email, $phone, password_hash($password, PASSWORD_DEFAULT), $role]);
        return $this->pdo->lastInsertId();
    }
    public function setPassword($id, $password) {
        $this->run("UPDATE users SET password_hash = ? WHERE id = ?", [password_hash($password, PASSWORD_DEFAULT), $id]);
    }
    public function addReset($userId, $token) {
        $this->run("INSERT INTO password_resets (user_id, token_hash, expires_at)
            VALUES (?, ?, NOW() + INTERVAL 30 MINUTE)", [$userId, hash("sha256", $token)]);
    }
    public function findReset($token) {
        return $this->run("SELECT * FROM password_resets WHERE token_hash = ? AND used = 0 AND expires_at > NOW()",
            [hash("sha256", $token)])->fetch(PDO::FETCH_ASSOC);
    }
    public function useResets($userId) {
        $this->run("UPDATE password_resets SET used = 1 WHERE user_id = ?", [$userId]);
    }
}
