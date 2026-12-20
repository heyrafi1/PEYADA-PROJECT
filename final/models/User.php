<?php
// Model (Imran): users and password_resets
require_once __DIR__ . "/../db.php";

function userByEmail($email) {
    return q("SELECT * FROM users WHERE email = ?", [$email])->fetch(PDO::FETCH_ASSOC);
}
function userById($id) {
    return q("SELECT * FROM users WHERE id = ?", [$id])->fetch(PDO::FETCH_ASSOC);
}
function userCreate($name, $email, $phone, $password, $role) {
    q("INSERT INTO users (name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)",
      [$name, $email, $phone, password_hash($password, PASSWORD_DEFAULT), $role]);
    return db()->lastInsertId();
}
function userSetPassword($id, $password) {
    q("UPDATE users SET password_hash = ? WHERE id = ?", [password_hash($password, PASSWORD_DEFAULT), $id]);
}
function resetAdd($userId, $token) {
    q("INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, NOW() + INTERVAL 30 MINUTE)",
      [$userId, hash("sha256", $token)]);
}
function resetFind($token) {
    return q("SELECT * FROM password_resets WHERE token_hash = ? AND used = 0 AND expires_at > NOW()",
             [hash("sha256", $token)])->fetch(PDO::FETCH_ASSOC);
}
function resetUseAll($userId) {
    q("UPDATE password_resets SET used = 1 WHERE user_id = ?", [$userId]);
}
