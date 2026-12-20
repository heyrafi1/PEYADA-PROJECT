<?php
require_once(__DIR__ . "/../helpers.php");
$title = "Set a new password"; $author = "Imran";

include __DIR__ . "/../header.php";
$errors = flash("errors") ?: [];
$old = flash("old") ?: [];
$message = flash("message");
?>
<?php $valid = isset($_SESSION["reset_key"]); ?>
<div class="card">
  <?php if ($message): ?><div class="message ok"><?= e($message) ?></div><?php endif; ?>
  <?php if ($message): ?><p><a href="../controllers/LoginIndexController.php">Log in now</a></p>
  <?php elseif (!$valid): ?>
    <div class="message bad">Link not valid. The link is wrong, already used or too old.</div>
    <a href="forgot.php">Get a new link</a>
  <?php else: ?>
  <form method="post" action="../controllers/ResetController.php" novalidate>
    <input type="hidden" name="token" value="<?= e(token()) ?>">
    <fieldset>
      <legend>Set a new password</legend>
      <?php field("password", "New password (8+ characters)", "password", $errors); ?>
      <?php field("confirm", "Repeat new password", "password", $errors); ?>
      <input type="submit" value="Change password" class="btn">
    </fieldset>
  </form>
  <?php endif; ?>
</div>
<?php include __DIR__ . "/../footer.php"; ?>
