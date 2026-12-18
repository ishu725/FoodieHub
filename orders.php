
<?php
$prefix="../";
require_once "../includes/config.php";
require_admin();

$allowed = ['Placed','Confirmed','Preparing','Out for Delivery','Delivered','Cancelled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if (in_array($status, $allowed, true)) {
        $stmt = $pdo->prepare("UPDATE orders SET status=? WHERE id=?");
        $stmt->execute([$status, $id]);
        $_SESSION['flash'] = "Order status updated.";
    }

    header("Location: orders.php");
    exit;
}

$orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();

$page_title = "Manage Orders";
require "../includes/header.php";
?>

<section class="page-heading admin-heading">
    <span class="eyebrow">ADMIN / ORDERS</span>
    <h1>Manage <em>orders</em></h1>
    <p>Review orders and keep customers updated.</p>
</section>

<div class="table-wrap">
<table>
<thead>
<tr>
    <th>Order</th>
    <th>Customer</th>
    <th>Phone</th>
    <th>Amount</th>
    <th>Date</th>
    <th>Update Status</th>
    <th>Details</th>
</tr>
</thead>

<tbody>
<?php foreach ($orders as $o): ?>
<tr>
    <td>#FH<?= (int)$o['id'] ?></td>

    <td><?= e($o['customer_name']) ?></td>

    <td><?= e($o['phone']) ?></td>

    <td><?= money($o['total_amount']) ?></td>

    <td><?= e(date('d M Y', strtotime($o['created_at']))) ?></td>

    <td>
        <form method="post" class="status-form">
            <input type="hidden" name="id" value="<?= (int)$o['id'] ?>">

            <select name="status">
                <?php foreach ($allowed as $s): ?>
                    <option value="<?= e($s) ?>" <?= $o['status']===$s?'selected':'' ?>>
                        <?= e($s) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn btn-small btn-primary">
                Save
            </button>
        </form>
    </td>

    <td>
        <a class="btn btn-small btn-outline"
           href="order-details.php?id=<?= (int)$o['id'] ?>">
           View Details
        </a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<?php require "../includes/footer.php"; ?>
