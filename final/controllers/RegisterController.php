<?php
require_once(__DIR__ . "/../helpers.php");
require_once(__DIR__ . "/../models/User.php");
require_once(__DIR__ . "/../models/Rider.php");

mustPost();
$errors = [];
$role = post("role");
$email = post("email");

if (!in_array($role, ["customer", "rider"])) { $errors["role"] = "Please select an option"; }
if (!preg_match('/^[A-Za-z .]{1,60}$/', post("name"))) { $errors["name"] = "Name is required (letters and spaces only)"; }
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) { $errors["email"] = "Enter a valid email"; }
elseif (userByEmail($email)) { $errors["email"] = "This email already has an account"; }
if (!preg_match('/^01[0-9]{9}$/', post("phone"))) { $errors["phone"] = "Mobile must be 11 digits and start with 01"; }
if ($role === "rider" && !in_array(post("vehicle"), ["Bicycle", "Motorbike", "Car"])) { $errors["vehicle"] = "Riders must select a vehicle"; }
$errors = passwordErrors($errors);

if ($errors) {
    fail("../views/register.php", $errors, ["role" => $role, "name" => post("name"), "email" => $email, "phone" => post("phone"), "vehicle" => post("vehicle")]);
}

db()->beginTransaction();
$id = userCreate(post("name"), $email, post("phone"), $_POST["password"], $role);
if ($role === "rider") { riderCreate($id, post("vehicle")); }
db()->commit();

$_SESSION["message"] = "Account created. You can now log in.";
go("../views/login.php");
