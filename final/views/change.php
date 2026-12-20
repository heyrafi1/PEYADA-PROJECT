<?php
require_once(__DIR__ . "/../helpers.php");
$title = "Change password"; $author = "Imran";
needLogin();
include __DIR__ . "/../header.php";
$errors = flash("errors") ?: [];
$old = flash("old") ?: [];
$message = flash("message");
?>
<div class="card">
  <?php if ($message): ?><div class="message ok"><?= e($message) ?></div><?php endif; ?>
  <form method="post" action="../controllers/ChangeController.php" novalidate>
    <input type="hidden" name="token" value="<?= e(token()) ?>">
    <fieldset>
      <legend>Change password</legend>
      <?php field("old", "Current password", "password", $errors); ?>
      <?php field("password", "New password (8+ characters)", "password", $errors); ?>
      <?php field("confirm", "Repeat new password", "password", $errors); ?>
      <input type="submit" value="Change password" class="btn">
    </fieldset>
  </form>
</div>
<?php include __DIR__ . "/../footer.php"; ?>
