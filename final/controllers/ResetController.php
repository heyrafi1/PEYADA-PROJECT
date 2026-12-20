<?php
require_once(__DIR__ . "/../helpers.php");
require_once(__DIR__ . "/../models/User.php");

mustPost();
$row = resetFind($_SESSION["reset_key"] ?? "");
if (!$row) { go("ResetIndexController.php"); }

$errors = passwordErrors([]);
if ($errors) { fail("../views/reset.php", $errors); }

userSetPassword($row["user_id"], $_POST["password"]);
resetUseAll($row["user_id"]);
unset($_SESSION["reset_key"]);
$_SESSION["message"] = "Password changed.";
go("../views/reset.php");
