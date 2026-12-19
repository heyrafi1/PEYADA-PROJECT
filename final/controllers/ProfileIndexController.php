<?php
require_once(__DIR__ . "/../helpers.php");
require_once(__DIR__ . "/../models/Rider.php");

needLogin("rider");
$data = riderFind($_SESSION["user_id"]);
$old = flash("old");                       // after a wrong form, show what the rider typed
$_SESSION["profile"] = $old ? array_merge($data, $old) : $data;
go("../views/rider_profile.php");
