<?php
session_start();
include('../connect.php');

// Ensure user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id']; // Retrieve user ID from session

// Fetch all products (both active and inactive)
$sql = "SELECT * FROM products";
$result = $conn->query($sql);
$products = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Count items in cart for the logged-in user
$cart_count = 0;
$cartSql = "SELECT SUM(quantity) AS total_items FROM cart WHERE user_id = '$user_id'";
$cartResult = $conn->query($cartSql);
if ($cartResult && $cartRow = $cartResult->fetch_assoc()) {
    $cart_count = $cartRow['total_items'] ?? 0; // Default to 0 if no items
}

// Handle Add to Cart form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // Check if the product is already in the cart
    $checkCartSql = "SELECT * FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
    $cartResult = $conn->query($checkCartSql);

    if ($cartResult && $cartResult->num_rows > 0) {
        // If product is already in the cart
        echo "<script>alert('Product is already in your cart!');</script>";
    } else {
        // Check if enough quantity is available for active products
        $checkQuantitySql = "SELECT quantity FROM products WHERE id = '$product_id' AND status = 'active'";
        $quantityResult = $conn->query($checkQuantitySql);
        $productData = $quantityResult->fetch_assoc();
        
        if ($productData && $productData['quantity'] >= $quantity) {
            // Insert into cart
            $sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', '$quantity')";
            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('Product added to cart!');</script>";
                header("Location: shop.php");
                exit();
            } else {
                echo "<script>alert('Error: " . $conn->error . "');</script>";
            }
        } else {
            echo "<script>alert('Error: Not enough quantity available!');</script>";
        }
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PC Zone</title>
    <link rel="stylesheet" href="shop6.css">
     <link rel="stylesheet" href="../../css/shopnav.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" type="image/jpg/png" href="../../img/logo.png">
    <style>
        .cart-icon {
            position: relative;
        }

        /* .shop {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
        } */
       
       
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
                <a href="user-profile.php" class="user">
                    <i class="bi bi-person"></i> <!-- Icon only for User -->
                </a>
                <a href="../logout.php" class="btn">Log out</a>
            </div>
        </div>
    </nav>

    <!-- Computers Section -->
    <h1 id="computer">Laptops and PCs</h1>
    <div class="shop" id="shop-computer">
        <?php
        foreach ($products as $product) {
            if ($product['category'] == 'traditional') {
                echo "<div class='card'>";
                echo "<img src='../admin/uploads/" . $product['image'] . "' alt='" . $product['name'] . "'>";
                echo "<h2>" . $product['name'] . "</h2>";
                echo "<p>Price: Npr " . $product['price'] . "</p>";
                echo "<p>Quantity Left: " . $product['quantity'] . "</p>";
                echo "<p>Status: " . $product['status'] . "</p>";

                if ($product['status'] == 'active') {
                    echo "<form method='post' action=''>";
                    echo "<input type='hidden' name='product_id' value='" . $product['id'] . "'>";
                    echo "<label for='quantity'>Quantity: </label>";
                    echo "<input type='number' name='quantity' value='1' min='1' max='" . $product['quantity'] . "' required>";
                    echo "<button type='submit' name='add_to_cart'>Add to Cart</button>";
                    echo "</form>";

                    // View Details Button
                    echo "<a href='view-product.php?product_id=" . $product['id'] . "' class='view-details-button'>View Details</a>";
                } else {
                    echo "<p>This product is currently unavailable.</p>";
                }
                echo "</div>";
            }
        }
        ?>
    </div>

    <!-- Miscellaneous Section -->
    <h1 id="miscellaneous">Miscellaneous</h1>
    <div class="shop" id="shop-miscellaneous">
        <?php
        foreach ($products as $product) {
            if ($product['category'] == 'Miscellaneous') {
                echo "<div class='card'>";
                echo "<img src='../admin/uploads/" . $product['image'] . "' alt='" . $product['name'] . "'>";
                echo "<h2>" . $product['name'] . "</h2>";
                echo "<p>Price: Npr " . $product['price'] . "</p>";
                echo "<p>Quantity Left: " . $product['quantity'] . "</p>";
                echo "<p>Status: " . $product['status'] . "</p>";

                if ($product['status'] == 'active') {
                    echo "<form method='post' action=''>";
                    echo "<input type='hidden' name='product_id' value='" . $product['id'] . "'>";
                    echo "<label for='quantity'>Quantity: </label>";
                    echo "<input type='number' name='quantity' value='1' min='1' max='" . $product['quantity'] . "' required>";
                    echo "<button type='submit' name='add_to_cart'>Add to Cart</button>";
                    echo "</form>";

                    // View Details Button
                    echo "<a href='view-product.php?product_id=" . $product['id'] . "' class='view-details-button'>View Details</a>";
                } else {
                    echo "<p>This product is currently unavailable.</p>";
                }
                echo "</div>";
            }
        }
        ?>
    </div>

    <!-- Drives and Parts Section -->
    <h1 id="drives-and-parts">Drives and Parts</h1>
    <div class="shop" id="shop-drives-and-parts">
        <?php
        foreach ($products as $product) {
            if ($product['category'] == 'Drives and Parts') {
                echo "<div class='card'>";
                echo "<img src='../admin/uploads/" . $product['image'] . "' alt='" . $product['name'] . "'>";
                echo "<h2>" . $product['name'] . "</h2>";
                echo "<p>Price: Npr " . $product['price'] . "</p>";
                echo "<p>Quantity Left: " . $product['quantity'] . "</p>";
                echo "<p>Status: " . $product['status'] . "</p>";

                if ($product['status'] == 'active') {
                    echo "<form method='post' action=''>";
                    echo "<input type='hidden' name='product_id' value='" . $product['id'] . "'>";
                    echo "<label for='quantity'>Quantity: </label>";
                    echo "<input type='number' name='quantity' value='1' min='1' max='" . $product['quantity'] . "' required>";
                    echo "<button type='submit' name='add_to_cart'>Add to Cart</button>";
                    echo "</form>";

                    // View Details Button
                    echo "<a href='view-product.php?product_id=" . $product['id'] . "' class='view-details-button'>View Details</a>";
                } else {
                    echo "<p>This product is currently unavailable.</p>";
                }
                echo "</div>";
            }
        }
        ?>
    </div>
    <footer class="footer">
        <div class="footertext">
          <h1>PC-Zone</h1>
          <h4>The best product provider</h4>
          <p>Services with warranty</p>
        </div>
        <div class="footertext">
          <h4>Kathmandu</h4>
          <p>pczone@gmail.com</p>
          <p>9898033989</p>
        </div>
        <div class="footertext">
          <h4>For a better future forward</h4>
          <p>Follow us on</p>
          <p>
            <a href="https://www.facebook.com/"><i class="bi bi-facebook"></i></a>
            <a href="https://x.com/"><i class="bi bi-twitter-x"></i></a>
            <a href="https://www.instagram.com/"><i class="bi bi-instagram"></i></a>
          </p>
        </div>
      </footer>
</body>
</html>
