<?php
session_start();
include('../connect.php');

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM products";
$result = $conn->query($sql);
$products = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

$cart_count = 0;
$cartSql = "SELECT SUM(quantity) AS total_items FROM cart WHERE user_id = '$user_id'";
$cartResult = $conn->query($cartSql);
if ($cartResult && $cartRow = $cartResult->fetch_assoc()) {
    $cart_count = $cartRow['total_items'] ?? 0;
}

$canceled_orders = [];
$orderSql = "SELECT id FROM orders WHERE user_id = '$user_id' AND status = 'Cancelled'";
$orderResult = $conn->query($orderSql);
if ($orderResult && $orderResult->num_rows > 0) {
    while ($row = $orderResult->fetch_assoc()) {
        $canceled_orders[] = $row['id'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cloud Art Gallery</title>
    <link rel="stylesheet" href="../../css/home7.css" />
    <link rel="stylesheet" href="na.css" />
    
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    />
    <link rel="icon" type="image/jpg/png" href="../../img/logo.png" />
    <style>
        html {
            scroll-behavior: smooth; /* smooth scrolling */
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
        .popup {
            display: none;
            position: fixed;
            top: 20%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #333;
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }
        .popup.show {
            display: block;
        }
        .textsec .btn {
            display: inline-block;
            margin: 10px 0;
        }
        .btn i {
            margin-left: 8px;
            vertical-align: middle;
        }
        /* Green color specifically for Let's Get Started button */
        a.btn.get-started {
            background-color: #28a745;
            color: white;
            padding: 10px 18px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }
        a.btn.get-started:hover {
            background-color: #218838;
            color: white;
        }
    </style>
</head>
<body>
<div>
   <nav class="simple-nav">
  <div class="nav-container">
    <a href="home.html" class="logo">
      <img src="../../img/logo.png" alt="Logo" class="logo-img" />
    </a>
    <a href="../logout.php" class="logout-btn">Log out</a>
  </div>
</nav>


    <div class="container">
        <div class="textsec">
            <span>Welcome To</span>
            <h1>Online Cloud Art Gallery</h1>
            <br />
            <a href="shop.php" class="btn">Collections</a>
            <br />
            <!-- Scrolls down to #collections section -->
            <a href="#collections" class="btn get-started">
                Let's Get Started <i class="bi bi-arrow-down"></i>
            </a>
        </div>
    </div>

    <!-- Add id="collections" here -->
    <div id="collections" class="collectionGrid">
        <div class="homecard">
            <a href="shop.php">
                <img src="../../img/trad.jpg" alt="pccollage" />
            </a>
            <div class="collectionText">
                <h3>Traditional Nepali Art</h3>
            </div>
        </div>
        <div class="homecard">
            <div class="collectionText">
                <h3>Paintings</h3>
            </div>
            <a href="shop.php">
                <img src="../../img/paint.jpeg" alt="" />
            </a>
        </div>
        <div class="homecard">
            <a href="shop.php">
                <img src="../../img/photo.jpg" alt="" />
            </a>
            <div class="collectionText">
                <h3>Photography Collections</h3>
            </div>
        </div>
        <div class="homecard">
            <div class="collectionText">
                <h3>About Us</h3>
            </div>
            <a href="about.php">
                <img src="../../img/about.jpg" alt="" />
            </a>
        </div>
    </div>
</div>

<div id="popupContainer"></div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const canceledOrders = <?= json_encode($canceled_orders) ?>;

        if (canceledOrders.length > 0) {
            const popupContainer = document.getElementById("popupContainer");

            canceledOrders.forEach((orderId) => {
                const popup = document.createElement("div");
                popup.className = "popup show";
                popup.textContent = `Order #${orderId} has been cancelled by the admin.`;
                popupContainer.appendChild(popup);

                setTimeout(() => {
                    popup.classList.remove("show");
                    popup.remove();
                }, 5000);
            });
        }
    });
</script>
<footer class="footer">
  <div class="footertext">
    <h1>Online Cloud Art Gallery</h1>
    <h4>The best product provider</h4>
  </div>
  <div class="footertext">
    <h4>Kathmandu, Nepal</h4>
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
