
<?php
require_once "includes/config.php";
require_login();

$id = (int)($_SESSION['last_order_id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT * FROM orders WHERE id=? AND user_id=?"
);
$stmt->execute([$id, $_SESSION['user_id']]);
$order = $stmt->fetch();

$page_title = "Order confirmed";

$discount = 0;

if ($order) {
    $discount = max(
        0,
        (float)$order['subtotal']
        + (float)$order['delivery_charge']
        - (float)$order['total_amount']
    );
}

require "includes/header.php";
?>

<style>
.confirmation-card {
    max-width: 520px;
    margin: 30px auto;
    padding: 25px;
}

.confirmation-card h2 {
    margin-top: 0;
}

.confirmation-card .summary-row {
    padding: 13px 0;
}

.confirmation-status {
    display: inline-block;
    padding: 7px 14px;
    background: #e9f8ef;
    color: #16834b;
    border-radius: 20px;
    font-weight: 700;
    margin: 12px 0;
}

.confirmation-discount {
    color: #16834b;
}
</style>

<div class="success-page">

    <div class="success-icon">✓</div>

    <span class="eyebrow">THANK YOU FOR ORDERING</span>

    <h1>Your order is <em>placed!</em></h1>

    <p>
        We’ve received your order.
        Thank you for choosing FoodieHub!
    </p>

    <?php if ($order): ?>

        <div class="confirmation-status">
            ✓ <?= e($order['status']) ?>
        </div>

        <div class="panel confirmation-card">

            <h2>🧾 Order Summary</h2>

            <div class="summary-row">
                <span>Order ID</span>
                <strong>#FH<?= (int)$order['id'] ?></strong>
            </div>

            <div class="summary-row">
                <span>Order date</span>
                <strong>
                    <?= e(date(
                        'd M Y, h:i A',
                        strtotime($order['created_at'])
                    )) ?>
                </strong>
            </div>

            <div class="summary-row">
                <span>Customer</span>
                <strong><?= e($order['customer_name']) ?></strong>
            </div>

            <div class="summary-row">
                <span>Payment</span>
                <strong><?= e($order['payment_method']) ?></strong>
            </div>

            <hr>

            <div class="summary-row">
                <span>Subtotal</span>
                <strong><?= money($order['subtotal']) ?></strong>
            </div>

            <div class="summary-row">
                <span>Delivery</span>
                <strong><?= money($order['delivery_charge']) ?></strong>
            </div>

            <?php if ($discount > 0): ?>

                <div class="summary-row confirmation-discount">
                    <span>Coupon discount</span>
                    <strong>- <?= money($discount) ?></strong>
                </div>

            <?php endif; ?>

            <div class="summary-row total">
                <span>Total payable on delivery</span>
                <strong><?= money($order['total_amount']) ?></strong>
            </div>

            <hr>

            <p>
                <strong>Delivery address:</strong><br>
                <?= e($order['address']) ?>,
                <?= e($order['city']) ?> -
                <?= e($order['pincode']) ?>
            </p>

        </div>

    <?php else: ?>

        <div class="panel confirmation-card">
            <p>We couldn't find this order. Please check My Orders.</p>
        </div>

    <?php endif; ?>

    <div class="hero-actions center-actions">

        <a class="btn btn-primary" href="my-orders.php">
            Track my order →
        </a>

        <a class="btn btn-light" href="menu.php">
            Continue shopping
        </a>

    </div>

</div>

<?php require "includes/footer.php"; ?>
