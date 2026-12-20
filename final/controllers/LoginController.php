<?php
require_once(__DIR__ . "/../helpers.php");
require_once(__DIR__ . "/../models/User.php");

mustPost();
$email = post("email");
$user = userByEmail($email);

if ($user && password_verify($_POST["password"] ?? "", $user["password_hash"])) {
    session_regenerate_id(true);
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["role"] = $user["role"];
    setcookie("email", $user["email"], time() + 7 * 86400, "", "", false, true);   // remember the email
    go($user["role"] === "rider" ? "DashboardIndexController.php" : "../views/change.php");
}
fail("../views/login.php", ["email" => "Wrong email or password"], ["email" => $email]);
