<?php
require_once(__DIR__ . "/../helpers.php");
require_once(__DIR__ . "/../models/Cashout.php");

needLogin("rider");
$id = $_SESSION["user_id"];
$_SESSION["earn"] = ["balance" => cashoutBalance($id), "history" => cashoutHistory($id)];
go("../views/rider_earnings.php");
