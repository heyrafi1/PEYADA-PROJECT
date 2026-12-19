<?php
// small functions used by every controller and view
if (session_status() === PHP_SESSION_NONE) { session_start(); }

function e($text) { return htmlspecialchars($text ?? ""); }
function post($key) { return trim($_POST[$key] ?? ""); }
function go($url) { header("Location: $url"); exit; }

// read a value from the session once and remove it (messages, errors)
function flash($key) {
    $value = $_SESSION[$key] ?? "";
    unset($_SESSION[$key]);
    return $value;
}

// CSRF token: every form sends it, every controller checks it
function token() {
    if (empty($_SESSION["token"])) { $_SESSION["token"] = bin2hex(random_bytes(16)); }
    return $_SESSION["token"];
}
function mustPost() {
    if ($_SERVER["REQUEST_METHOD"] !== "POST" || !hash_equals(token(), $_POST["token"] ?? "")) {
        die("Invalid request.");
    }
}

// only logged in users (and only the right role) can pass
function needLogin($role = null) {
    if (!isset($_SESSION["user_id"])) { go("../controllers/LoginIndexController.php"); }
    if ($role !== null && $_SESSION["role"] !== $role) { die("Not allowed."); }
}

// go back to a page with error messages and the old input
function fail($url, $errors, $old = []) {
    $_SESSION["errors"] = $errors;
    $_SESSION["old"] = $old;
    go($url);
}

function passwordErrors($errors) {
    if (strlen($_POST["password"] ?? "") < 8) { $errors["password"] = "Password must be at least 8 characters"; }
    if (($_POST["password"] ?? "") !== ($_POST["confirm"] ?? "")) { $errors["confirm"] = "Passwords do not match"; }
    return $errors;
}

// one form row (label, input, red error)
function field($name, $label, $type, $errors, $old = []) {
    $value = $type === "password" ? "" : e($old[$name] ?? "");
    echo '<div class="form-row"><label for="' . $name . '">' . $label . '</label>'
       . '<input type="' . $type . '" id="' . $name . '" name="' . $name . '" value="' . $value . '">'
       . '<span class="error">' . e($errors[$name] ?? "") . '</span></div>';
}
