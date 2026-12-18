
<?php
require_once "includes/config.php";
require_login();

if (is_admin()) {
    header("Location: admin/dashboard.php");
    exit;
}

$items = get_cart_items($pdo);

if (!$items) {
    header("Location: cart.php");
    exit;
}

$subtotal = 0;

foreach ($items as $it) {
    $subtotal += $it['price'] * $it['quantity'];
}

$delivery = $subtotal >= 499 ? 0 : 40;

// Coupon calculation
$coupons = [
    'WELCOME10' => 10,
    'FOODIE20' => 20
];

$appliedCoupon = $_SESSION['applied_coupon'] ?? '';
$discountPercent = $coupons[$appliedCoupon] ?? 0;
$discount = round($subtotal * $discountPercent / 100, 2);

$total = max(0, $subtotal - $discount + $delivery);

$error = "";

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $pincode = trim($_POST['pincode'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    if (!$name || !$phone || !$address || !$city || !$pincode) {
        $error = "Please complete all required delivery details.";
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error = "Please enter a valid 10-digit phone number.";
    } elseif (!preg_match('/^[0-9]{6}$/', $pincode)) {
        $error = "Please enter a valid 6-digit pincode.";
    } else {

        try {
            $pdo->beginTransaction();

            // Save order with discounted final amount
            $stmt = $pdo->prepare("
                INSERT INTO orders
                (
                    user_id,
                    customer_name,
                    phone,
                    address,
                    city,
                    pincode,
                    subtotal,
                    delivery_charge,
                    total_amount,
                    payment_method,
                    notes,
                    status
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Cash on Delivery', ?, 'Placed')
            ");

            $stmt->execute([
                $_SESSION['user_id'],
                $name,
                $phone,
                $address,
                $city,
                $pincode,
                $subtotal,
                $delivery,
                $total,
                $notes
            ]);

            $orderId = (int)$pdo->lastInsertId();

            $line = $pdo->prepare("
                INSERT INTO order_items
                (order_id, food_id, food_name, unit_price, quantity)
                VALUES (?, ?, ?, ?, ?)
            ");

            foreach ($items as $it) {
                $line->execute([
                    $orderId,
                    $it['id'],
                    $it['name'],
                    $it['price'],
                    $it['quantity']
                ]);
            }

            $pdo->commit();

            $_SESSION['cart'] = [];
            unset($_SESSION['applied_coupon']);

            $_SESSION['last_order_id'] = $orderId;

            header("Location: confirmation.php");
            exit;

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = "Could not place the order. Please try again.";
        }
    }
}

$page_title = "Checkout";
require "includes/header.php";
?>

<style>
.checkout-coupon {
    background: #fff5ed;
    border: 1px dashed #f16b35;
    padding: 13px;
    border-radius: 12px;
    margin: 18px 0;
    color: #bd4d20;
}

.checkout-success {
    font-weight: 700;
    color: #16834b;
}

.checkout-layout .summary {
    height: fit-content;
}

.checkout-layout .summary hr {
    border: 0;
    border-top: 1px solid #eee2d8;
    margin: 15px 0;
}
</style>

<section class="page-heading">
    <span class="eyebrow">ALMOST THERE</span>
    <h1>Secure <em>checkout</em></h1>
    <p>Where should we deliver your order?</p>
</section>

<div class="checkout-layout">

    <!-- DELIVERY FORM -->

    <form method="post" class="panel form-panel">

        <h2>Delivery details</h2>

        <?php if ($error): ?>
            <div class="alert error"><?= e($error) ?></div>
        <?php endif; ?>

        <label>
            Customer name
            <input
                name="name"
                required
                value="<?= e($_POST['name'] ?? $user['name']) ?>">
        </label>

        <label>
            Phone number
            <input
                type="tel"
                name="phone"
                maxlength="10"
                pattern="[0-9]{10}"
                required
                value="<?= e($_POST['phone'] ?? $user['phone']) ?>">
        </label>

        <label>
            Delivery address
            <textarea
                name="address"
                required
                rows="3"><?= e($_POST['address'] ?? $user['address']) ?></textarea>
        </label>

        <div class="two-fields">

            <label>
                City
                <input
                    name="city"
                    required
                    value="<?= e($_POST['city'] ?? $user['city']) ?>">
            </label>

            <label>
                Pincode
                <input
                    type="text"
                    name="pincode"
                    maxlength="6"
                    pattern="[0-9]{6}"
                    required
                    value="<?= e($_POST['pincode'] ?? $user['pincode']) ?>">
            </label>

        </div>

        <label>
            Payment method
            <select disabled>
                <option>Cash on Delivery</option>
            </select>

            <input
                type="hidden"
                name="payment_method"
                value="Cash on Delivery">
        </label>

        <label>
            Order notes
            <textarea
                name="notes"
                rows="2"
                placeholder="Any special delivery instructions?"><?= e($_POST['notes'] ?? '') ?></textarea>
        </label>

        <button class="btn btn-primary btn-block" type="submit">
            Place order · <?= money($total) ?>
        </button>

    </form>

    <!-- ORDER SUMMARY -->

    <aside class="panel summary">

        <h2>Your order</h2>

        <?php foreach ($items as $it): ?>

            <div class="summary-row">
                <span>
                    <?= e($it['name']) ?>
                    × <?= (int)$it['quantity'] ?>
                </span>

                <strong>
                    <?= money($it['price'] * $it['quantity']) ?>
                </strong>
            </div>

        <?php endforeach; ?>

        <hr>

        <div class="summary-row">
            <span>Subtotal</span>
            <strong><?= money($subtotal) ?></strong>
        </div>

        <div class="summary-row">
            <span>Delivery</span>
            <strong><?= money($delivery) ?></strong>
        </div>

        <?php if ($discount > 0): ?>

            <div class="checkout-coupon">
                <div class="checkout-success">
                    ✓ <?= e($appliedCoupon) ?> applied
                </div>

                <p>
                    You saved <?= money($discount) ?>
                    (<?= $discountPercent ?>% OFF)
                </p>
            </div>

            <div class="summary-row" style="color:#16834b">
                <span>Coupon discount</span>
                <strong>- <?= money($discount) ?></strong>
            </div>

        <?php endif; ?>

        <hr>

        <div class="summary-row total">
            <span>Total payable</span>
            <strong><?= money($total) ?></strong>
        </div>

        <p class="small-note">
            Free delivery on orders of ₹499 or more.
        </p>

        <p class="small-note">
            💵 Payment method: Cash on Delivery
        </p>

    </aside>

</div>

<?php require "includes/footer.php"; ?>
