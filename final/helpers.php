<?php
session_start();
function e($t) { return htmlspecialchars($t ?? ""); }
function post($k) { return trim($_POST[$k] ?? ""); }
if (empty($_SESSION["token"])) { $_SESSION["token"] = bin2hex(random_bytes(16)); }  // CSRF token
if ($_SERVER["REQUEST_METHOD"] === "POST" && !hash_equals($_SESSION["token"], $_POST["token"] ?? "")) {
    die("Invalid request.");
}
