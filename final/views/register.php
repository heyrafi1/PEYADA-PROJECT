<?php $title = "Create account"; $author = "Imran"; include "header.php"; ?>
<div class="card">
  <form method="post" action="index.php?page=register" novalidate>
    <input type="hidden" name="token" value="<?= e($_SESSION["token"]) ?>">
    <fieldset>
      <legend>Create account</legend>
      <div class="form-row">
        <label for="role">I want to</label>
        <select id="role" name="role"><option value="" <?= post("role") === "" ? "selected" : "" ?>>-- Select --</option><option value="customer" <?= post("role") === "customer" ? "selected" : "" ?>>Send parcels</option><option value="rider" <?= post("role") === "rider" ? "selected" : "" ?>>Deliver as a rider</option></select>
        <span class="error"><?= e($errors["role"] ?? "") ?></span>
      </div>
      <div class="form-row">
        <label for="name">Full name</label>
        <input type="text" id="name" name="name" value="<?= e(post('name')) ?>">
        <span class="error"><?= e($errors["name"] ?? "") ?></span>
      </div>
      <div class="form-row">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e(post('email')) ?>">
        <span class="error"><?= e($errors["email"] ?? "") ?></span>
      </div>
      <div class="form-row">
        <label for="phone">Mobile</label>
        <input type="text" id="phone" name="phone" value="<?= e(post('phone')) ?>">
        <span class="error"><?= e($errors["phone"] ?? "") ?></span>
      </div>
      <div class="form-row">
        <label for="vehicle">Vehicle (riders only)</label>
        <select id="vehicle" name="vehicle"><option value="" <?= post("vehicle") === "" ? "selected" : "" ?>>-- Select --</option><option value="Bicycle" <?= post("vehicle") === "Bicycle" ? "selected" : "" ?>>Bicycle</option><option value="Motorbike" <?= post("vehicle") === "Motorbike" ? "selected" : "" ?>>Motorbike</option><option value="Car" <?= post("vehicle") === "Car" ? "selected" : "" ?>>Car</option></select>
        <span class="error"><?= e($errors["vehicle"] ?? "") ?></span>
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
      <input type="submit" value="Sign up" class="btn">
    </fieldset>
  </form>
</div>
<?php include "footer.php"; ?>
