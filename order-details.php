
<?php
$prefix = "../";

require_once "../includes/config.php";
require_admin();

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: orders.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$id]);
$items = $stmt->fetchAll();

$page_title = "Order Details";
require "../includes/header.php";

$status = $order['status'];
$status_class = strtolower(str_replace(' ', '-', $status));
?>

<style>
.order-details-container {
    max-width: 1000px;
    margin: 0 auto 70px;
}

.order-details-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 25px;
}

.order-details-top h2 {
    margin: 0;
    font-size: 25px;
}

.order-info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 22px;
}

.detail-card {
    background: #fff;
    border: 1px solid #eee7df;
    border-radius: 18px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.035);
}

.detail-card h2 {
    font-size: 21px;
    margin: 0 0 20px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 12px 0;
    border-bottom: 1px solid #f1ece7;
}

.detail-row:last-child {
    border-bottom: none;
}

.detail-row span {
    color: #817b75;
}

.detail-row strong {
    text-align: right;
    overflow-wrap: anywhere;
}

.order-items-card {
    margin-bottom: 22px;
}

.order-total-box {
    background: #fff5ed;
    border: 1px solid #ffe3d1;
    border-radius: 15px;
    padding: 20px;
    margin-top: 20px;
}

.order-total-box .detail-row {
    border: none;
}

.order-total-box strong {
    color: #e65e2e;
    font-size: 24px;
}

.order-status-badge {
    display: inline-block;
    padding: 9px 17px;
    border-radius: 30px;
    background: #fff0e5;
    color: #d95120;
    font-weight: 700;
    font-size: 14px;
}

.status-cancelled {
    background: #ffe8e8;
    color: #c62828;
}

.status-delivered {
    background: #e6f7ed;
    color: #23834b;
}

.details-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 25px;
}

@media(max-width:650px) {
    .order-info-grid {
        grid-template-columns: 1fr;
    }

    .detail-card {
        padding: 18px;
    }

    .detail-row {
        font-size: 14px;
    }
}
</style>

<section class="page-heading admin-heading">
    <span class="eyebrow">ADMIN / ORDER DETAILS</span>
    <h1>Order <em>#FH<?= (int)$order['id'] ?></em></h1>
    <p>Complete customer order information.</p>
</section>

<div class="order-details-container">

    <div class="order-details-top">
        <h2>Order Information</h2>

        <span class="order-status-badge status-<?= e($status_class) ?>">
            <?= e($status) ?>
        </span>
    </div>

    <div class="order-info-grid">

        <div class="detail-card">
            <h2>👤 Customer Details</h2>

            <div class="detail-row">
                <span>Customer Name</span>
                <strong><?= e($order['customer_name']) ?></strong>
            </div>

            <div class="detail-row">
                <span>Phone Number</span>
                <strong><?= e($order['phone']) ?></strong>
            </div>

            <div class="detail-row">
                <span>City</span>
                <strong><?= e($order['city']) ?></strong>
            </div>

            <div class="detail-row">
                <span>Pincode</span>
                <strong><?= e($order['pincode']) ?></strong>
            </div>
        </div>

        <div class="detail-card">
            <h2>📍 Delivery Address</h2>

            <p style="line-height:1.8;margin:0;">
                <?= e($order['address']) ?><br>
                <?= e($order['city']) ?> -
                <?= e($order['pincode']) ?>
            </p>
        </div>

    </div>

    <div class="detail-card order-items-card">

        <h2>🍽️ Ordered Items</h2>

        <?php if ($items): ?>

            <?php foreach ($items as $item): ?>

                <div class="detail-row">
                    <span>
                        <?= e($item['food_name']) ?>
                        × <?= (int)$item['quantity'] ?>
                    </span>

                    <strong>
                        <?= money($item['unit_price'] * $item['quantity']) ?>
                    </strong>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No order items found.</p>

        <?php endif; ?>

        <div class="order-total-box">

            <div class="detail-row">
                <span>Payment Method</span>
                <strong><?= e($order['payment_method']) ?></strong>
            </div>

            <div class="detail-row">
                <span>Order Date</span>
                <strong>
                    <?= e(date('d M Y, h:i A', strtotime($order['created_at']))) ?>
                </strong>
            </div>

            <div class="detail-row">
                <span>Total Amount</span>
                <strong><?= money($order['total_amount']) ?></strong>
            </div>

        </div>

    </div>

    <div class="details-actions">

        <a href="orders.php" class="btn btn-primary">
            ← Back to Orders
        </a>

        <a href="../track-order.php?id=<?= (int)$order['id'] ?>"
           class="btn btn-outline">
            Track This Order →
        </a>

    </div>

</div>

<?php require "../includes/footer.php"; ?>
