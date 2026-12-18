<?php $title = "Earnings"; $author = "Arpon"; include "header.php"; ?>
<div class="page">
  <h1>Earnings</h1>
  <div class="stat"><h2>Tk <?= $balance ?></h2><p>Balance</p></div>
  <?php if ($message): ?><div class="message ok"><?= e($message) ?></div><?php endif; ?>

  <form method="post" action="index.php?page=earnings" novalidate>
    <input type="hidden" name="token" value="<?= e($_SESSION["token"]) ?>">
    <fieldset>
      <legend>Cash out</legend>
      <div class="form-row"><label>Method</label>
        <select name="method"><option value="">-- Select --</option><option>bKash</option><option>Nagad</option><option>Bank</option></select>
        <span class="error"><?= e($errors["method"] ?? "") ?></span></div>
      <div class="form-row"><label>Account number</label><input type="text" name="account">
        <span class="error"><?= e($errors["account"] ?? "") ?></span></div>
      <div class="form-row"><label>Amount (Tk, minimum 100)</label><input type="number" name="amount">
        <span class="error"><?= e($errors["amount"] ?? "") ?></span></div>
      <div class="form-row"><input type="checkbox" id="agree" name="agree">
        <label for="agree" class="inline">The account number is correct</label>
        <span class="error"><?= e($errors["agree"] ?? "") ?></span></div>
      <input type="submit" value="Request cash out" class="btn">
    </fieldset>
  </form>

  <h2>Cash out history</h2>
  <table>
    <tr><th>Date</th><th>Method</th><th>Amount</th></tr>
    <?php foreach ($history as $h): ?>
      <tr><td><?= e($h["created_at"]) ?></td><td><?= e($h["method"]) ?></td><td>Tk <?= (int) $h["amount"] ?></td></tr>
    <?php endforeach; ?>
  </table>
</div>
<?php include "footer.php"; ?>
