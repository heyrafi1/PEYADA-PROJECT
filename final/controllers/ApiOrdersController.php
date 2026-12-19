<?php
require_once(__DIR__ . "/../helpers.php");
require_once(__DIR__ . "/../models/Order.php");

// API: open orders as JSON (used by js/rider.js)
needLogin("rider");
header("Content-Type: application/json");
$maxKm = $_GET["maxKm"] ?? "";
if ($maxKm === "") { $maxKm = 50; }
if (!is_numeric($maxKm) || $maxKm < 1 || $maxKm > 50) {
    http_response_code(422);
    echo json_encode(["error" => "Distance must be between 1 and 50 km"]);
    exit;
}
$orders = isset($_SESSION["online"]) ? orderSearch($_SESSION["online_area"], $_GET["type"] ?? "all", $maxKm) : [];
echo json_encode(["orders" => $orders]);
