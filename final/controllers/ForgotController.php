<?php
require_once(__DIR__ . "/../helpers.php");
require_once(__DIR__ . "/../models/User.php");

mustPost();
$user = userByEmail(post("email"));
if (!$user) {
    fail("../views/forgot.php", ["email" => "No account with this email"], ["email" => post("email")]);
}
$token = bin2hex(random_bytes(16));
resetAdd($user["id"], $token);
// there is no mail server, so the link is shown on the page
$_SESSION["link"] = "../controllers/ResetIndexController.php?key=" . $token;
go("../views/forgot.php");
