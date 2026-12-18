<?php $title = "Rider dashboard"; $author = "Arpon"; include "header.php"; ?>
<?php $token = '<input type="hidden" name="token" value="' . e($_SESSION["token"]) . '">'; ?>
<div class="page">
  <h1>Rider dashboard</h1>
  <div class="stat"><h2><?= (int) $stats["total"] ?></h2><p>Deliveries</p></div>
  <div class="stat"><h2>Tk <?= (int) $stats["earned"] ?></h2><p>Earned</p></div>
  <div class="stat"><h2><?= $online ? "Online" : "Offline" ?></h2><p>Status</p></div>

  <form method="post" action="index.php?page=dashboard">
    <?= $token ?>
    <?php if ($online): ?>
      <button class="btn btn-grey" name="action" value="offline">Go offline</button>
    <?php else: ?>
      <fieldset>
        <legend>Go online</legend>
        <?php foreach (["area" => ["Gazipur", "Dhaka"], "vehicle" => ["Bicycle", "Motorbike", "Car"]] as $name => $list): ?>
          <div class="form-row">
            <label><?= ucfirst($name) ?></label>
            <select name="<?= $name ?>">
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
  <?php if ($active): ?>
    <form method="post" action="index.php?page=dashboard" class="order">
      <?= $token ?>
      <p><b>Order #<?= $active["id"] ?></b> (<?= e($active["type"]) ?>)</p>
      <p>From: <?= e($active["pickup"]) ?> | To: <?= e($active["drop_place"]) ?></p>
      <p>Status: <b><?= e($active["status"]) ?></b> | Collect: Tk <?= $active["fare"] ?></p>
      <button class="btn btn-small" name="action" value="next">Next step</button>
    </form>
  <?php else: ?>
    <p class="empty">No active order</p>
  <?php endif; ?>

  <?php if ($online && !$active): ?>
    <h2>Open orders</h2>
    <form id="searchForm">
      <fieldset>
        <legend>Find orders</legend>
        <div class="form-row"><label>Area</label>
          <select name="area"><option value="all">All areas</option><option>Gazipur</option><option>Dhaka</option></select></div>
        <div class="form-row"><label>Type</label>
          <select name="type"><option value="all">All types</option><option>Parcel</option><option>Food</option><option>Document</option></select></div>
        <div class="form-row"><label>Maximum distance (km, optional)</label>
          <input type="number" name="maxKm" step="0.5"><span class="error" id="kmError"></span></div>
        <input type="submit" value="Search" class="btn">
      </fieldset>
    </form>
    <form method="post" action="index.php?page=dashboard">
      <?= $token ?>
      <input type="hidden" name="action" value="accept">
      <div id="orderList"></div>
    </form>
    <script src="js/rider.js"></script>
  <?php endif; ?>
</div>
<?php include "footer.php"; ?>
