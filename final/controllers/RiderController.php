<?php
// Controller: reads the form, validates, calls the model, loads the view
require_once "models/Rider.php";
require_once "models/Cashout.php";
require_once "models/Order.php";

class RiderController {
    private $rider, $cashout, $order;

    public function __construct($pdo) {
        $this->rider = new Rider($pdo);
        $this->cashout = new Cashout($pdo);
        $this->order = new Order($pdo);
    }

    public function profile($id) {
        $errors = [];
        $message = "";
        $data = $this->rider->find($id);

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            foreach (["name", "phone", "vehicle", "plate", "bio"] as $field) {
                $data[$field] = trim($_POST[$field] ?? "");
            }

            if (!preg_match('/^[A-Za-z .]{1,60}$/', $data["name"])) {
                $errors["name"] = "Name is required (letters and spaces only)";
            }
            if (!preg_match('/^01[0-9]{9}$/', $data["phone"])) {
                $errors["phone"] = "Mobile must be 11 digits and start with 01";
            }
            if (!in_array($data["vehicle"], ["Bicycle", "Motorbike", "Car"])) {
                $errors["vehicle"] = "Please select a vehicle";
            } elseif ($data["vehicle"] !== "Bicycle" && $data["plate"] === "") {
                $errors["plate"] = "Number plate is required for this vehicle";
            }
            if (strlen($data["plate"]) > 30) {
                $errors["plate"] = "Number plate is too long";
            }
            if (strlen($data["bio"]) > 150) {
                $errors["bio"] = "Bio can be 150 characters at most";
            }
            if (!isset($_POST["license"])) {
                $errors["license"] = "You must confirm your documents are valid";
            }

            if (!$errors) {
                $this->rider->update($id, $data);
                $message = "Profile updated.";
            }
        }
        require "views/rider_profile.php";
    }

    public function dashboard($id) {
        $errors = [];
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $action = post("action");
            if ($action === "online") {
                if (!in_array(post("area"), ["Gazipur", "Dhaka"])) { $errors["area"] = "Please select your area"; }
                if (!in_array(post("vehicle"), ["Bicycle", "Motorbike", "Car"])) { $errors["vehicle"] = "Please select your vehicle"; }
                if (!isset($_POST["confirm"])) { $errors["confirm"] = "Please confirm that you are ready"; }
                if (!$errors) {
                    $_SESSION["online"] = true;
                    setcookie("area", post("area"), time() + 30 * 86400);  // remember last area
                    $_COOKIE["area"] = post("area");
                }
            } elseif ($action === "offline") {
                unset($_SESSION["online"]);
            } elseif ($action === "accept" && isset($_SESSION["online"])) {
                $this->order->accept((int) post("order_id"), $id);
            } elseif ($action === "next") {
                $this->order->next($id);
            }
        }
        $online = isset($_SESSION["online"]);
        $active = $this->order->active($id);
        $stats = $this->order->stats($id);
        require "views/rider_dashboard.php";
    }

    // API: open orders as JSON, used by js/rider.js
    public function apiOrders() {
        header("Content-Type: application/json");
        $maxKm = $_GET["maxKm"] ?? "";
        if ($maxKm === "") { $maxKm = 50; }
        if (!is_numeric($maxKm) || $maxKm < 1 || $maxKm > 50) {
            http_response_code(422);
            echo json_encode(["error" => "Distance must be between 1 and 50 km"]);
            return;
        }
        $orders = isset($_SESSION["online"])
            ? $this->order->search($_GET["area"] ?? "all", $_GET["type"] ?? "all", $maxKm) : [];
        echo json_encode(["orders" => $orders]);
    }

    public function earnings($id) {
        $errors = []; $message = "";
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $method = post("method");
            $account = post("account");
            $amount = (int) post("amount");
            if (!in_array($method, ["bKash", "Nagad", "Bank"])) { $errors["method"] = "Please select a method"; }
            $pattern = $method === "Bank" ? '/^[0-9]{10,16}$/' : '/^01[0-9]{9}$/';
            if (!preg_match($pattern, $account)) { $errors["account"] = "Enter a valid account number"; }
            if ($amount < 100) { $errors["amount"] = "Minimum cash out is Tk 100"; }
            if (!isset($_POST["agree"])) { $errors["agree"] = "Please tick the box to continue"; }
            if (!$errors) {
                if ($this->cashout->create($id, $method, $account, $amount)) { $message = "Cash out requested."; }
                else { $errors["amount"] = "Not enough balance"; }
            }
        }
        $balance = $this->cashout->balance($id);
        $history = $this->cashout->history($id);
        require "views/rider_earnings.php";
    }
}
