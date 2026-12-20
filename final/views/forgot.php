<?php
require_once(__DIR__ . "/../helpers.php");
$title = "Forgot password"; $author = "Imran";

include __DIR__ . "/../header.php";
$errors = flash("errors") ?: [];
$old = flash("old") ?: [];
$message = flash("message");
?>
<?php $link = flash("link"); ?>
<div class="card">
  <form method="post" action="../controllers/ForgotController.php" novalidate>
    <input type="hidden" name="token" value="<?= e(token()) ?>">
    <fieldset>
      <legend>Forgot password</legend>
      <?php field("email", "Email", "email", $errors, $old); ?>
      <input type="submit" value="Get reset link" class="btn">
    </fieldset>
  </form>
  <?php if ($link): ?>
    <div class="message ok"><a href="<?= e($link) ?>">Open the reset link</a> (works for 30 minutes)</div>
  <?php endif; ?>
  <p><a href="../controllers/LoginIndexController.php">Back to log in</a></p>
</div>
<?php include __DIR__ . "/../footer.php"; ?>
