<?php
session_start();
include '../../connect.php';

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Count items in cart
$cart_count = 0;
$cartSql = "SELECT SUM(quantity) AS total_items FROM cart WHERE user_id = '$user_id'";
$cartResult = $conn->query($cartSql);
if ($cartResult && $cartRow = $cartResult->fetch_assoc()) {
    $cart_count = $cartRow['total_items'] ?? 0;
}

// Fetch cart products
$sql = "SELECT cart.quantity, products.name, products.price 
        FROM cart 
        JOIN products ON cart.product_id = products.id 
        WHERE cart.user_id = $user_id";

$result = $conn->query($sql);
$totalAmount = 0;
$cartItems = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cartItems[] = $row;
        $totalAmount += $row['price'] * $row['quantity'];
    }
} else {
    echo "<div class='alert alert-warning text-center'>Your cart is empty.</div>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Cloud Art Gallery</title>
    <link rel="stylesheet" href="../../../css/shipping1.css">
    <link rel="stylesheet" href="../../../css/navigation.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" type="png" href="../../../img/logo.png">
    <style>
        .cart-icon {
            position: relative;
        }
        .cart-count {
            position: absolute;
            top: -10px;
            right: -10px;
            background: red;
            color: white;
            font-size: 12px;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 50%;
        }
        .cart-summary {
            padding: 10px;
            border: 1px solid #ccc;
            margin-bottom: 30px;
            background: #f7f7f7;
        }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="navdiv">
        <div class="logo">
            <a href="home.php"><img src="../../../img/logo.png" alt="Logo" class="logo-img"></a> 
        </div>
        <ul class="nav-links">
            <li>
                <a class="link" href="../home.php">Home</a>
                <a class="link" href="../shop.php">Shop</a>
                <a class="link" href="../order-placed.php">View Order</a>
                <a class="link" href="../about.php">About Us</a>
                <a href="cart.php" class="cart-icon">
                    <i class="bi bi-cart"></i>
                    <?php if ($cart_count > 0): ?>
                        <span class="cart-count"><?= $cart_count ?></span>
                    <?php endif; ?>
                </a>
            </li>
        </ul>
        <div class="nav-buttons">
            <a href="user-profile.php" class="user">
                <i class="bi bi-person"></i>
            </a>
            <a href="../logout.php" class="btn">Log out</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="head-title">
        <h1>Shipping Information & Payment</h1>
    </div>

    <!-- CART SUMMARY -->
    <div class="cart-summary">
        <h3>Your Cart</h3>
        <?php foreach ($cartItems as $item): ?>
            <p>
                <strong><?= $item['name'] ?></strong> — 
                Quantity: <?= $item['quantity'] ?> — 
                Subtotal: Rs. <?= number_format($item['price'] * $item['quantity'], 2) ?>
            </p>
        <?php endforeach; ?>
        <h5>Total Amount: Rs. <?= number_format($totalAmount, 2) ?></h5>
    </div>

    <!-- SHIPPING FORM -->
    <form id="form" method="post" action="payment-request.php" onsubmit="return validateForm()">
        <div class="input-box">
            <label for="fname">First Name</label>
            <input type="text" name="fname" id="fname" required>
        </div>

        <div class="input-box">
            <label for="lname">Last Name</label>
            <input type="text" name="lname" id="lname" required>
        </div>

        <div class="input-box">
            <label for="address">Street Address</label>
            <input type="text" name="address" id="address" required>
        </div>

        <div class="input-box">
            <label for="province">State/Province</label>
            <select name="province" id="province" required>
                <option value="" selected>Please choose your province</option>
                <option value="p1">Province 1 / Koshi</option>
                <option value="p2">Province 2 / Madhesh</option>
                <option value="p3">Bagmati Province</option>
                <option value="p4">Gandaki Province</option>
                <option value="p5">Lumbini Province</option>
                <option value="p6">Karnali Pradesh</option>
                <option value="p7">Sudurpashchim Pradesh</option>
            </select>
        </div>

        <div class="input-box">
            <label for="city">City</label>
            <input type="text" id="city" name="city" required>
        </div>

        <div class="input-box">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" required>
        </div>

        <!-- Hidden Fields for Payment -->
        <input type="hidden" name="inputAmount4" value="<?= $totalAmount ?>">
        <input type="hidden" name="inputPurchasedOrderId4" value="<?= uniqid('PO-') ?>">
        <input type="hidden" name="inputPurchasedOrderName" value="Order for User ID <?= $user_id ?>">

        <button type="submit" id="next" name="submit">Pay with Khalti</button>
    </form>
</div>

<script>
    function validateForm() {
        const phone = document.getElementById('phone').value;
        const pattern = /^[0-9]{10}$/;
        if (!pattern.test(phone)) {
            alert('Phone number must be exactly 10 digits (e.g., 9841234567)');
            return false;
        }
        return true;
    }
</script>
</body>
</html>
