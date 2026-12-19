<?php
require_once(__DIR__ . "/../helpers.php");

needLogin("rider");
mustPost();

if (post("action") === "online") {
    $errors = [];
    if (!in_array(post("area"), ["Gazipur", "Dhaka"])) { $errors["area"] = "Please select your area"; }
    if (!in_array(post("vehicle"), ["Bicycle", "Motorbike", "Car"])) { $errors["vehicle"] = "Please select your vehicle"; }
    if (!isset($_POST["confirm"])) { $errors["confirm"] = "Please confirm that you are ready"; }
    if ($errors) { fail("DashboardIndexController.php", $errors); }

    $_SESSION["online"] = true;
    $_SESSION["online_area"] = post("area");                     // only orders of this area are shown
    setcookie("area", post("area"), time() + 30 * 86400);       // remember the last area
    setcookie("vehicle", post("vehicle"), time() + 30 * 86400);
} else {
    unset($_SESSION["online"], $_SESSION["online_area"]);
}
go("DashboardIndexController.php");
