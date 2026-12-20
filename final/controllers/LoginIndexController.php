<?php
require_once(__DIR__ . "/../helpers.php");
if (isset($_SESSION["user_id"])) {
    go($_SESSION["role"] === "rider" ? "DashboardIndexController.php" : "../views/change.php");
}
go("../views/login.php");
