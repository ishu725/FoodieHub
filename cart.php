
<?php
require_once "includes/config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $id = (int)($_POST['food_id'] ?? 0);
        $qty = max(1, min(20, (int)($_POST['quantity'] ?? 1)));

        $stmt = $pdo->prepare(
            "SELECT id FROM foods WHERE id=? AND is_available=1"
        );
        $stmt->execute([$id]);

        if ($stmt->fetch()) {
            $_SESSION['cart'][$id] = min(
                20,
                (int)($_SESSION['cart'][$id] ?? 0) + $qty
            );
            $_SESSION['flash'] = "Item added to your cart.";
        }
    }

    elseif ($action === 'update') {
        foreach (($_POST['qty'] ?? []) as $id => $qty) {
            $id = (int)$id;
            $qty = (int)$qty;

            if ($qty <= 0) {
                unset($_SESSION['cart'][$id]);
            } else {
                $_SESSION['cart'][$id] = min(20, $qty);
            }
        }

        $_SESSION['flash'] = "Cart updated.";
    }

    elseif ($action === 'remove') {
        unset($_SESSION['cart'][(int)($_POST['food_id'] ?? 0)]);
        $_SESSION['flash'] = "Item removed.";
    }

    elseif ($action === 'apply_coupon') {
        $coupon = strtoupper(trim($_POST['coupon'] ?? ''));

        $coupons = [
            'WELCOME10' => 10,
            'FOODIE20' => 20
        ];

        if (isset($coupons[$coupon])) {
            $_SESSION['applied_coupon'] = $coupon;
            $_SESSION['flash'] = "Coupon applied successfully!";
        } else {
            $_SESSION['flash'] = "Invalid coupon code.";
        }
    }

    elseif ($action === 'remove_coupon') {
        unset($_SESSION['applied_coupon']);
        $_SESSION['flash'] = "Coupon removed.";
    }

    header("Location: cart.php");
    exit;
}

$page_title = "Your Cart";

$items = get_cart_items($pdo);
$subtotal = 0;

foreach ($items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$delivery = $subtotal >= 499 || $subtotal == 0 ? 0 : 40;

$coupons = [
    'WELCOME10' => 10,
    'FOODIE20' => 20
];

$appliedCoupon = $_SESSION['applied_coupon'] ?? '';
$discountPercent = $coupons[$appliedCoupon] ?? 0;
$discount = round($subtotal * $discountPercent / 100, 2);
$total = max(0, $subtotal - $discount + $delivery);

require "includes/header.php";
?>

<style>
.coupon-box {
    background: #fff8f2;
    border: 1px solid #f2dfd0;
    padding: 18px;
    border-radius: 15px;
    margin: 20px 0;
}

.coupon-box h3 {
    margin-top: 0;
}

.coupon-form {
    display: flex;
    gap: 8px;
    margin-top: 12px;
}

.coupon-form input {
    min-width: 0;
    flex: 1;
    padding: 11px;
    border: 1px solid #e8d7c9;
    border-radius: 9px;
    text-transform: uppercase;
}

.coupon-form button {
    background: #f16b35;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 9px;
    cursor: pointer;
    font-weight: 700;
}

.applied-coupon {
    background: #fff0e5;
    color: #c94d1e;
    padding: 12px;
    border-radius: 10px;
    margin-top: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.remove-coupon {
    background: transparent;
    color: #c94d1e;
    border: 1px solid #c94d1e;
    padding: 5px 10px;
    border-radius: 7px;
    cursor: pointer;
}

.discount-row {
    color: #16834b;
}

@media(max-width:480px) {
    .coupon-form {
        flex-wrap: wrap;
    }

    .coupon-form button {
        width: 100%;
    }
}
</style>

<section class="page-heading">
    <span class="eyebrow">YOUR SELECTION</span>
    <h1>Shopping <em>cart</em></h1>
    <p>Review your delicious choices before checkout.</p>
</section>

<?php if (!$items): ?>

<div class="empty-state">
    <div>🛒</div>
    <h2>Your cart is waiting</h2>
    <p>Add a few favourites from our menu.</p>
    <a class="btn btn-primary" href="menu.php">Explore menu</a>
</div>

<?php else: ?>

<div class="cart-layout">

    <form method="post" class="cart-list">
        <input type="hidden" name="action" value="update">

        <?php foreach ($items as $item): ?>

        <div class="cart-item">

            <img
                src="<?= e($item['image'] ?: 'assets/img/food-placeholder.svg') ?>"
                alt="<?= e($item['name']) ?>"
                onerror="this.src='assets/img/food-placeholder.svg'">

            <div class="cart-item-main">
                <span class="food-category">
                    <?= e($item['category']) ?>
                </span>

                <h3><?= e($item['name']) ?></h3>

                <strong><?= money($item['price']) ?></strong>
            </div>

            <label class="qty-label">
                Qty
                <input
                    type="number"
                    name="qty[<?= (int)$item['id'] ?>]"
                    min="0"
                    max="20"
                    value="<?= (int)$item['quantity'] ?>">
            </label>

            <strong>
                <?= money($item['price'] * $item['quantity']) ?>
            </strong>

            <button
                class="remove-btn"
                type="submit"
                form="remove-<?= (int)$item['id'] ?>"
                aria-label="Remove item">
                ×
            </button>

        </div>

        <?php endforeach; ?>

        <button class="btn btn-light" type="submit">
            Update cart
        </button>

    </form>

    <aside class="panel summary">

        <h2>Order summary</h2>

        <div class="summary-row">
            <span>Subtotal</span>
            <strong><?= money($subtotal) ?></strong>
        </div>

        <div class="summary-row">
            <span>Delivery</span>
            <strong><?= money($delivery) ?></strong>
        </div>

        <!-- COUPON SECTION -->

        <div class="coupon-box">

            <h3>🎁 Apply Coupon</h3>

            <?php if ($appliedCoupon && $discountPercent): ?>

                <div class="applied-coupon">
                    <span>
                        ✓ <?= e($appliedCoupon) ?>
                        (<?= $discountPercent ?>% OFF)
                    </span>

                    <form method="post">
                        <input type="hidden" name="action" value="remove_coupon">
                        <button class="remove-coupon" type="submit">
                            Remove
                        </button>
                    </form>
                </div>

            <?php else: ?>

                <form method="post" class="coupon-form">
                    <input
                        type="hidden"
                        name="action"
                        value="apply_coupon">

                    <input
                        type="text"
                        name="coupon"
                        placeholder="Enter coupon code"
                        required>

                    <button type="submit">Apply</button>
                </form>

                <p class="small-note">
                    Try WELCOME10 or FOODIE20.
                </p>

            <?php endif; ?>

        </div>

        <?php if ($discount > 0): ?>

        <div class="summary-row discount-row">
            <span>Coupon discount (<?= $discountPercent ?>%)</span>
            <strong>- <?= money($discount) ?></strong>
        </div>

        <?php endif; ?>

        <div class="summary-row total">
            <span>Total</span>
            <strong><?= money($total) ?></strong>
        </div>

        <p class="small-note">
            Free delivery on orders of ₹499 or more.
        </p>

        <a class="btn btn-primary btn-block" href="checkout.php">
            Proceed to checkout →
        </a>

    </aside>

</div>

<?php foreach ($items as $item): ?>

<form
    id="remove-<?= (int)$item['id'] ?>"
    method="post">

    <input type="hidden" name="action" value="remove">

    <input
        type="hidden"
        name="food_id"
        value="<?= (int)$item['id'] ?>">

</form>

<?php endforeach; ?>

<?php endif; ?>

<?php require "includes/footer.php"; ?>
