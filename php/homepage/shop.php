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
    <title>Cloud Art Gallery</title>
    <link rel="stylesheet" href="../../css/shop.css">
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
        .shop {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
        }
        .card {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            text-align: center;
            width: 300px;
        }
    /* Add these new styles */
    .product-form {
        margin-top: 15px;
    }
    
    .quantity-container {
        margin-bottom: 10px;
    }
    
    .quantity-input {
        width: 60px;
        padding: 5px;
        text-align: center;
        border: 1px solid #ddd;
        border-radius: 4px;
    }
    
    .button-container {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    
    .add-to-cart-btn {
        background-color: #28a745; /* Green */
        color: white;
        border: none;
        padding: 10px;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
        transition: background-color 0.3s;
    }
    
    .add-to-cart-btn:hover {
        background-color: #218838; /* Darker green */
    }
    
    .view-details-btn {
        background-color: #007bff; /* Blue */
        color: white;
        border: none;
        padding: 10px;
        border-radius: 4px;
        cursor: pointer;
        text-align: center;
        text-decoration: none;
        font-weight: bold;
        transition: background-color 0.3s;
    }
    
    .view-details-btn:hover {
        background-color: #0056b3; /* Darker blue */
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
                <a href="user-profile.php" class="user">
                    <i class="bi bi-person"></i> <!-- Icon only for User -->
                </a>
                <a href="../logout.php" class="btn">Log out</a>
            </div>
        </div>
    </nav>

    <h1 id="traditional">Traditional Nepali Art</h1>
    <div class="shop" id="shop">
        <?php
        // Display all products for Traditional Nepali Art category
        foreach ($products as $product) {
            if ($product['category'] == 'traditional') {
                echo "<div class='card'>";
                echo "<img src='../admin/uploads/" . $product['image'] . "' alt='" . $product['name'] . "'>";
                echo "<h2>" . $product['name'] . "</h2>";
                echo "<p>" . $product['description'] . "</p>";
                echo "<p>Price: Npr " . $product['price'] . "</p>";
                echo "<p>Quantity Left: " . $product['quantity'] . "</p>"; // Show available quantity
                echo "<p>Status: " . $product['status'] . "</p>"; // Show product status

                // Add to Cart form, only allow for active products
if ($product['status'] == 'active') {
    echo "<form method='post' action='' class='product-form'>";
    echo "<div class='quantity-container'>";
    echo "<label for='quantity'>Quantity: </label>";
    echo "<input type='number' name='quantity' value='1' min='1' max='" . $product['quantity'] . "' required class='quantity-input'>";
    echo "</div>";
    echo "<div class='button-container'>";
    echo "<button type='submit' name='add_to_cart' class='add-to-cart-btn'>Add to Cart</button>";
    echo "<a href='view-product.php?id=" . $product['id'] . "' class='view-details-btn'>View Details</a>";
    echo "</div>";
    echo "<input type='hidden' name='product_id' value='" . $product['id'] . "'>";
    echo "</form>";
} else {
    echo "<p><b>This product is currently unavailable.</b></p>";
}

                echo "</div>";
            }
        }
        ?>
    </div>

    <h1 id="paintings">Paintings</h1>
    <div class="shop" id="key">
        <?php
        // Display all products for Paintings category
        foreach ($products as $product) {
            if ($product['category'] == 'paintings') {
                echo "<div class='card'>";
                echo "<img src='../admin/uploads/" . $product['image'] . "' alt='" . $product['name'] . "'>";
                echo "<h2>" . $product['name'] . "</h2>";
                echo "<p>" . $product['description'] . "</p>";
                echo "<p>Price: Npr " . $product['price'] . "</p>";
                echo "<p>Quantity Left: " . $product['quantity'] . "</p>"; // Show available quantity
                echo "<p>Status: " . $product['status'] . "</p>"; // Show product status

                // Add to Cart form, only allow for active products
                if ($product['status'] == 'active') {
    echo "<form method='post' action='' class='product-form'>";
    echo "<div class='quantity-container'>";
    echo "<label for='quantity'>Quantity: </label>";
    echo "<input type='number' name='quantity' value='1' min='1' max='" . $product['quantity'] . "' required class='quantity-input'>";
    echo "</div>";
    echo "<div class='button-container'>";
    echo "<button type='submit' name='add_to_cart' class='add-to-cart-btn'>Add to Cart</button>";
    echo "<a href='view-product.php?id=" . $product['id'] . "' class='view-details-btn'>View Details</a>";
    echo "</div>";
    echo "<input type='hidden' name='product_id' value='" . $product['id'] . "'>";
    echo "</form>";
} else {
    echo "<p><b>This product is currently unavailable.</b></p>";
}
                echo "</div>";
            }
        }
        ?>
    </div>

    <h1 id="photo">Photography Collections</h1>
    <div class="shop" id="con">
        <?php
        // Display all products for Photography category
        foreach ($products as $product) {
            if ($product['category'] == 'photo') {
                echo "<div class='card'>";
                echo "<img src='../admin/uploads/" . $product['image'] . "' alt='" . $product['name'] . "'>";
                echo "<h2>" . $product['name'] . "</h2>";
                echo "<p>" . $product['description'] . "</p>";
                echo "<p>Price: Npr " . $product['price'] . "</p>";
                echo "<p>Quantity Left: " . $product['quantity'] . "</p>"; // Show available quantity
                echo "<p>Status: " . $product['status'] . "</p>"; // Show product status

                // Add to Cart form, only allow for active products
                if ($product['status'] == 'active') {
    echo "<form method='post' action='' class='product-form'>";
    echo "<div class='quantity-container'>";
    echo "<label for='quantity'>Quantity: </label>";
    echo "<input type='number' name='quantity' value='1' min='1' max='" . $product['quantity'] . "' required class='quantity-input'>";
    echo "</div>";
    echo "<div class='button-container'>";
    echo "<button type='submit' name='add_to_cart' class='add-to-cart-btn'>Add to Cart</button>";
    echo "<a href='view-product.php?id=" . $product['id'] . "' class='view-details-btn'>View Details</a>";
    echo "</div>";
    echo "<input type='hidden' name='product_id' value='" . $product['id'] . "'>";
    echo "</form>";
} else {
    echo "<p><b>This product is currently unavailable.</b></p>";
}

                echo "</div>";
            }
        }
        ?>
        </div>
     <footer class="footer">
    <div class="footertext">
      <h1>Online Cloud Art Gallery</h1>
      <h4>The best product provider</h4>
    </div>
    <div class="footertext">
      <h4>Kathmandu,Nepal</h4>
      <p>Cloudartgallery@gmail.com</p>
      <p>9823213655</p>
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