<?php
require_once(__DIR__ . "/../helpers.php");
require_once(__DIR__ . "/../models/Order.php");

needLogin("rider");
$id = $_SESSION["user_id"];
$_SESSION["dash"] = ["stats" => orderStats($id), "active" => orderActive($id), "online" => isset($_SESSION["online"]), "area" => $_SESSION["online_area"] ?? ""];
go("../views/rider_dashboard.php");
