<?php
// View: only shows what the controller gives
$title = "Rider profile";
$author = "Arpon";
include "header.php";
?>
<div class="page">
  <h1>Rider profile</h1>

  <?php if ($message): ?>
    <div class="message ok"><?= e($message) ?></div>
  <?php endif; ?>

  <form method="post" action="index.php?page=profile" novalidate>
    <input type="hidden" name="token" value="<?= e($_SESSION["token"]) ?>">
    <fieldset>
      <legend>Update profile</legend>

      <?php foreach (["name" => "Full name", "phone" => "Mobile", "plate" => "Number plate (not needed for a bicycle)"] as $field => $label): ?>
        <div class="form-row">
          <label for="<?= $field ?>"><?= $label ?></label>
          <input type="text" id="<?= $field ?>" name="<?= $field ?>" value="<?= e($data[$field]) ?>">
          <span class="error"><?= e($errors[$field] ?? "") ?></span>
        </div>
      <?php endforeach; ?>

      <div class="form-row">
        <label for="vehicle">Vehicle</label>
        <select id="vehicle" name="vehicle">
          <?php foreach (["Bicycle", "Motorbike", "Car"] as $v): ?>
            <option <?= $data["vehicle"] === $v ? "selected" : "" ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select>
        <span class="error"><?= e($errors["vehicle"] ?? "") ?></span>
      </div>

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
<?php include "footer.php"; ?>
