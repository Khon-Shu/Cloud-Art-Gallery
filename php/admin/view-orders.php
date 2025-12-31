<?php
session_start();
include('connect.php');

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_item_id = $_POST['order_item_id'];
    $new_status = $_POST['new_status'];
    
    $update_sql = "UPDATE order_item SET status = ?, status_updated_at = NOW() WHERE id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("si", $new_status, $order_item_id);
    $stmt->execute();
    
    // Redirect to prevent form resubmission
    header("Location: view-orders.php");
    exit();
}

// Fetch all orders with user and shipping info
$ordersSql = "SELECT o.*, 
              u.firstname, u.lastname, u.email,
              si.fname as shipping_fname, si.lname as shipping_lname,
              si.address, si.province, si.city, si.phone
              FROM orders o
              JOIN users u ON o.user_id = u.Id
              JOIN shipping_info si ON o.user_id = si.user_id
              ORDER BY o.order_date DESC";
$ordersResult = $conn->query($ordersSql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/panel1.css">
    <link rel="icon" type="image/jpg/png" href="../../../img/logo.png">
    <title>Cloud Art Gallery - View Orders</title>
    <style>
        /* ... (keep your existing styles) ... */
        
        .status-form {
            margin-top: 10px;
        }
        .status-badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-pending {
            background-color: #FFF3CD;
            color: #856404;
        }
        .status-successful {
            background-color: #D4EDDA;
            color: #155724;
        }
        .status-declined {
            background-color: #F8D7DA;
            color: #721C24;
        }
        select, button {
            padding: 5px 10px;
            margin-right: 5px;
        }


    
   .order-item img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 4px;
    margin-right: 15px;
}

    
    .order-item {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
  .order-list {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            padding: 20px;
        }

        .order-box {
            width: 100%;
            box-sizing: border-box;
        }

        @media (max-width: 1600px) {
            .order-list {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 1200px) {
            .order-list {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .order-list {
                grid-template-columns: 1fr;
            }
        }
    </style>

    </style>
</head>
<body>
    <nav>
  <a href="admin-panel.html" class="brand">
    <img src="../../img/logo.png" alt="Logo" class="logo" />
  </a>
  <div class="nav-toggle">&#9776;</div>
  <ul class="nav-menu">
    <li><a href="dashboard.php">Dashboard</a></li>
    <li><a href="add-products.php">Add Products</a></li>
    <li><a href="view-orders.php">View Products</a></li>
    <li><a href="account.php">Account</a></li>
    <li><a href="logout.php" class="logout">Logout</a></li>
  </ul>
</nav>
    <!-- NAVBAR (keep your existing navbar) -->
    
    <!-- CONTENT -->
    <section id="content">
        <main>
            <div class="head-title">
                <div class="left">
                    <h1>View Orders</h1>
                </div>
            </div>

            <!-- Order List Section -->
            <div class="order-list">
                <?php if ($ordersResult->num_rows > 0) { 
                    while ($order = $ordersResult->fetch_assoc()) { 
                        // Get order items for this order
                        $orderId = $order['id'];
                        $itemsSql = "SELECT oi.*, p.name, p.image 
                                   FROM order_item oi
                                   JOIN products p ON oi.product_id = p.id
                                   WHERE oi.order_id = $orderId";
                        $itemsResult = $conn->query($itemsSql);
                        ?>
                        <div class="order-box">
                            <h3>Order #<?php echo htmlspecialchars($order['id']); ?> 
                                <span class="status-<?php echo strtolower($order['status']); ?>">
                                    <?php echo htmlspecialchars($order['status']); ?>
                                </span>
                            </h3>
                            
                            <!-- ... (keep your existing order details) ... -->
                            
                            <div class="order-items">
                                <h4>Order Items</h4>
                                <?php if ($itemsResult->num_rows > 0) { 
                                    while ($item = $itemsResult->fetch_assoc()) { ?>
                                        <div class="order-item">
                                            <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                            <div class="order-item-info">
                                                <p><strong><?php echo htmlspecialchars($item['name']); ?></strong></p>
                                                <p>Quantity: <?php echo htmlspecialchars($item['quantity']); ?></p>
                                                <p>Price: Npr <?php echo number_format($item['price'], 2); ?></p>
                                                
                                                <!-- Status Display and Update Form -->
                                                <div class="status-form">
                                                    <span class="status-badge status-<?php echo $item['status']; ?>">
                                                        <?php echo ucfirst($item['status']); ?>
                                                    </span>
                                                    <?php if ($item['status_updated_at']) { ?>
                                                        <small>(Updated: <?php echo date('M d, Y H:i', strtotime($item['status_updated_at'])); ?>)</small>
                                                    <?php } ?>
                                                    
                                                    <form method="post" style="display: inline-block;">
                                                        <input type="hidden" name="order_item_id" value="<?php echo $item['id']; ?>">
                                                        <select name="new_status">
                                                            <option value="pending" <?php echo $item['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                            <option value="successful" <?php echo $item['status'] == 'successful' ? 'selected' : ''; ?>>Successful</option>
                                                            <option value="declined" <?php echo $item['status'] == 'declined' ? 'selected' : ''; ?>>Declined</option>
                                                        </select>
                                                        <button type="submit" name="update_status">Update</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php }
                                } else { ?>
                                    <p>No items found for this order.</p>
                                <?php } ?>
                            </div>
                        </div>
                <?php }
                } else { ?>
                    <p>No orders found.</p>
                <?php } ?>
            </div>
        </main>
    </section>
</body>
</html>
<?php $conn->close(); ?>