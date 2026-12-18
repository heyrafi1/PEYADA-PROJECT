<?php $title = "Log in"; $author = "Imran"; include "header.php"; ?>
<div class="card">
  <?php if ($message): ?><div class="message ok"><?= e($message) ?></div><?php endif; ?>
  <form method="post" action="index.php?page=login" novalidate>
    <input type="hidden" name="token" value="<?= e($_SESSION["token"]) ?>">
    <fieldset>
      <legend>Log in</legend>
      <div class="form-row">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e(post('email') ?: ($_COOKIE['email'] ?? '')) ?>">
        <span class="error"><?= e($errors["email"] ?? "") ?></span>
      </div>
      <div class="form-row">
        <label for="password">Password</label>
        <input type="password" id="password" name="password">
        <span class="error"><?= e($errors["password"] ?? "") ?></span>
      </div>
      <input type="submit" value="Log in" class="btn">
    </fieldset>
  </form>
  <p><a href="index.php?page=forgot">Forgot password?</a> | <a href="index.php?page=register">Create account</a></p>
</div>
<?php include "footer.php"; ?>
