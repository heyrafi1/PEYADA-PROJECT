<?php
require_once(__DIR__ . "/../helpers.php");
require_once(__DIR__ . "/../models/Cashout.php");

needLogin("rider");
mustPost();
$method = post("method");
$account = post("account");
$amount = (int) post("amount");

$errors = [];
if (!in_array($method, ["bKash", "Nagad", "Bank"])) { $errors["method"] = "Please select a method"; }
$pattern = $method === "Bank" ? '/^[0-9]{10,16}$/' : '/^01[0-9]{9}$/';
if (!preg_match($pattern, $account)) { $errors["account"] = "Enter a valid account number"; }
if ($amount < 100) { $errors["amount"] = "Minimum cash out is Tk 100"; }
if (!isset($_POST["agree"])) { $errors["agree"] = "Please tick the box to continue"; }

if (!$errors && !cashoutCreate($_SESSION["user_id"], $method, $account, $amount)) { $errors["amount"] = "Not enough balance"; }
if ($errors) { fail("EarningsIndexController.php", $errors); }

$_SESSION["message"] = "Cash out requested.";
go("EarningsIndexController.php");
