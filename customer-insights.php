
<?php
$prefix = "../";

require_once "../includes/config.php";
require_admin();

$id = (int)($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: customers.php");
    exit;
}

/* CUSTOMER DETAILS */

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
    header("Location: customers.php");
    exit;
}

/* ORDER SUMMARY */

$stmt = $pdo->prepare("
    SELECT
        COUNT(*) AS total_orders,
        SUM(CASE WHEN status='Delivered' THEN 1 ELSE 0 END) AS delivered,
        SUM(CASE WHEN status='Cancelled' THEN 1 ELSE 0 END) AS cancelled,
        COALESCE(SUM(
            CASE WHEN status='Delivered' THEN total_amount ELSE 0 END
        ), 0) AS total_spent
    FROM orders
    WHERE user_id = ?
");
$stmt->execute([$id]);
$summary = $stmt->fetch(PDO::FETCH_ASSOC);

/* MOST ORDERED FOODS */

$stmt = $pdo->prepare("
    SELECT oi.food_name,
           SUM(oi.quantity) AS quantity
    FROM order_items oi
    INNER JOIN orders o ON o.id = oi.order_id
    WHERE o.user_id = ?
      AND o.status != 'Cancelled'
    GROUP BY oi.food_name
    ORDER BY quantity DESC
    LIMIT 5
");
$stmt->execute([$id]);
$topFoods = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* MONTHLY ORDER TRENDS */

$stmt = $pdo->prepare("
    SELECT DATE_FORMAT(created_at, '%Y-%m') AS month_key,
           COUNT(*) AS total
    FROM orders
    WHERE user_id = ?
      AND created_at >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH)
    GROUP BY month_key
    ORDER BY month_key
");
$stmt->execute([$id]);
$monthlyData = $stmt->fetchAll(PDO::FETCH_ASSOC);

$monthlyOrders = [];

foreach ($monthlyData as $row) {
    $monthlyOrders[$row["month_key"]] = (int)$row["total"];
}

$months = [];

for ($i = 5; $i >= 0; $i--) {
    $date = new DateTime("first day of this month");
    $date->modify("-$i months");

    $key = $date->format("Y-m");

    $months[] = [
        "label" => $date->format("M Y"),
        "count" => $monthlyOrders[$key] ?? 0
    ];
}

$maxMonthly = 1;

foreach ($months as $month) {
    $maxMonthly = max($maxMonthly, $month["count"]);
}

/* COMPLETE ORDER HISTORY */

$stmt = $pdo->prepare("
    SELECT *
    FROM orders
    WHERE user_id = ?
    ORDER BY created_at DESC
");
$stmt->execute([$id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$esc = static function ($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
};

$page_title = "Customer Insights";
require "../includes/header.php";
?>

<style>
.insights-page {
    max-width: 1150px;
    margin: 35px auto;
    padding: 0 20px 50px;
    color: #29231f;
}

.insights-heading {
    margin-bottom: 25px;
}

.insights-heading h1 {
    font-size: 29px;
    font-weight: 800;
    margin: 0 0 8px;
}

.insights-heading p {
    color: #81766e;
    margin: 0;
}

.back-link {
    display: inline-block;
    margin-bottom: 20px;
    color: #c65328;
    text-decoration: none;
    font-weight: 750;
}

.profile-card,
.insight-card {
    background: white;
    border: 1px solid #f0e7df;
    border-radius: 17px;
    padding: 23px;
    margin-bottom: 20px;
    box-shadow: 0 5px 20px rgba(60,35,15,.04);
}

.profile-card h2 {
    margin: 0 0 18px;
    color: #d85c2c;
}

.profile-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 17px;
}

.profile-label {
    color: #897d74;
    font-size: 12px;
    margin-bottom: 5px;
}

.profile-value {
    font-weight: 750;
    overflow-wrap: anywhere;
}

.insight-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 25px;
}

.insight-stat {
    background: #fff4ec;
    border: 1px solid #f5dfd0;
    border-radius: 15px;
    padding: 19px;
}

.insight-stat span {
    color: #8a7162;
    font-size: 13px;
    font-weight: 650;
}

.insight-stat h2 {
    color: #e96832;
    font-size: 25px;
    margin: 10px 0 0;
}

.insights-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.insight-card h3 {
    margin: 0 0 20px;
    font-size: 18px;
}

.food-row,
.month-row {
    display: grid;
    grid-template-columns: 1fr 1.5fr 40px;
    gap: 10px;
    align-items: center;
    margin: 17px 0;
    font-size: 13px;
}

.food-name {
    font-weight: 650;
    overflow-wrap: anywhere;
}

.bar-track {
    height: 12px;
    background: #f5eee8;
    border-radius: 20px;
    overflow: hidden;
}

.bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #f49a62, #ed6330);
    border-radius: 20px;
}

.bar-number {
    text-align: right;
    font-weight: 800;
}

.insight-table-wrap {
    overflow-x: auto;
}

.insight-table {
    width: 100%;
    min-width: 700px;
    border-collapse: collapse;
}

.insight-table th,
.insight-table td {
    padding: 13px;
    text-align: left;
    border-bottom: 1px solid #f1eae4;
    font-size: 13px;
}

.insight-table th {
    background: #fff5ed;
    color: #a34b27;
}

.status-pill {
    display: inline-block;
    padding: 6px 10px;
    background: #fff0e5;
    color: #bd5428;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 750;
}

.empty-insight {
    color: #897d74;
    background: #fff8f3;
    padding: 15px;
    border-radius: 10px;
    font-size: 13px;
}

@media(max-width: 750px) {
    .insight-stats {
        grid-template-columns: repeat(2, 1fr);
    }

    .insights-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 480px) {
    .profile-grid {
        grid-template-columns: 1fr;
    }

    .insights-page {
        padding-left: 12px;
        padding-right: 12px;
    }
}
</style>

<div class="insights-page">

    <a href="customers.php" class="back-link">
        ← Back to Customers
    </a>

    <div class="insights-heading">
        <h1>Customer Insights 📊</h1>
        <p>Customer profile, food preferences and order performance.</p>
    </div>

    <!-- CUSTOMER PROFILE -->

    <div class="profile-card">
        <h2>👤 <?= $esc($customer["name"]) ?></h2>

        <div class="profile-grid">

            <div>
                <div class="profile-label">Email Address</div>
                <div class="profile-value"><?= $esc($customer["email"]) ?></div>
            </div>

            <div>
                <div class="profile-label">Phone Number</div>
                <div class="profile-value"><?= $esc($customer["phone"]) ?></div>
            </div>

            <div>
                <div class="profile-label">City</div>
                <div class="profile-value">
                    <?= $esc($customer["city"] ?: "Not provided") ?>
                </div>
            </div>

            <div>
                <div class="profile-label">Registered On</div>
                <div class="profile-value">
                    <?= $esc(date("d M Y", strtotime($customer["created_at"]))) ?>
                </div>
            </div>

        </div>
    </div>

    <!-- SUMMARY -->

    <div class="insight-stats">

        <div class="insight-stat">
            <span>Total Orders</span>
            <h2><?= (int)$summary["total_orders"] ?></h2>
        </div>

        <div class="insight-stat">
            <span>Delivered</span>
            <h2><?= (int)$summary["delivered"] ?></h2>
        </div>

        <div class="insight-stat">
            <span>Cancelled</span>
            <h2><?= (int)$summary["cancelled"] ?></h2>
        </div>

        <div class="insight-stat">
            <span>Total Spent</span>
            <h2>₹<?= number_format((float)$summary["total_spent"], 2) ?></h2>
        </div>

    </div>

    <div class="insights-grid">

        <!-- TOP FOODS -->

        <div class="insight-card">
            <h3>🏆 Frequently Ordered Foods</h3>

            <?php if ($topFoods): ?>

                <?php
                $maxFood = max(
                    1,
                    max(array_column($topFoods, "quantity"))
                );
                ?>

                <?php foreach ($topFoods as $food): ?>

                    <?php
                    $width = ((int)$food["quantity"] / $maxFood) * 100;
                    ?>

                    <div class="food-row">

                        <div class="food-name">
                            <?= $esc($food["food_name"]) ?>
                        </div>

                        <div class="bar-track">
                            <div class="bar-fill"
                                 style="width:<?= $width ?>%">
                            </div>
                        </div>

                        <div class="bar-number">
                            <?= (int)$food["quantity"] ?>
                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="empty-insight">
                    No food order history available.
                </div>

            <?php endif; ?>
        </div>

        <!-- MONTHLY TRENDS -->

        <div class="insight-card">
            <h3>📈 Monthly Order Trends</h3>

            <?php foreach ($months as $month): ?>

                <?php
                $width = ($month["count"] / $maxMonthly) * 100;
                ?>

                <div class="month-row">

                    <div><?= $esc($month["label"]) ?></div>

                    <div class="bar-track">
                        <div class="bar-fill"
                             style="width:<?= $width ?>%">
                        </div>
                    </div>

                    <div class="bar-number">
                        <?= $month["count"] ?>
                    </div>

                </div>

            <?php endforeach; ?>
        </div>

    </div>

    <!-- ORDER HISTORY -->

    <h2 style="margin:35px 0 18px;font-size:21px">
        Complete Order History
    </h2>

    <div class="insight-card insight-table-wrap">

        <?php if ($orders): ?>

            <table class="insight-table">

                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Order Date</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Details</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($orders as $order): ?>

                    <tr>
                        <td>#FH<?= (int)$order["id"] ?></td>

                        <td>
                            <?= $esc(date(
                                "d M Y",
                                strtotime($order["created_at"])
                            )) ?>
                        </td>

                        <td>
                            ₹<?= number_format(
                                (float)$order["total_amount"], 2
                            ) ?>
                        </td>

                        <td><?= $esc($order["payment_method"]) ?></td>

                        <td>
                            <span class="status-pill">
                                <?= $esc($order["status"]) ?>
                            </span>
                        </td>

                        <td>
                            <a
                                href="order-details.php?id=<?= (int)$order["id"] ?>"
                                style="color:#c65328;font-weight:750;text-decoration:none"
                            >
                                View
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        <?php else: ?>

            <div class="empty-insight">
                This customer has not placed any orders yet.
            </div>

        <?php endif; ?>

    </div>

</div>

<?php require "../includes/footer.php"; ?>
