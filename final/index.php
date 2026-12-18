<?php
require "helpers.php";
require "db.php";
require "controllers/AuthController.php";
require "controllers/RiderController.php";

$page = $_GET["page"] ?? "login";
$auth = new AuthController($pdo);

if ($page === "register")   { $auth->register(); }
elseif ($page === "forgot") { $auth->forgot(); }
elseif ($page === "reset")  { $auth->reset(); }
elseif ($page === "logout") { $auth->logout(); }
elseif ($page === "change") { require "auth.php"; $auth->change(); }
elseif (in_array($page, ["dashboard", "profile", "earnings", "api_orders"])) {
    require "auth.php";
    if ($_SESSION["role"] !== "rider") { die("Riders only."); }
    $rider = new RiderController($pdo);
    $id = $_SESSION["user_id"];
    if ($page === "dashboard")    { $rider->dashboard($id); }
    elseif ($page === "profile")  { $rider->profile($id); }
    elseif ($page === "earnings") { $rider->earnings($id); }
    else                          { $rider->apiOrders(); }
}
else { $auth->login(); }
