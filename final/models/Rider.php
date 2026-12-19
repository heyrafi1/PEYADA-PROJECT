<?php
// Model (Arpon): riders table
require_once __DIR__ . "/../db.php";

function riderFind($id) {
    return q("SELECT u.name, u.phone, r.vehicle, r.plate, r.bio
              FROM users u JOIN riders r ON r.user_id = u.id WHERE u.id = ?", [$id])->fetch(PDO::FETCH_ASSOC);
}
function riderUpdate($id, $data) {
    // name and phone live in users, the rest in riders
    q("UPDATE users SET name = ?, phone = ? WHERE id = ?", [$data["name"], $data["phone"], $id]);
    q("UPDATE riders SET vehicle = ?, plate = ?, bio = ? WHERE user_id = ?",
      [$data["vehicle"], $data["plate"], $data["bio"], $id]);
}
function riderCreate($id, $vehicle) {
    q("INSERT INTO riders (user_id, vehicle) VALUES (?, ?)", [$id, $vehicle]);
}
