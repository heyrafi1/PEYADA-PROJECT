<?php
require_once(__DIR__ . "/../helpers.php");
$title = "Earnings"; $author = "Arpon";
needLogin("rider");
include __DIR__ . "/../header.php";
$errors = flash("errors") ?: [];
$old = flash("old") ?: [];
$message = flash("message");
?>
<?php $earn = $_SESSION["earn"] ?? null; if (!$earn) { go("../controllers/EarningsIndexController.php"); } ?>
<div class="page">
  <h1>Earnings</h1>
  <div class="stat"><h2>Tk <?= (int) $earn["balance"] ?></h2><p>Balance</p></div>
  <?php if ($message): ?><div class="message ok"><?= e($message) ?></div><?php endif; ?>
  <form method="post" action="../controllers/CashoutController.php" novalidate>
    <input type="hidden" name="token" value="<?= e(token()) ?>">
    <fieldset>
      <legend>Cash out</legend>
      <div class="form-row"><label for="method">Method</label>
        <select id="method" name="method"><option value="">-- Select --</option><option>bKash</option><option>Nagad</option><option>Bank</option></select>
        <span class="error"><?= e($errors["method"] ?? "") ?></span></div>
      <?php field("account", "Account number", "text", $errors); ?>
      <?php field("amount", "Amount (Tk, minimum 100)", "number", $errors); ?>
      <div class="form-row"><input type="checkbox" id="agree" name="agree">
        <label for="agree" class="inline">The account number is correct</label>
        <span class="error"><?= e($errors["agree"] ?? "") ?></span></div>
      <input type="submit" value="Request cash out" class="btn">
    </fieldset>
  </form>

  <h2>Cash out history</h2>
  <table>
    <tr><th>Date</th><th>Method</th><th>Amount</th></tr>
    <?php foreach ($earn["history"] as $h): ?>
      <tr><td><?= e($h["created_at"]) ?></td><td><?= e($h["method"]) ?></td><td>Tk <?= (int) $h["amount"] ?></td></tr>
    <?php endforeach; ?>
  </table>
</div>
<?php include __DIR__ . "/../footer.php"; ?>
