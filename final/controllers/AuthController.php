<?php
// Controller (Imran): register, login, logout, forgot, reset, change password
require_once "models/User.php";
require_once "models/Rider.php";

class AuthController {
    private $pdo, $user;
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->user = new User($pdo);
    }

    private function show($view, $data) {
        extract($data);
        require "views/$view.php";
    }

    private function checkNewPassword($errors) {
        if (strlen($_POST["password"] ?? "") < 8) { $errors["password"] = "Password must be at least 8 characters"; }
        if (($_POST["password"] ?? "") !== ($_POST["confirm"] ?? "")) { $errors["confirm"] = "Passwords do not match"; }
        return $errors;
    }

    public function register() {
        $errors = [];
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $role = post("role");
            $email = post("email");
            if (!in_array($role, ["customer", "rider"])) { $errors["role"] = "Please select an option"; }
            if (!preg_match('/^[A-Za-z .]{1,60}$/', post("name"))) { $errors["name"] = "Name is required (letters and spaces only)"; }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) { $errors["email"] = "Enter a valid email"; }
            elseif ($this->user->findByEmail($email)) { $errors["email"] = "This email already has an account"; }
            if (!preg_match('/^01[0-9]{9}$/', post("phone"))) { $errors["phone"] = "Mobile must be 11 digits and start with 01"; }
            if ($role === "rider" && !in_array(post("vehicle"), ["Bicycle", "Motorbike", "Car"])) { $errors["vehicle"] = "Riders must select a vehicle"; }
            $errors = $this->checkNewPassword($errors);

            if (!$errors) {
                $this->pdo->beginTransaction();
                $id = $this->user->create(post("name"), $email, post("phone"), $_POST["password"], $role);
                if ($role === "rider") { (new Rider($this->pdo))->create($id, post("vehicle")); }
                $this->pdo->commit();
                header("Location: index.php?page=login&new=1");
                exit;
            }
        }
        $this->show("register", ["errors" => $errors]);
    }

    public function login() {
        $errors = [];
        $message = isset($_GET["new"]) ? "Account created. You can now log in." : "";
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $user = $this->user->findByEmail(post("email"));
            if ($user && password_verify($_POST["password"] ?? "", $user["password_hash"])) {
                session_regenerate_id(true);
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["role"] = $user["role"];
                setcookie("email", $user["email"], time() + 7 * 86400, "", "", false, true);  // remember email
                header("Location: index.php?page=" . ($user["role"] === "rider" ? "dashboard" : "change"));
                exit;
            }
            $errors["email"] = "Wrong email or password";
        }
        $this->show("login", ["errors" => $errors, "message" => $message]);
    }

    public function logout() {
        $_SESSION = [];
        session_destroy();
        header("Location: index.php?page=login");
        exit;
    }

    public function forgot() {
        $errors = []; $link = "";
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $user = $this->user->findByEmail(post("email"));
            if (!$user) { $errors["email"] = "No account with this email"; }
            else {
                $token = bin2hex(random_bytes(16));
                $this->user->addReset($user["id"], $token);
                $link = "index.php?page=reset&key=" . $token;   // no mail server, so show the link
            }
        }
        $this->show("forgot", ["errors" => $errors, "link" => $link]);
    }

    public function reset() {
        $errors = []; $message = "";
        $key = $_GET["key"] ?? "";
        $row = $this->user->findReset($key);
        if ($row && $_SERVER["REQUEST_METHOD"] === "POST") {
            $errors = $this->checkNewPassword($errors);
            if (!$errors) {
                $this->user->setPassword($row["user_id"], $_POST["password"]);
                $this->user->useResets($row["user_id"]);
                $message = "Password changed. Log in now.";
            }
        }
        $this->show("reset", ["errors" => $errors, "message" => $message, "key" => $key, "valid" => (bool) $row]);
    }

    public function change() {
        $errors = []; $message = "";
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $user = $this->user->findById($_SESSION["user_id"]);
            if (!password_verify($_POST["old"] ?? "", $user["password_hash"])) { $errors["old"] = "Current password is wrong"; }
            $errors = $this->checkNewPassword($errors);
            if (!$errors) {
                $this->user->setPassword($user["id"], $_POST["password"]);
                $message = "Your password was changed.";
            }
        }
        $this->show("change", ["errors" => $errors, "message" => $message]);
    }
}
