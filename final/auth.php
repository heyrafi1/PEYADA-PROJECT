<?php
// protected pages need a logged in user
if (!isset($_SESSION["user_id"])) {
    header("Location: index.php?page=login");
    exit;
}
