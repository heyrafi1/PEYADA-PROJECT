<?php
require_once(__DIR__ . "/../helpers.php");
require_once(__DIR__ . "/../models/User.php");

needLogin();
mustPost();
$user = userById($_SESSION["user_id"]);
$errors = [];
if (!password_verify($_POST["old"] ?? "", $user["password_hash"])) { $errors["old"] = "Current password is wrong"; }
$errors = passwordErrors($errors);
if ($errors) { fail("../views/change.php", $errors); }

userSetPassword($user["id"], $_POST["password"]);
$_SESSION["message"] = "Your password was changed.";
go("../views/change.php");
