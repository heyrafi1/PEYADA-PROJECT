<?php
require_once(__DIR__ . "/../helpers.php");
require_once(__DIR__ . "/../models/Order.php");

needLogin("rider");
mustPost();
orderNext($_SESSION["user_id"]);
go("DashboardIndexController.php");
