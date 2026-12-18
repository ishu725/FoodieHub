
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$port = "3308";
$dbname = "foodiehub";
$dbuser = "root";
$dbpass = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $dbuser,
        $dbpass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit;
    }
}

function is_admin() {
    return !empty($_SESSION['is_admin']);
}

function require_admin() {
    if (!is_admin()) {
        header("Location: login.php");
        exit;
    }
}

function money($amount) {
    return "₹" . number_format((float)$amount, 2);
}

function cart_count() {
    return array_sum($_SESSION['cart'] ?? []);
}

function get_cart_items(PDO $pdo) {
    $cart = $_SESSION['cart'] ?? [];

    if (!$cart) return [];

    $ids = array_map('intval', array_keys($cart));
    $marks = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare(
        "SELECT * FROM foods WHERE id IN ($marks) AND is_available=1"
    );

    $stmt->execute($ids);
    $items = [];

    foreach ($stmt->fetchAll() as $food) {
        $food['quantity'] = max(1, (int)($cart[$food['id']] ?? 1));
        $items[] = $food;
    }

    return $items;
}
