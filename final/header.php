<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title ?? 'Peyada') ?> - Peyada</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="navbar">
    Peyada
    <?php if (isset($_SESSION["user_id"])): ?>
      <?php if ($_SESSION["role"] === "rider"): ?><a href="index.php?page=dashboard">Dashboard</a> <a href="index.php?page=profile">Profile</a> <a href="index.php?page=earnings">Earnings</a><?php endif; ?>
      <a href="index.php?page=change">Password</a>
      <a href="index.php?page=logout">Log out</a>
    <?php else: ?>
      <a href="index.php?page=login">Log in</a>
      <a href="index.php?page=register">Sign up</a>
    <?php endif; ?>
  </div>
