<?php
require_once(__DIR__ . "/../helpers.php");
$title = "Sign up"; $author = "Imran";

include __DIR__ . "/../header.php";
$errors = flash("errors") ?: [];
$old = flash("old") ?: [];
$message = flash("message");
?>
<div class="card">
  <form method="post" action="../controllers/RegisterController.php" novalidate>
    <input type="hidden" name="token" value="<?= e(token()) ?>">
    <fieldset>
      <legend>Create account</legend>
      <div class="form-row">
        <label for="role">I want to</label>
        <select id="role" name="role">
          <option value="">-- Select --</option>
          <option value="customer" <?= ($old["role"] ?? "") === "customer" ? "selected" : "" ?>>Send parcels</option>
          <option value="rider" <?= ($old["role"] ?? "") === "rider" ? "selected" : "" ?>>Deliver as a rider</option>
        </select>
        <span class="error"><?= e($errors["role"] ?? "") ?></span>
      </div>
      <?php field("name", "Full name", "text", $errors, $old); ?>
      <?php field("email", "Email", "email", $errors, $old); ?>
      <?php field("phone", "Mobile", "text", $errors, $old); ?>
      <div class="form-row">
        <label for="vehicle">Vehicle (riders only)</label>
        <select id="vehicle" name="vehicle">
          <option value="">-- Select --</option>
          <?php foreach (["Bicycle", "Motorbike", "Car"] as $v): ?>
            <option <?= ($old["vehicle"] ?? "") === $v ? "selected" : "" ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select>
        <span class="error"><?= e($errors["vehicle"] ?? "") ?></span>
      </div>
      <?php field("password", "Password (8+ characters)", "password", $errors); ?>
      <?php field("confirm", "Confirm password", "password", $errors); ?>
      <input type="submit" value="Sign up" class="btn">
    </fieldset>
  </form>
  <p>Already have an account? <a href="../controllers/LoginIndexController.php">Log in</a></p>
</div>
<?php include __DIR__ . "/../footer.php"; ?>
