<?php
require_once "includes/config.php";
$id=(int)($_GET['id']??0); $stmt=$pdo->prepare("SELECT * FROM foods WHERE id=? AND is_available=1"); $stmt->execute([$id]); $food=$stmt->fetch();
if(!$food){http_response_code(404); $page_title="Food not found"; require "includes/header.php"; echo '<div class="empty-state"><h2>Food item not found</h2><a href="menu.php">Back to menu</a></div>'; require "includes/footer.php"; exit;}
$page_title=$food['name']; require "includes/header.php";
?>
<section class="detail-layout"><div class="detail-image"><img src="<?= e($food['image'] ?: 'assets/img/food-placeholder.svg') ?>" alt="<?= e($food['name']) ?>" onerror="this.src='assets/img/food-placeholder.svg'"></div><div class="detail-copy"><span class="eyebrow"><?= e($food['category']) ?></span><h1><?= e($food['name']) ?></h1><p><?= e($food['description']) ?></p><div class="detail-price"><?= money($food['price']) ?></div><span class="availability">● Available now</span>
<form method="post" action="cart.php" class="add-form"><input type="hidden" name="action" value="add"><input type="hidden" name="food_id" value="<?= (int)$food['id'] ?>"><label>Quantity<input type="number" name="quantity" value="1" min="1" max="20"></label><label>Special instructions<textarea name="note" rows="2" placeholder="Less spicy, no onions..."></textarea></label><button class="btn btn-primary">Add to cart</button></form><a class="text-link" href="menu.php">← Back to menu</a></div></section>
<?php require "includes/footer.php"; ?>
