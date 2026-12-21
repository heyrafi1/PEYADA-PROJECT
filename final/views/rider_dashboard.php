<?php
require_once(__DIR__ . "/../helpers.php");
$title = "Rider dashboard"; $author = "Arpon";
needLogin("rider");
include __DIR__ . "/../header.php";
$errors = flash("errors") ?: [];
$old = flash("old") ?: [];
$message = flash("message");
?>
<?php $dash = $_SESSION["dash"] ?? null; if (!$dash) { go("../controllers/DashboardIndexController.php"); } ?>
<div class="page">
  <h1>Rider dashboard</h1>
  <div class="stat"><h2><?= (int) $dash["stats"]["total"] ?></h2><p>Deliveries</p></div>
  <div class="stat"><h2>Tk <?= (int) $dash["stats"]["earned"] ?></h2><p>Earned</p></div>
  <div class="stat"><h2><?= $dash["online"] ? "Online (" . e($dash["area"]) . ")" : "Offline" ?></h2><p>Status</p></div>

  <form method="post" action="../controllers/OnlineController.php" novalidate>
    <input type="hidden" name="token" value="<?= e(token()) ?>">
    <?php if ($dash["online"]): ?>
      <button class="btn btn-grey" name="action" value="offline">Go offline</button>
    <?php else: ?>
      <fieldset>
        <legend>Go online</legend>
        <?php foreach (["area" => ["Gazipur", "Dhaka"], "vehicle" => ["Bicycle", "Motorbike", "Car"]] as $name => $list): ?>
          <div class="form-row">
            <label for="<?= $name ?>"><?= ucfirst($name) ?></label>
            <select id="<?= $name ?>" name="<?= $name ?>">
              <option value="">-- Select --</option>
              <?php foreach ($list as $v): ?>
                <option <?= ($_COOKIE[$name] ?? "") === $v ? "selected" : "" ?>><?= $v ?></option>
              <?php endforeach; ?>
            </select>
            <span class="error"><?= e($errors[$name] ?? "") ?></span>
          </div>
        <?php endforeach; ?>
        <div class="form-row">
          <input type="checkbox" id="confirm" name="confirm">
          <label for="confirm" class="inline">I am ready to take orders</label>
          <span class="error"><?= e($errors["confirm"] ?? "") ?></span>
        </div>
        <button class="btn btn-green" name="action" value="online">Go online</button>
      </fieldset>
    <?php endif; ?>
  </form>

  <h2>Active order</h2>
  <?php $active = $dash["active"]; if ($active): ?>
    <form method="post" action="../controllers/NextStepController.php" class="order">
      <input type="hidden" name="token" value="<?= e(token()) ?>">
      <p><b>Order #<?= $active["id"] ?></b> (<?= e($active["type"]) ?>)</p>
      <p>From: <?= e($active["pickup"]) ?> | To: <?= e($active["drop_place"]) ?></p>
      <p>Status: <b><?= e($active["status"]) ?></b> | Collect: Tk <?= (int) $active["fare"] ?></p>
      <button class="btn btn-small">Next step</button>
    </form>
  <?php else: ?>
    <p class="empty">No active order</p>
  <?php endif; ?>

  <?php if ($dash["online"] && !$active): ?>
    <h2>Open orders in <?= e($dash["area"]) ?></h2>
    <form method="get" action="../controllers/DashboardIndexController.php" novalidate>
      <fieldset>
        <legend>Find orders</legend>
        <div class="form-row"><label>Type</label>
          <select name="type">
            <option value="all">All types</option>
            <?php foreach (["Parcel", "Food", "Document"] as $t): ?>
              <option <?= $dash["type"] === $t ? "selected" : "" ?>><?= $t ?></option>
            <?php endforeach; ?>
          </select></div>
        <div class="form-row"><label>Maximum distance (km, optional)</label>
          <input type="number" name="maxKm" step="0.5" value="<?= e($dash["km"]) ?>"><span class="error"><?= e($dash["kmError"]) ?></span></div>
        <input type="submit" value="Search" class="btn">
      </fieldset>
    </form>
    <form method="post" action="../controllers/AcceptController.php">
      <input type="hidden" name="token" value="<?= e(token()) ?>">
      <?php foreach ($dash["orders"] as $o): ?>
        <div class="order">
          <p>#<?= (int) $o["id"] ?> (<?= e($o["type"]) ?>) <?= e($o["pickup"]) ?> to <?= e($o["drop_place"]) ?> | <?= e($o["distance"]) ?> km | Tk <?= (int) $o["fare"] ?></p>
          <button class="btn btn-green btn-small" name="order_id" value="<?= (int) $o["id"] ?>">Accept</button>
        </div>
      <?php endforeach; ?>
      <?php if (!$dash["orders"]): ?><p class="empty">No open orders match</p><?php endif; ?>
    </form>
  <?php endif; ?>
</div>
<?php include __DIR__ . "/../footer.php"; ?>
