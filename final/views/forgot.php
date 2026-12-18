<?php $title = "Forgot password"; $author = "Imran"; include "header.php"; ?>
<div class="card">
  <form method="post" action="index.php?page=forgot" novalidate>
    <input type="hidden" name="token" value="<?= e($_SESSION["token"]) ?>">
    <fieldset>
      <legend>Forgot password</legend>
      <div class="form-row">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e(post('email')) ?>">
        <span class="error"><?= e($errors["email"] ?? "") ?></span>
      </div>
      <input type="submit" value="Get reset link" class="btn">
    </fieldset>
  </form>
  <?php if ($link): ?><div class="message ok"><a href="<?= e($link) ?>">Open the reset link</a> (30 minutes)</div><?php endif; ?>
</div>
<?php include "footer.php"; ?>
