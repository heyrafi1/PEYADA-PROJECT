<?php $title = "Set a new password"; $author = "Imran"; include "header.php"; ?>
<div class="card">
  <?php if ($message): ?><div class="message ok"><?= e($message) ?></div><?php endif; ?>
  <?php if (!$valid): ?><div class="message bad">Link not valid or too old.</div><?php endif; ?>
<?php if ($valid && !$message): ?>
  <form method="post" action="index.php?page=reset&key=<?= e($key) ?>" novalidate>
    <input type="hidden" name="token" value="<?= e($_SESSION["token"]) ?>">
    <fieldset>
      <legend>Set a new password</legend>
      <div class="form-row">
        <label for="password">New password (8+ characters)</label>
        <input type="password" id="password" name="password">
        <span class="error"><?= e($errors["password"] ?? "") ?></span>
      </div>
      <div class="form-row">
        <label for="confirm">Confirm password</label>
        <input type="password" id="confirm" name="confirm">
        <span class="error"><?= e($errors["confirm"] ?? "") ?></span>
      </div>
      <input type="submit" value="Change password" class="btn">
    </fieldset>
  </form>
<?php endif; ?>
</div>
<?php include "footer.php"; ?>
