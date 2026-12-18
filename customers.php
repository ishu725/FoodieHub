
<?php
$prefix = "../";

require_once "../includes/config.php";
require_admin();

/* CUSTOMER SEARCH */

$search = trim($_GET["q"] ?? "");

$sql = "
    SELECT
        u.id,
        u.name,
        u.email,
        u.phone,
        u.city,
        u.created_at,
        COUNT(o.id) AS total_orders,
        SUM(CASE WHEN o.status = 'Delivered' THEN 1 ELSE 0 END) AS delivered_orders,
        COALESCE(SUM(
            CASE WHEN o.status = 'Delivered' THEN o.total_amount ELSE 0 END
        ), 0) AS total_spent
    FROM users u
    LEFT JOIN orders o ON o.user_id = u.id
";

$params = [];

if ($search !== "") {
    $sql .= "
        WHERE u.name LIKE ?
           OR u.email LIKE ?
           OR u.phone LIKE ?
           OR u.city LIKE ?
    ";

    $term = "%" . $search . "%";
    $params = [$term, $term, $term, $term];
}

$sql .= "
    GROUP BY u.id, u.name, u.email, u.phone,
             u.city, u.created_at
    ORDER BY u.created_at DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalCustomers = (int)$pdo->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

$esc = static function ($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
};

$page_title = "Customer Management";
require "../includes/header.php";
?>

<style>
.customer-page {
    max-width: 1250px;
    margin: 35px auto;
    padding: 0 20px 50px;
    color: #29231f;
}

.customer-heading {
    margin-bottom: 25px;
}

.customer-heading h1 {
    font-size: 30px;
    margin: 0 0 8px;
    font-weight: 800;
}

.customer-heading p {
    color: #81766e;
    margin: 0;
}

.customer-summary {
    background: #fff4ec;
    border: 1px solid #f5dfd0;
    padding: 22px;
    border-radius: 16px;
    margin-bottom: 25px;
}

.customer-summary span {
    color: #8a7162;
    font-size: 14px;
    font-weight: 650;
}

.customer-summary h2 {
    color: #e96832;
    font-size: 29px;
    margin: 8px 0 0;
}

.customer-search {
    display: flex;
    gap: 10px;
    margin-bottom: 22px;
}

.customer-search input {
    flex: 1;
    min-width: 0;
    padding: 13px 15px;
    border: 1px solid #e8dcd2;
    border-radius: 10px;
    font-size: 14px;
    outline: none;
}

.customer-search input:focus {
    border-color: #ed6b36;
}

.customer-search button {
    border: 0;
    background: #ed6b36;
    color: white;
    padding: 12px 20px;
    border-radius: 10px;
    font-weight: 750;
    cursor: pointer;
}

.customer-search button:hover {
    background: #ce5123;
}

.clear-search {
    align-self: center;
    color: #bd5428;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
}

.customer-table-wrap {
    overflow-x: auto;
    background: white;
    border: 1px solid #f0e7df;
    border-radius: 16px;
}

.customer-table {
    width: 100%;
    min-width: 1050px;
    border-collapse: collapse;
}

.customer-table th,
.customer-table td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #f1eae4;
    font-size: 13px;
}

.customer-table th {
    background: #fff5ed;
    color: #a34b27;
    font-weight: 800;
}

.customer-table tr:last-child td {
    border-bottom: none;
}

.customer-name {
    font-weight: 800;
    color: #39302a;
}

.customer-muted {
    color: #857970;
    margin-top: 4px;
    font-size: 12px;
}

.customer-money {
    color: #d75d2b;
    font-weight: 800;
}

.insights-btn {
    display: inline-block;
    padding: 9px 13px;
    background: #ed6b36;
    color: white;
    border-radius: 9px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 750;
    white-space: nowrap;
}

.insights-btn:hover {
    background: #ce5123;
    color: white;
}

.history-row td {
    background: #fffaf6;
    padding: 18px !important;
}

.history-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    min-width: 650px;
}

.history-table th,
.history-table td {
    padding: 10px;
    border: 1px solid #f1e6dd;
    text-align: left;
    font-size: 12px;
}

.history-table th {
    background: #fff0e5;
    color: #a34b27;
}

.order-status {
    display: inline-block;
    background: #fff0e5;
    color: #bd5428;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 750;
}

.history-toggle {
    color: #bd5428;
    font-weight: 750;
    cursor: pointer;
    font-size: 12px;
}

.empty-message {
    text-align: center;
    padding: 35px;
    color: #897d74;
}

@media(max-width: 600px) {
    .customer-heading h1 {
        font-size: 25px;
    }

    .customer-search {
        flex-wrap: wrap;
    }

    .customer-search input {
        flex-basis: 100%;
    }
}
</style>

<div class="customer-page">

    <div class="customer-heading">
        <h1>Customer Management 👥</h1>
        <p>Manage customers, view order history and explore customer insights.</p>
    </div>

    <div class="customer-summary">
        <span>Total Registered Customers</span>
        <h2><?= number_format($totalCustomers) ?></h2>
    </div>

    <!-- SEARCH -->

    <form method="GET" class="customer-search">

        <input
            type="text"
            name="q"
            placeholder="Search name, email, phone or city..."
            value="<?= $esc($search) ?>"
        >

        <button type="submit">Search</button>

        <?php if ($search !== ""): ?>
            <a href="customers.php" class="clear-search">Clear</a>
        <?php endif; ?>

    </form>

    <!-- CUSTOMER TABLE -->

    <div class="customer-table-wrap">

        <table class="customer-table">

            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>City</th>
                    <th>Total Orders</th>
                    <th>Delivered</th>
                    <th>Total Spent</th>
                    <th>Registered</th>
                    <th>Order History</th>
                    <th>Insights</th>
                </tr>
            </thead>

            <tbody>

            <?php if (!empty($customers)): ?>

                <?php foreach ($customers as $customer): ?>

                    <tr>

                        <td>
                            <div class="customer-name">
                                <?= $esc($customer["name"]) ?>
                            </div>

                            <div class="customer-muted">
                                <?= $esc($customer["email"]) ?>
                            </div>
                        </td>

                        <td><?= $esc($customer["phone"]) ?></td>

                        <td>
                            <?= $esc($customer["city"] ?: "Not provided") ?>
                        </td>

                        <td>
                            <?= number_format((int)$customer["total_orders"]) ?>
                        </td>

                        <td>
                            <?= number_format((int)$customer["delivered_orders"]) ?>
                        </td>

                        <td class="customer-money">
                            ₹<?= number_format((float)$customer["total_spent"], 2) ?>
                        </td>

                        <td>
                            <?= $esc(date(
                                "d M Y",
                                strtotime($customer["created_at"])
                            )) ?>
                        </td>

                        <td>
                            <details>
                                <summary class="history-toggle">
                                    View Orders
                                </summary>

                                <div style="display:none"></div>
                            </details>

                            <a
                                href="customer-insights.php?id=<?= (int)$customer["id"] ?>"
                                class="insights-btn"
                                style="margin-top:8px"
                            >
                                View History
                            </a>
                        </td>

                        <td>
                            <a
                                href="customer-insights.php?id=<?= (int)$customer["id"] ?>"
                                class="insights-btn"
                            >
                                📊 View Insights
                            </a>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="9" class="empty-message">
                        No customers found.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require "../includes/footer.php"; ?>
