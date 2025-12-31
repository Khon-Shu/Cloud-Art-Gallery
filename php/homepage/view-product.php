<?php
session_start();
include('../connect.php');

// Ensure user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id']; // Retrieve user ID from session
$product_id = $_GET['id'] ; // Get product_id from query string

// Fetch product details based on product_id
if ($product_id) {
    $sql = "SELECT * FROM products WHERE id = '$product_id' LIMIT 1";
    $result = $conn->query($sql);
    $product = $result->fetch_assoc();
} else {
    echo "<script>alert('Invalid product ID');</script>";
    exit();
}

// Fetch cart count for logged-in user
$cart_count = 0;
$cartSql = "SELECT SUM(quantity) AS total_items FROM cart WHERE user_id = '$user_id'";
$cartResult = $conn->query($cartSql);
if ($cartResult && $cartRow = $cartResult->fetch_assoc()) {
    $cart_count = $cartRow['total_items'] ?? 0;
}

// Handle Add to Cart form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $quantity = $_POST['quantity'];

    // Check if enough quantity is available for the active product
    if ($product['status'] == 'active' && $product['quantity'] >= $quantity) {
        // Insert into cart
        $sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', '$quantity')";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Product added to cart!');</script>";
            header("Location: shop.php");
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
        }
    } else {
        echo "<script>alert('Error: Not enough quantity available!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Product - PC Zone</title>
    <link rel="stylesheet" href="../../css/shop5.css">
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
        .product-details {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
        }
        .product-card {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 20px;
            width: 400px;
            text-align: center;
        }
        .product-card img {
            max-width: 100%;
            height: auto;
        }
        .view-details-button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .view-details-button:hover {
            background-color: #0056b3;
        }

        /* Style for Add to Cart button */
        button[type="submit"] {
            margin-left: 20px;
            background-color: green;
        color: white;
        padding: 10px 20px;
        font-size: 16px;
        border: none;
            border-radius: 5px;
    cursor: pointer;
        margin-top: 20px;
}

        button[type="submit"]:hover {
            background-color: darkgreen; /* Darker green on hover */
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

    <div class="product-details">
        <div class="product-card">
            <img src="../admin/uploads/<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
            <h2><?= $product['name'] ?></h2>
            <p><strong>Description:</strong> <?= $product['description'] ?></p>
            <p><strong>Price:</strong> Npr <?= $product['price'] ?></p>
            <p><strong>Quantity Left:</strong> <?= $product['quantity'] ?></p>
            <p><strong>Status:</strong> <?= $product['status'] ?></p>

            <?php if ($product['status'] == 'active'): ?>
                <form method="post" action="">
                    <label for="quantity">Quantity:</label>
                    <input type="number" name="quantity" value="1" min="1" max="<?= $product['quantity'] ?>" required>
                    <button type="submit" name="add_to_cart">Add to Cart</button>
                </form>
            <?php else: ?>
                <p>This product is currently unavailable.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
