
<?php
require_once "includes/config.php";
require_login();

$stmt = $pdo->prepare(
    "SELECT * FROM orders
     WHERE user_id=?
     ORDER BY created_at DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$page_title = "My Orders";

require "includes/header.php";
?>

<style>
.orders-container {
    max-width: 1050px;
    margin: 0 auto 60px;
}

.order-card {
    background: #fff;
    border: 1px solid #eee4dc;
    border-radius: 18px;
    padding: 22px;
    margin-bottom: 20px;
    box-shadow: 0 5px 20px #34231608;
    transition: .2s ease;
}

.order-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 28px #34231612;
}

.order-card-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    padding-bottom: 17px;
    border-bottom: 1px solid #f0e8e1;
}

.order-id {
    font-size: 19px;
    font-weight: 800;
}

.order-date {
    color: #817b75;
    font-size: 13px;
    margin-top: 5px;
}

.order-status {
    display: inline-block;
    padding: 8px 14px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 800;
    background: #fff0e5;
    color: #d95120;
}

.order-status.delivered {
    background: #e6f7ed;
    color: #16834b;
}

.order-status.cancelled {
    background: #ffe9e9;
    color: #c0392b;
}

.order-status.preparing,
.order-status.ready {
    background: #fff4d9;
    color: #a56a00;
}

.order-card-body {
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 20px;
    padding: 20px 0;
}

.order-items-title {
    font-weight: 800;
    margin-bottom: 10px;
}

.order-food-list {
    color: #817b75;
    line-height: 1.9;
    font-size: 14px;
}

.order-total {
    text-align: right;
}

.order-total small {
    display: block;
    color: #817b75;
    margin-bottom: 7px;
}

.order-total strong {
    font-size: 23px;
    color: #d95120;
}

.order-card-bottom {
    border-top: 1px solid #f0e8e1;
    padding-top: 17px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.order-payment {
    color: #817b75;
    font-size: 13px;
}

.order-track-btn {
    display: inline-block;
    background: #f16b35;
    color: white;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 25px;
    font-weight: 700;
}

.order-track-btn:hover {
    background: #d95120;
    color: white;
}

@media(max-width:600px) {
    .order-card {
        padding: 16px;
    }

    .order-card-body {
        grid-template-columns: 1fr;
    }

    .order-total {
        text-align: left;
    }
}
</style>

<section class="page-heading">
    <span class="eyebrow">YOUR FOOD JOURNEY</span>
    <h1>My <em>orders</em></h1>
    <p>All your recent and past orders in one place.</p>
</section>

<div class="orders-container">

<?php if (!$orders): ?>

    <div class="empty-state">
        <div>🧾</div>
        <h2>No orders yet</h2>
        <p>Your next delicious meal is just a few clicks away.</p>
        <a class="btn btn-primary" href="menu.php">
            Browse menu
        </a>
    </div>

<?php else: ?>

    <?php foreach ($orders as $o): ?>

        <?php
        $itemStmt = $pdo->prepare(
            "SELECT food_name, quantity
             FROM order_items
             WHERE order_id=?"
        );
        $itemStmt->execute([$o['id']]);
        $orderItems = $itemStmt->fetchAll();

        $statusClass = strtolower(
            str_replace(' ', '-', $o['status'])
        );
        ?>

        <article class="order-card">

            <div class="order-card-top">

                <div>
                    <div class="order-id">
                        Order #FH<?= (int)$o['id'] ?>
                    </div>

                    <div class="order-date">
                        📅 <?= e(date(
                            'd M Y, h:i A',
                            strtotime($o['created_at'])
                        )) ?>
                    </div>
                </div>

                <span class="order-status <?= e($statusClass) ?>">
                    <?= e($o['status']) ?>
                </span>

            </div>

            <div class="order-card-body">

                <div>
                    <div class="order-items-title">
                        🍽️ Ordered items
                    </div>

                    <div class="order-food-list">

                        <?php foreach ($orderItems as $food): ?>

                            <div>
                                <?= e($food['food_name']) ?>
                                × <?= (int)$food['quantity'] ?>
                            </div>

                        <?php endforeach; ?>

                    </div>
                </div>

                <div class="order-total">
                    <small>Total amount</small>
                    <strong>
                        <?= money($o['total_amount']) ?>
                    </strong>
                </div>

            </div>

            <div class="order-card-bottom">

                <div class="order-payment">
                    💳 <?= e($o['payment_method']) ?>
                </div>

                <a
                    class="order-track-btn"
                    href="track-order.php?id=<?= (int)$o['id'] ?>">
                    View / Track Order →
                </a>

            </div>

        </article>

    <?php endforeach; ?>

<?php endif; ?>

</div>

<?php require "includes/footer.php"; ?>
