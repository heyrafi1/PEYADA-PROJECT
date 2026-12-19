<?php
require_once(__DIR__ . "/../helpers.php");
require_once(__DIR__ . "/../models/Order.php");

needLogin("rider");
mustPost();
if (isset($_SESSION["online"])) {
    orderAccept((int) post("order_id"), $_SESSION["user_id"]);
}
go("DashboardIndexController.php");
