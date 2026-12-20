<?php
require_once(__DIR__ . "/../helpers.php");
$title = "Log in"; $author = "Imran";

include __DIR__ . "/../header.php";
$errors = flash("errors") ?: [];
$old = flash("old") ?: [];
$message = flash("message");
?>
<div class="card">
  <?php if ($message): ?><div class="message ok"><?= e($message) ?></div><?php endif; ?>
  <form method="post" action="../controllers/LoginController.php" novalidate>
    <input type="hidden" name="token" value="<?= e(token()) ?>">
    <fieldset>
      <legend>Log in</legend>
      <?php field("email", "Email", "email", $errors, $old ?: ["email" => $_COOKIE["email"] ?? ""]); ?>
      <?php field("password", "Password", "password", $errors); ?>
      <p><a href="forgot.php">Forgot password?</a></p>
      <input type="submit" value="Log in" class="btn">
    </fieldset>
  </form>
  <p>New here? <a href="register.php">Create an account</a></p>
</div>
<?php include __DIR__ . "/../footer.php"; ?>
