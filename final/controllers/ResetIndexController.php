<?php
require_once(__DIR__ . "/../helpers.php");
require_once(__DIR__ . "/../models/User.php");

// the link from the "email" opens here: check the key, then show the form
unset($_SESSION["reset_key"]);
if (isset($_GET["key"]) && resetFind($_GET["key"])) {
    $_SESSION["reset_key"] = $_GET["key"];
}
go("../views/reset.php");
