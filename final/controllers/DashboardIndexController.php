<?php
require_once(__DIR__ . "/../helpers.php");
require_once(__DIR__ . "/../models/Order.php");

needLogin("rider");
$id = $_SESSION["user_id"];

// order search (normal GET form)
$type = $_GET["type"] ?? "all";
$km = $_GET["maxKm"] ?? "";
$maxKm = $km === "" ? 50 : $km;
$kmError = (!is_numeric($maxKm) || $maxKm < 1 || $maxKm > 50) ? "Distance must be between 1 and 50 km" : "";
$orders = (isset($_SESSION["online"]) && !$kmError) ? orderSearch($_SESSION["online_area"], $type, $maxKm) : [];

$_SESSION["dash"] = ["stats" => orderStats($id), "active" => orderActive($id), "online" => isset($_SESSION["online"]), "area" => $_SESSION["online_area"] ?? "",
                     "orders" => $orders, "type" => $type, "km" => $km, "kmError" => $kmError];
go("../views/rider_dashboard.php");
