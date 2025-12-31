<?php
session_start();
include('../connect.php');

// Ensure user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: ../index.php");
    exit();
}

// Get the logged-in user's ID
$user_id = $_SESSION['user_id'];

// Handle Order Cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order'])) {
    $order_item_id = $_POST['order_item_id'];
    
    // Update the status of the order item to "Cancelled" only if it's still pending
    $sql = "UPDATE order_item SET status = 'Cancelled', status_updated_at = NOW() 
            WHERE id = '$order_item_id' AND status = 'Pending' AND 
            EXISTS (SELECT 1 FROM orders o JOIN order_item oi ON o.id = oi.order_id 
                   WHERE oi.id = '$order_item_id' AND o.user_id = '$user_id')";
    
    if ($conn->query($sql)) {
        echo "<script>alert('Product cancelled successfully!'); window.location.href='order-placed.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error cancelling product: " . $conn->error . "');</script>";
    }
}
$cart_count = 0;
$cartSql = "SELECT SUM(quantity) AS total_items FROM cart WHERE user_id = '$user_id'";
$cartResult = $conn->query($cartSql);
if ($cartResult && $cartRow = $cartResult->fetch_assoc()) {
    $cart_count = $cartRow['total_items'] ?? 0;
}

// Fetch all order items with product details
$sql = "SELECT oi.id as order_item_id, oi.order_id, oi.status, oi.status_updated_at, 
               oi.quantity, oi.price as item_price,
               p.id as product_id, p.name, p.image, p.price as product_price,
               o.order_date
        FROM order_item oi
        JOIN products p ON oi.product_id = p.id
        JOIN orders o ON oi.order_id = o.id
        WHERE o.user_id = '$user_id'
        ORDER BY o.order_date DESC, oi.id DESC";
$result = $conn->query($sql);
$order_items = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $order_items[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Cloud Art Gallery - My Orders</title>
    <link rel="stylesheet" href="../../css/order-placed2.css">
    <link rel="stylesheet" href="../../css/navigation.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" type="image/jpg/png" href="../../img/logo.png">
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
        body {
            background-color: #f8f9fa;
            color: #333;
        }
        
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

        .notification-icon {
            font-size: 24px;
            color: green;
            margin-left: 10px;
        }

        .notification-message {
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
        }
        
        .order-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        
        .order-items-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 20px;
        }
        
        .order-item-card {
            width: 280px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            background: white;
            color: #000; /* Black text */
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .order-item-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 4px;
            margin-bottom: 10px;
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 10px;
            display: inline-block;
        }
        
        .status-pending {
            background-color: #FFF3CD;
            color: #856404;
        }
        
        .status-successful {
            background-color: #D4EDDA;
            color: #155724;
        }
        
        .status-cancelled {
            background-color: #F8D7DA;
            color: #721C24;
        }
        
        .cancel-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
            width: 100%;
            transition: background-color 0.3s;
        }
        
        .cancel-btn:hover {
            background-color: #c82333;
        }
        
        .order-item-details {
            margin-bottom: 10px;
        }
        
        .order-item-details p {
            margin: 5px 0;
            color: #000; /* Black text */
        }
        
        .order-item-details strong {
            color: #000; /* Black text */
        }
    </style>
</head>
<body>

     <nav class="navbar">
        <div class="navdiv">
            <div class="logo">
                <a href="home.php"><img src="../../img/logo.png" alt="Logo" class="logo-img"></a> 
            </div>
            <ul class="nav-links">
                <li>
                    <a class="link" href="home.php">Home</a>
                    <a class="link" href="shop.php">Shop</a>
                    <a class="link" href="order-placed.php">View Order</a>
                    <a class="link" href="about.php">About Us</a>
                    <a href="cart.php" class="cart-icon">
                        <i class="bi bi-cart"></i>
                        <?php if ($cart_count > 0): ?>
                            <span class="cart-count"><?= $cart_count ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            </ul>
            <div class="nav-buttons">
                <a href="user-profile.php" class="user"><i class="bi bi-person"></i></a>
                <a href="../logout.php" class="btn">Log out</a>
            </div>
        </div>
    </nav>

    <div class="order-container">
        <h1>My Order Items</h1>
        
        <?php if (!empty($order_items)): ?>
            <div class="order-items-container">
                <?php foreach ($order_items as $item): ?>
                    <div class="order-item-card">
                        <img src="../admin/uploads/<?php echo htmlspecialchars($item['image']); ?>" 
                             alt="<?php echo htmlspecialchars($item['name']); ?>" 
                             class="order-item-img">
                        
                        <div class="order-item-details">
                            <h3 style="color: #000;"><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p><strong>Order #:</strong> <?php echo $item['order_id']; ?></p>
                            <p><strong>Quantity:</strong> <?php echo $item['quantity']; ?></p>
                            <p><strong>Price:</strong> Npr <?php echo number_format($item['item_price'], 2); ?></p>
                            <p><strong>Subtotal:</strong> Npr <?php echo number_format($item['item_price'] * $item['quantity'], 2); ?></p>
                            <p><strong>Order Date:</strong> <?php echo date('M d, Y', strtotime($item['order_date'])); ?></p>
                        </div>
                        
                        <div class="status-badge status-<?php echo strtolower($item['status']); ?>">
                            <?php echo $item['status']; ?>
                            <?php if ($item['status_updated_at']): ?>
                                <br><small><?php echo date('M d, Y', strtotime($item['status_updated_at'])); ?></small>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($item['status'] === 'Successful'): ?>
                            <div class="notification-message">
                                <i class="bi bi-check-circle notification-icon"></i>
                                <b>This product has been verified and will be delivered shortly!</b>
                            </div>
                        <?php elseif ($item['status'] === 'Pending'): ?>
                            <form method="post" action="">
                                <input type="hidden" name="order_item_id" value="<?php echo $item['order_item_id']; ?>">
                                <button type="submit" name="cancel_order" class="cancel-btn">Cancel Product</button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>You have not placed any orders yet!</p>
        <?php endif; ?>
    </div>

</body>
</html>