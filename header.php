<?php
$page_title = $page_title ?? "FoodieHub";
$prefix = $prefix ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?> | FoodieHub</title>
  <link rel="stylesheet" href="<?= $prefix ?>assets/css/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="<?= $prefix ?>index.php"><span class="brand-mark">F</span> Foodie<span>Hub</span></a>
  <button class="nav-toggle" aria-label="Toggle navigation" onclick="document.querySelector('.nav-links').classList.toggle('show')">☰</button>
  <nav class="nav-links">
    <a href="<?= $prefix ?>index.php">Home</a>
    <a href="<?= $prefix ?>menu.php">Menu</a>
    <?php if (is_logged_in() && !is_admin()): ?>
      <a href="<?= $prefix ?>my-orders.php">My Orders</a>
      <a href="<?= $prefix ?>profile.php">Profile</a>
    <?php endif; ?>
    <a href="<?= $prefix ?>cart.php">Cart <span class="cart-count"><?= cart_count() ?></span></a>
    <?php if (is_admin()): ?>
      <a href="<?= $prefix ?>admin/dashboard.php">Admin</a>
      <a href="<?= $prefix ?>logout.php">Logout</a>
    <?php elseif (is_logged_in()): ?>
      <a href="<?= $prefix ?>logout.php">Logout</a>
    <?php else: ?>
      <a href="<?= $prefix ?>login.php">Login</a>
      <a class="nav-cta" href="<?= $prefix ?>register.php">Sign up</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
<?php if (!empty($_SESSION['flash'])): ?>
  <div class="alert success"><?= e($_SESSION['flash']); unset($_SESSION['flash']); ?></div>
<?php endif; ?>
