<?php
require_once(__DIR__ . "/../helpers.php");
$title = "Rider profile"; $author = "Arpon";
needLogin("rider");
include __DIR__ . "/../header.php";
$errors = flash("errors") ?: [];
$old = flash("old") ?: [];
$message = flash("message");
?>
<?php $data = $_SESSION["profile"] ?? null; if (!$data) { go("../controllers/ProfileIndexController.php"); } ?>
<div class="page">
  <h1>Rider profile</h1>
  <?php if ($message): ?><div class="message ok"><?= e($message) ?></div><?php endif; ?>
  <form method="post" action="../controllers/ProfileUpdateController.php" novalidate>
    <input type="hidden" name="token" value="<?= e(token()) ?>">
    <fieldset>
      <legend>Update profile</legend>
      <?php field("name", "Full name", "text", $errors, $data); ?>
      <?php field("phone", "Mobile", "text", $errors, $data); ?>
      <div class="form-row">
        <label for="vehicle">Vehicle</label>
        <select id="vehicle" name="vehicle">
          <?php foreach (["Bicycle", "Motorbike", "Car"] as $v): ?>
            <option <?= $data["vehicle"] === $v ? "selected" : "" ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select>
        <span class="error"><?= e($errors["vehicle"] ?? "") ?></span>
      </div>
      <?php field("plate", "Number plate (not needed for a bicycle)", "text", $errors, $data); ?>
      <div class="form-row">
        <label for="bio">About you (optional)</label>
        <textarea id="bio" name="bio" rows="3"><?= e($data["bio"]) ?></textarea>
        <span class="error"><?= e($errors["bio"] ?? "") ?></span>
      </div>
      <div class="form-row">
        <input type="checkbox" id="license" name="license">
        <label for="license" class="inline">My documents are valid</label>
        <span class="error"><?= e($errors["license"] ?? "") ?></span>
      </div>
      <input type="submit" value="Save profile" class="btn">
    </fieldset>
  </form>
</div>
<?php include __DIR__ . "/../footer.php"; ?>
