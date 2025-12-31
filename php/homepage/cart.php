<?php
session_start();
include('../connect.php');

// Ensure user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: ../index.php");
    exit();
}

// Get user ID from session
$user_id = $_SESSION['user_id'];

// Handle Add to Cart functionality
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // Check if product already exists in the cart
    $sql = "SELECT * FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Product already exists in the cart
        echo "<script>alert('This product is already in your cart!');</script>";
    } else {
        // Insert new item into the cart with user_id
        $sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', '$quantity')";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Product added to cart!');</script>";
        } else {
            echo "<script>alert('Error adding to cart: " . $conn->error . "');</script>";
        }
    }
}

// Handle Remove from Cart functionality
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_from_cart'])) {
    $cart_id = $_POST['cart_id'];

    // Remove item from cart
    $sql = "DELETE FROM cart WHERE id = '$cart_id' AND user_id = '$user_id'";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Item removed from cart!');</script>";
        header("Location: cart.php");
        exit();
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}

// Handle Update Cart functionality (quantity change)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    $cart_id = $_POST['cart_id'];
    $new_quantity = $_POST['quantity'];

    // Update the quantity of the product in the cart
    $sql = "UPDATE cart SET quantity = '$new_quantity' WHERE id = '$cart_id' AND user_id = '$user_id'";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Cart updated successfully!');</script>";
        header("Location: cart.php");
        exit();
    } else {
        echo "<script>alert('Error updating cart: " . $conn->error . "');</script>";
    }
}

// Fetch cart items
$sql = "SELECT c.*, p.name, p.price, p.image FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = '$user_id'";
$result = $conn->query($sql);
$cartItems = [];
$totalAmount = 0;

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cartItems[] = $row;
        $totalAmount += $row['price'] * $row['quantity'];
    }
}
$cart_count = 0;
$cartSql = "SELECT SUM(quantity) AS total_items FROM cart WHERE user_id = '$user_id'";
$cartResult = $conn->query($cartSql);
if ($cartResult && $cartRow = $cartResult->fetch_assoc()) {
    $cart_count = $cartRow['total_items'] ?? 0; // Default to 0 if no items
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cloud Art Gallery - Cart</title>
    <link rel="stylesheet" href="../../css/cart1.css">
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
        .quantity-input {
            width: 50px;
            text-align: center;
        }

form {
    display: flex; 
    align-items: center; 
    gap: 10px;
}

/* Style for the quantity input */
.quantity-input {
    width: 60px;
    padding: 5px;
    font-size: 16px;
    border-radius: 5px; 
    border: 1px solid #ccc; 
    text-align: center; 
}

/* Style for the Update button */
button[type="submit"][name="update_cart"] {
    background-color: #007BFF; 
    color: white; 
    padding: 10px 20px; 
    border: none; 
    border-radius: 5px; 
    font-size: 14px; 
    cursor: pointer; 
    transition: background-color 0.3s ease; 
}

/* Hover effect for the Update button */
button[type="submit"][name="update_cart"]:hover {
    background-color: #0056b3; 
}
/* Active state for the Update button */
button[type="submit"][name="update_cart"]:active {
    background-color: #003f7f;
}

/* Focused state for the Update button */
button[type="submit"][name="update_cart"]:focus {
    outline: none;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.5); 
}


    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navdiv">
            <div class="logo">
                <a href="home.html"><img src="../../img/logo.png" alt="Logo" class="logo-img"></a> 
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
                <a href="user-profile.php" class="user">
                    <i class="bi bi-person"></i> <!-- Icon only for User -->
                </a>
                <a href="../logout.php" class="btn">Log out</a>
            </div>
        </div>
    </nav>

    <h1>Your Cart</h1>
    <div class="cart-container">
        <?php if (!empty($cartItems)): ?>
            <table>
                <tr>
                    <th>Product Image</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($cartItems as $item): ?>
                    <?php $subtotal = $item['price'] * $item['quantity']; ?>
                    <tr>
                        <td><img src="../admin/uploads/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" width="100"></td>
                        <td><?php echo $item['name']; ?></td>
                        <td>Npr <?php echo number_format($item['price'], 2); ?></td>
                        <td>
                            <form method="post" action="cart.php">
                                <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" class="quantity-input" min="1">
                                <button type="submit" name="update_cart">Update</button>
                            </form>
                        </td>
                        <td>Npr <?php echo number_format($subtotal, 2); ?></td>
                        <td>
                            <form method="post" action="cart.php">
                                <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                <button type="submit" name="remove_from_cart">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <div class="total-amount">
                <h3>Grand Total: Npr <?php echo number_format($totalAmount, 2); ?></h3>
            </div>
        <?php else: ?>
            <p>Your cart is empty!</p>
        <?php endif; ?>
        
        <div class="payment">
            <a href="payment/checkout.php">
                <button type="button">Proceed To Checkout</button>
            </a>
        </div>
    </div>
</body>
</html>
