
<?php
$prefix = "../";

require_once "../includes/config.php";
require_admin();

/* =========================
   DASHBOARD STATISTICS
========================= */

$totalOrders = (int)$pdo->query(
    "SELECT COUNT(*) FROM orders"
)->fetchColumn();

$customers = (int)$pdo->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

$foods = (int)$pdo->query(
    "SELECT COUNT(*) FROM foods"
)->fetchColumn();

$pending = (int)$pdo->query(
    "SELECT COUNT(*) FROM orders
     WHERE status IN ('Placed','Confirmed','Preparing','Out for Delivery')"
)->fetchColumn();

$delivered = (int)$pdo->query(
    "SELECT COUNT(*) FROM orders WHERE status='Delivered'"
)->fetchColumn();

$cancelled = (int)$pdo->query(
    "SELECT COUNT(*) FROM orders WHERE status='Cancelled'"
)->fetchColumn();

$revenue = (float)$pdo->query(
    "SELECT COALESCE(SUM(total_amount),0)
     FROM orders WHERE status='Delivered'"
)->fetchColumn();

/* =========================
   MONTHLY ANALYTICS
   LAST 6 MONTHS
========================= */

$monthlyOrders = [];
$monthlyRevenue = [];

for ($i = 5; $i >= 0; $i--) {
    $monthDate = new DateTime("first day of this month");
    $monthDate->modify("-$i months");

    $key = $monthDate->format("Y-m");

    $monthlyOrders[$key] = [
        "label" => $monthDate->format("M Y"),
        "count" => 0
    ];

    $monthlyRevenue[$key] = [
        "label" => $monthDate->format("M Y"),
        "amount" => 0
    ];
}

$startDate = (new DateTime("first day of this month"))
    ->modify("-5 months")
    ->format("Y-m-d");

