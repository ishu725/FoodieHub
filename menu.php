<?php
require_once "includes/config.php";
$page_title = "Our Menu";
$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$sql = "SELECT * FROM foods WHERE is_available=1";
$params = [];
if ($q !== '') { $sql .= " AND (name LIKE ? OR description LIKE ?)"; $params[]="%$q%"; $params[]="%$q%"; }
if ($category !== '') { $sql .= " AND category=?"; $params[]=$category; }
$sql .= " ORDER BY name";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $foods = $stmt->fetchAll();
$categories = $pdo->query("SELECT DISTINCT category FROM foods WHERE is_available=1 ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
require "includes/header.php";
?>
<section class="page-heading"><span class="eyebrow">EXPLORE THE GOODNESS</span><h1>Our <em>menu</em></h1><p>Find something you’ll love, from comfort classics to sweet treats.</p></section>
<form class="filter-bar" method="get">
  <input type="search" name="q" placeholder="Search food..." value="<?= e($q) ?>">
  <select name="category"><option value="">All categories</option><?php foreach($categories as $c): ?><option value="<?= e($c) ?>" <?= $category===$c?'selected':'' ?>><?= e($c) ?></option><?php endforeach; ?></select>
  <button class="btn btn-primary">Search</button><a class="btn btn-light" href="menu.php">Clear</a>
</form>
<div class="food-grid menu-grid">
<?php foreach($foods as $food): ?>
  <article class="food-card"><a class="food-image" href="food-details.php?id=<?= (int)$food['id'] ?>"><img src="<?= e($food['image'] ?: 'assets/img/food-placeholder.svg') ?>" alt="<?= e($food['name']) ?>" onerror="this.src='assets/img/food-placeholder.svg'"></a><div class="food-info"><span class="food-category"><?= e($food['category']) ?></span><h3><?= e($food['name']) ?></h3><p><?= e($food['description']) ?></p><div class="food-bottom"><strong><?= money($food['price']) ?></strong><a class="add-mini" href="food-details.php?id=<?= (int)$food['id'] ?>">View +</a></div></div></article>
<?php endforeach; ?>
</div>
<?php if(!$foods): ?><div class="empty-state"><div>🍽️</div><h2>No dishes found</h2><p>Try another search or category.</p><a class="btn btn-primary" href="menu.php">See all dishes</a></div><?php endif; ?>
<?php require "includes/footer.php"; ?>
