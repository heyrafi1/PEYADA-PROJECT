<?php
require_once(__DIR__ . "/../helpers.php");
require_once(__DIR__ . "/../models/Rider.php");

needLogin("rider");
mustPost();
$data = [];
foreach (["name", "phone", "vehicle", "plate", "bio"] as $field) { $data[$field] = post($field); }

$errors = [];
if (!preg_match('/^[A-Za-z .]{1,60}$/', $data["name"])) { $errors["name"] = "Name is required (letters and spaces only)"; }
if (!preg_match('/^01[0-9]{9}$/', $data["phone"])) { $errors["phone"] = "Mobile must be 11 digits and start with 01"; }
if (!in_array($data["vehicle"], ["Bicycle", "Motorbike", "Car"])) { $errors["vehicle"] = "Please select a vehicle"; }
elseif ($data["vehicle"] !== "Bicycle" && $data["plate"] === "") { $errors["plate"] = "Number plate is required for this vehicle"; }
if (strlen($data["plate"]) > 30) { $errors["plate"] = "Number plate is too long"; }
if (strlen($data["bio"]) > 150) { $errors["bio"] = "Bio can be 150 characters at most"; }
if (!isset($_POST["license"])) { $errors["license"] = "You must confirm your documents are valid"; }

if ($errors) { fail("ProfileIndexController.php", $errors, $data); }

riderUpdate($_SESSION["user_id"], $data);
$_SESSION["message"] = "Profile updated.";
go("ProfileIndexController.php");