$orderQuery = $pdo->prepare("
    SELECT DATE_FORMAT(created_at, '%Y-%m') AS month_key,
           COUNT(*) AS total
    FROM orders
    WHERE created_at >= ?
    GROUP BY month_key
");

$orderQuery->execute([$startDate]);

foreach ($orderQuery->fetchAll(PDO::FETCH_ASSOC) as $row) {
    if (isset($monthlyOrders[$row["month_key"]])) {
        $monthlyOrders[$row["month_key"]]["count"] = (int)$row["total"];
    }
}

$revenueQuery = $pdo->prepare("
    SELECT DATE_FORMAT(created_at, '%Y-%m') AS month_key,
           SUM(total_amount) AS total
    FROM orders
    WHERE status = 'Delivered'
      AND created_at >= ?
    GROUP BY month_key
");

$revenueQuery->execute([$startDate]);

foreach ($revenueQuery->fetchAll(PDO::FETCH_ASSOC) as $row) {
    if (isset($monthlyRevenue[$row["month_key"]])) {
        $monthlyRevenue[$row["month_key"]]["amount"] = (float)$row["total"];
    }
}

/* =========================
   ORDER STATUS BREAKDOWN
========================= */

$statusLabels = [
    "Placed",
    "Confirmed",
    "Preparing",
    "Out for Delivery",
    "Delivered",
    "Cancelled"
];

$statusCounts = array_fill_keys($statusLabels, 0);

$statusQuery = $pdo->query("
    SELECT status, COUNT(*) AS total
    FROM orders
    GROUP BY status
");

foreach ($statusQuery->fetchAll(PDO::FETCH_ASSOC) as $row) {
    if (isset($statusCounts[$row["status"]])) {
        $statusCounts[$row["status"]] = (int)$row["total"];
    }
}

/* =========================
   TOP SELLING FOOD ITEMS
========================= */

$topFoods = $pdo->query("
    SELECT oi.food_name,
           SUM(oi.quantity) AS total_quantity
    FROM order_items oi
    INNER JOIN orders o ON o.id = oi.order_id
    WHERE o.status != 'Cancelled'
    GROUP BY oi.food_name
    ORDER BY total_quantity DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   RECENT ORDERS
========================= */

$recent = $pdo->query("
    SELECT *
    FROM orders
    ORDER BY created_at DESC
    LIMIT 8
")->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   CHART MAXIMUM VALUES
========================= */

$maxMonthlyOrders = max(
    1,
    max(array_column($monthlyOrders, "count"))
);

$maxMonthlyRevenue = max(
    1,
    max(array_column($monthlyRevenue, "amount"))
);

$maxStatusCount = max(1, max($statusCounts));

$maxFoodQuantity = 1;

foreach ($topFoods as $food) {
    $maxFoodQuantity = max(
        $maxFoodQuantity,
        (int)$food["total_quantity"]
    );
}

$esc = static function ($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
};

$page_title = "Admin Dashboard";

require "../includes/header.php";
?>

<style>
.admin-dashboard {
    max-width: 1250px;
    margin: 35px auto;
    padding: 0 20px 50px;
    color: #29231f;
}

.admin-heading {
    margin-bottom: 28px;
}

.admin-heading h1 {
    font-size: 30px;
    margin: 0 0 8px;
    font-weight: 800;
}

.admin-heading p {
    color: #81766e;
    margin: 0;
}

.admin-section-title {
    font-size: 21px;
    font-weight: 800;
    margin: 35px 0 18px;
}

.admin-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
}

.admin-stat {
    background: #fff;
    border: 1px solid #f0e7df;
    border-radius: 17px;
    padding: 23px;
    box-shadow: 0 5px 20px rgba(60,35,15,.04);
}

.admin-stat .stat-label {
    color: #82766e;
    font-size: 14px;
    font-weight: 600;
}

.admin-stat h2 {
    margin: 12px 0 0;
    font-size: 29px;
    color: #e96832;
}

.admin-actions {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.admin-action {
    display: block;
    padding: 20px;
    border-radius: 15px;
    background: #fff4ec;
    border: 1px solid #f6dfd0;
    color: #b94c20;
    text-decoration: none;
    font-weight: 750;
    transition: .2s;
}

.admin-action:hover {
    background: #ffe5d4;
    transform: translateY(-2px);
}

.analytics-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.analytics-card {
    background: #fff;
    border: 1px solid #f0e7df;
    border-radius: 18px;
    padding: 23px;
    box-shadow: 0 5px 20px rgba(60,35,15,.04);
    min-width: 0;
}

.analytics-card h3 {
    margin: 0 0 7px;
    font-size: 18px;
}

.analytics-subtitle {
    color: #8a7e75;
    font-size: 13px;
    margin-bottom: 24px;
}

.chart-row {
    display: grid;
    grid-template-columns: 75px 1fr 65px;
    gap: 10px;
    align-items: center;
    margin: 17px 0;
    font-size: 13px;
}

.chart-label {
    color: #665b53;
    font-weight: 600;
}

.chart-track {
    height: 13px;
    background: #f5eee8;
    border-radius: 20px;
    overflow: hidden;
}

.chart-fill {
    height: 100%;
    background: linear-gradient(90deg, #f49a62, #ed6330);
    border-radius: 20px;
    min-width: 0;
}

.chart-value {
    text-align: right;
    font-weight: 750;
    color: #40342d;
}

.status-fill {
    background: linear-gradient(90deg, #f6b17e, #e96832);
}

.food-fill {
    background: linear-gradient(90deg, #e99b62, #bd4c25);
}

.analytics-empty {
    color: #92867d;
    background: #fff8f3;
    border-radius: 12px;
    padding: 18px;
    font-size: 14px;
}

.admin-table-wrap {
    overflow-x: auto;
    background: #fff;
    border: 1px solid #f0e7df;
    border-radius: 17px;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

.admin-table th,
.admin-table td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #f1eae4;
    font-size: 14px;
}

.admin-table th {
    background: #fff5ed;
    color: #a34b27;
    font-weight: 800;
}

.admin-table tr:last-child td {
    border-bottom: none;
}

.status-badge {
    display: inline-block;
    padding: 6px 11px;
    background: #fff0e5;
    color: #bd5428;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 750;
}

.view-btn {
    display: inline-block;
    padding: 8px 13px;
    border-radius: 9px;
    background: #ed6b36;
    color: #fff;
    text-decoration: none;
    font-size: 12px;
    font-weight: 750;
}

.view-btn:hover {
    background: #ce5123;
    color: #fff;
}

@media(max-width: 800px) {
    .admin-stats,
    .admin-actions {
        grid-template-columns: repeat(2, 1fr);
    }

    .analytics-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 520px) {
    .admin-stats,
    .admin-actions {
        grid-template-columns: 1fr;
    }

    .admin-heading h1 {
        font-size: 25px;
    }

    .chart-row {
        grid-template-columns: 65px 1fr 55px;
        gap: 7px;
    }
}
</style>

<div class="admin-dashboard">

    <div class="admin-heading">
        <h1>Admin Dashboard 👋</h1>
        <p>Welcome back! Here's your FoodieHub business overview.</p>
    </div>

    <!-- DASHBOARD STATISTICS -->

    <h2 class="admin-section-title">Business Overview</h2>

    <div class="admin-stats">

        <div class="admin-stat">
            <div class="stat-label">Total Orders</div>
            <h2><?= number_format($totalOrders) ?></h2>
        </div>

        <div class="admin-stat">
            <div class="stat-label">Total Customers</div>
            <h2><?= number_format($customers) ?></h2>
        </div>

        <div class="admin-stat">
            <div class="stat-label">Food Items</div>
            <h2><?= number_format($foods) ?></h2>
        </div>

        <div class="admin-stat">
            <div class="stat-label">Active Orders</div>
            <h2><?= number_format($pending) ?></h2>
        </div>

        <div class="admin-stat">
            <div class="stat-label">Delivered Orders</div>
            <h2><?= number_format($delivered) ?></h2>
        </div>

        <div class="admin-stat">
            <div class="stat-label">Cancelled Orders</div>
            <h2><?= number_format($cancelled) ?></h2>
        </div>

        <div class="admin-stat">
            <div class="stat-label">Delivered Revenue</div>
            <h2>₹<?= number_format($revenue, 2) ?></h2>
        </div>

    </div>

    <!-- QUICK ACTIONS -->

    <h2 class="admin-section-title">Quick Admin Actions</h2>

    <div class="admin-actions">
        <a class="admin-action" href="foods.php">
            🍔 Manage Food Items →
        </a>

        <a class="admin-action" href="orders.php">
            📦 Manage Orders →
        </a>

        <a class="admin-action" href="customers.php">
            👥 Manage Customers →
        </a>
    </div>

    <!-- SALES ANALYTICS -->

    <h2 class="admin-section-title">📊 Sales Analytics</h2>

    <div class="analytics-grid">

        <!-- MONTHLY ORDERS -->

        <div class="analytics-card">
            <h3>Monthly Orders</h3>
            <div class="analytics-subtitle">
                Order count for the last 6 months
            </div>

            <?php foreach ($monthlyOrders as $month): ?>
                <?php
                $width = ($month["count"] / $maxMonthlyOrders) * 100;
                ?>

                <div class="chart-row">
                    <div class="chart-label">
                        <?= $esc($month["label"]) ?>
                    </div>

                    <div class="chart-track">
                        <div class="chart-fill"
                             style="width: <?= $width ?>%">
                        </div>
                    </div>

                    <div class="chart-value">
                        <?= number_format($month["count"]) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- MONTHLY REVENUE -->

        <div class="analytics-card">
            <h3>Monthly Revenue</h3>
            <div class="analytics-subtitle">
                Revenue from delivered orders only
            </div>

            <?php foreach ($monthlyRevenue as $month): ?>
                <?php
                $width = ($month["amount"] / $maxMonthlyRevenue) * 100;
                ?>

                <div class="chart-row">
                    <div class="chart-label">
                        <?= $esc($month["label"]) ?>
                    </div>

                    <div class="chart-track">
                        <div class="chart-fill"
                             style="width: <?= $width ?>%">
                        </div>
                    </div>

                    <div class="chart-value">
                        ₹<?= number_format($month["amount"], 0) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- ORDER STATUS -->

        <div class="analytics-card">
            <h3>Order Status Breakdown</h3>
            <div class="analytics-subtitle">
                Current order status distribution
            </div>

            <?php foreach ($statusCounts as $status => $count): ?>
                <?php
                $width = ($count / $maxStatusCount) * 100;
                ?>

                <div class="chart-row">
                    <div class="chart-label">
                        <?= $esc($status) ?>
                    </div>

                    <div class="chart-track">
                        <div class="chart-fill status-fill"
                             style="width: <?= $width ?>%">
                        </div>
                    </div>

                    <div class="chart-value">
                        <?= number_format($count) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- TOP SELLING FOODS -->

        <div class="analytics-card">
            <h3>Top Selling Foods 🏆</h3>
            <div class="analytics-subtitle">
                Top 5 foods by quantity ordered (excluding cancelled orders)
            </div>

            <?php if (!empty($topFoods)): ?>

                <?php foreach ($topFoods as $food): ?>
                    <?php
                    $quantity = (int)$food["total_quantity"];
                    $width = ($quantity / $maxFoodQuantity) * 100;
                    ?>

                    <div class="chart-row">
                        <div class="chart-label">
                            <?= $esc($food["food_name"]) ?>
                        </div>

                        <div class="chart-track">
                            <div class="chart-fill food-fill"
                                 style="width: <?= $width ?>%">
                            </div>
                        </div>

                        <div class="chart-value">
                            <?= number_format($quantity) ?>
                        </div>
                    </div>
                <?php endforeach; ?>

            <?php else: ?>

                <div class="analytics-empty">
                    No food orders available yet.
                </div>

            <?php endif; ?>
        </div>

    </div>

    <!-- RECENT ORDERS -->

    <h2 class="admin-section-title">Recent Orders</h2>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Details</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($recent)): ?>

                    <?php foreach ($recent as $order): ?>

                        <tr>
                            <td>
                                #FH<?= (int)$order["id"] ?>
                            </td>

                            <td>
                                <?= $esc($order["customer_name"]) ?>
                            </td>

                            <td>
                                <?= $esc($order["phone"]) ?>
                            </td>

                            <td>
                                ₹<?= number_format(
                                    (float)$order["total_amount"], 2
                                ) ?>
                            </td>

                            <td>
                                <span class="status-badge">
                                    <?= $esc($order["status"]) ?>
                                </span>
                            </td>

                            <td>
                                <?= $esc(date(
                                    "d M Y",
                                    strtotime($order["created_at"])
                                )) ?>
                            </td>

                            <td>
                                <a class="view-btn"
                                   href="order-details.php?id=<?= (int)$order["id"] ?>">
                                    View Details
                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7">No orders found.</td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

<?php require "../includes/footer.php"; ?>
