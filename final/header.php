<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title ?? "Peyada") ?> - Peyada</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <div class="navbar">
    Peyada
    <?php if (isset($_SESSION["user_id"])): ?>
      <?php if ($_SESSION["role"] === "rider"): ?>
        <a href="../controllers/DashboardIndexController.php">Dashboard</a>
        <a href="../controllers/ProfileIndexController.php">Profile</a>
        <a href="../controllers/EarningsIndexController.php">Earnings</a>
      <?php endif; ?>
      <a href="../views/change.php">Password</a>
      <a href="../controllers/LogoutController.php">Log out</a>
    <?php else: ?>
      <a href="../controllers/LoginIndexController.php">Log in</a>
      <a href="../views/register.php">Sign up</a>
    <?php endif; ?>
  </div>
