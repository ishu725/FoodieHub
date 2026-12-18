
<?php
require_once "includes/config.php";
require_login();

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT * FROM orders WHERE id=? AND user_id=?"
);
$stmt->execute([$id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: my-orders.php");
    exit;
}

$stmt = $pdo->prepare(
    "SELECT * FROM order_items WHERE order_id=?"
);
$stmt->execute([$id]);
$lines = $stmt->fetchAll();

$steps = [
    'Placed',
    'Confirmed',
    'Preparing',
    'Out for Delivery',
    'Delivered'
];

$current = array_search($order['status'], $steps, true);

$statusClass = strtolower(
    str_replace(' ', '-', $order['status'])
);

$page_title = "Track Order";

require "includes/header.php";
?>

<style>
.tracking-panel {
    max-width: 850px;
    margin: 0 auto 55px;
    padding: 28px;
}

.tracking-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    padding-bottom: 22px;
    border-bottom: 1px solid #eee4dc;
}

.tracking-top h2 {
    margin: 8px 0 0;
    color: #d95120;
}

.tracking-badge {
    background: #fff0e5;
    color: #d95120;
    padding: 9px 16px;
    border-radius: 25px;
    font-weight: 800;
}

.tracking-badge.delivered {
    background: #e6f7ed;
    color: #16834b;
}

.timeline {
    display: flex;
    justify-content: space-between;
    gap: 8px;
    margin: 40px 0;
    position: relative;
}

.timeline-step {
    flex: 1;
    text-align: center;
    color: #aaa;
    font-size: 12px;
    position: relative;
    z-index: 1;
}

.timeline-dot {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 12px;
    border-radius: 50%;
    background: #eee8e2;
    color: #817b75;
    font-weight: 800;
}

.timeline-step.done {
    color: #d95120;
}

.timeline-step.done .timeline-dot {
    background: #f16b35;
    color: white;
}

.tracking-items {
    margin-top: 30px;
}

.tracking-items h3 {
    margin-bottom: 15px;
}

.tracking-address {
    background: #fff8f2;
    padding: 16px;
    border-radius: 12px;
    margin-top: 20px;
}

@media(max-width:600px) {
    .tracking-panel {
        padding: 18px;
    }

    .timeline {
        flex-direction: column;
        align-items: flex-start;
        gap: 18px;
    }

    .timeline-step {
        display: flex;
        align-items: center;
        gap: 12px;
        text-align: left;
    }

    .timeline-dot {
        margin: 0;
        flex-shrink: 0;
    }
}
</style>

<section class="page-heading">
    <span class="eyebrow">
        ORDER #FH<?= (int)$order['id'] ?>
    </span>

    <h1>Track your <em>order</em></h1>

    <p>Follow your food from kitchen to doorstep.</p>
</section>

<div class="panel tracking-panel">

    <div class="tracking-top">

        <div>
            <span class="muted">Current status</span>
            <h2><?= e($order['status']) ?></h2>
        </div>

        <span class="tracking-badge <?= e($statusClass) ?>">
            <?= e($order['status']) ?>
        </span>

    </div>

    <?php if ($current !== false): ?>

        <div class="timeline">

            <?php foreach ($steps as $i => $step): ?>

                <div class="timeline-step <?= $i <= $current ? 'done' : '' ?>">

                    <span class="timeline-dot">
                        <?= $i <= $current ? '✓' : ($i + 1) ?>
                    </span>

                    <strong><?= e($step) ?></strong>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <p class="small-note">
            Current order status: <?= e($order['status']) ?>
        </p>

    <?php endif; ?>

    <div class="tracking-items">

        <h3>🍽️ Items ordered</h3>

        <?php foreach ($lines as $line): ?>

            <div class="summary-row">
                <span>
                    <?= e($line['food_name']) ?>
                    × <?= (int)$line['quantity'] ?>
                </span>

                <strong>
                    <?= money(
                        $line['unit_price'] * $line['quantity']
                    ) ?>
                </strong>
            </div>

        <?php endforeach; ?>

    </div>

    <hr>

    <div class="summary-row total">
        <span>Order total</span>
        <strong><?= money($order['total_amount']) ?></strong>
    </div>

    <div class="tracking-address">
        <strong>📍 Delivery address</strong>
        <p>
            <?= e(
                $order['address'] . ', ' .
                $order['city'] . ' - ' .
                $order['pincode']
            ) ?>
        </p>
    </div>

    <div style="margin-top:22px">
        <a class="btn btn-light" href="my-orders.php">
            ← Back to My Orders
        </a>
    </div>

</div>

<?php require "includes/footer.php"; ?>
