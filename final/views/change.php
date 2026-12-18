<?php $title = "Change password"; $author = "Imran"; include "header.php"; ?>
<div class="card">
  <?php if ($message): ?><div class="message ok"><?= e($message) ?></div><?php endif; ?>
  <form method="post" action="index.php?page=change" novalidate>
    <input type="hidden" name="token" value="<?= e($_SESSION["token"]) ?>">
    <fieldset>
      <legend>Change password</legend>
      <div class="form-row">
        <label for="old">Current password</label>
        <input type="password" id="old" name="old">
        <span class="error"><?= e($errors["old"] ?? "") ?></span>
      </div>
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
</div>
<?php include "footer.php"; ?>
