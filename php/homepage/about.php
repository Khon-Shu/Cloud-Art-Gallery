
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
 
  <link rel="stylesheet" href="../../css/about1.css" />
  <link rel="stylesheet" href="../../css/navigation.css" />
  <title>About Us</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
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
      </style>
</head>
<body>
    <!-- Navbar -->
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

  <!-- About Section -->
  <section class="about">
    <div class="knowus">
        <h1 class="about-title">Welcome to the Online Cloud Art Gallery</h1>
        <p class="about-description">
            Discover a world of creativity at <b>Online Cloud Art Gallery</b>, a virtual space where art lovers and creators unite. We offer a curated collection of exquisite artwork from talented artists around the globe. Whether you're an art enthusiast looking for something unique to add to your collection, or a creator wanting to showcase your art to the world, we are here to bring art closer to you.
            <br>
            Our collection ranges from breathtaking paintings to sculptures, digital art, and photography. We are passionate about making art accessible to everyone, and we strive to support artists by providing a platform that highlights their work.
            <br><br>
            Whether you're here to discover, collect, or simply admire, we promise to provide a seamless and inspiring online art experience. Explore, inspire, and celebrate creativity with us!
        </p>
        <a href="shop.php" class="cta-button">Explore Our Collection</a>
    </div>
</section>

<section class="image">
    <div class="who">
        <h1>Who We Are</h1>
        <p>At <b>Online Cloud Art Gallery</b>, we are a team of passionate BCA 5th semester students driven by our shared love for art and technology. Our goal is to create a bridge between artists and art lovers, providing a digital space where artwork is not only accessible but also celebrated.</p>
        <p>We believe that art should be available to everyone, and through the power of the internet, we aim to bring diverse and unique artistic expressions from around the world to a wider audience. Our platform is designed with the vision to give both emerging and established artists a place to showcase their work and connect with art enthusiasts across the globe.</p>

        <h2>Our Mission</h2>
        <p>Our mission is simple: to make art accessible, inspiring, and engaging. We aim to be the go-to platform for discovering original, high-quality art in various forms, from traditional paintings to contemporary digital pieces. Whether you're looking to buy, collect, or simply appreciate art, we strive to create an experience that speaks to the heart of every art lover.</p>
        
        <h2>Our Team</h2>
        <p>We are a small, dedicated team of students with a passion for creating meaningful digital experiences:</p>
        <ul>
            <li><b>Amit Bajracharya</b></li>
            <li><b>Sujan Shrestha</b> </li>
        </ul>

        <h2>Our Vision</h2>
        <p>We envision a world where art transcends physical boundaries, where creativity is celebrated, and where art lovers from all walks of life can access beautiful, unique pieces with a simple click. By offering both a marketplace and a digital gallery, we hope to inspire creativity and support the artists who make it all possible.</p>

        <h2>Join Us on Our Journey</h2>
        <p>As we continue to grow and evolve, we invite you to join us in celebrating the beauty of art. Whether you're an artist or an art lover, there is always a place for you in our online community. Let’s explore the world of art together!</p>
    </div>
</section>


<section class="contact-us">
    <h1>Contact Us</h1>
    <p>If you have any questions or feedback, feel free to reach out. We are always happy to connect with fellow art lovers!</p>
    <div class="contact-info">
        <p><strong>Address:</strong> Kathmandu, Nepal</p>
        <p><strong>Email:</strong> <a href="mailto:Cloudartgallery@gmail.com">Cloudartgallery@gmail.com</a></p>
        <p><strong>Phone:</strong> 9823213655</p>
    </div>
    <div class="map">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3533.5091290407767!2d85.31711737530443!3d27.6783942319124!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb18ff32ff61d3%3A0x6f98df5b4c7c9f9!2sKathmandu!5e0!3m2!1sen!2snp!4v1634207694972!5m2!1sen!2snp"
            width="100%"
            height="300"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
        ></iframe>
    </div>
</section>

  </div>

  <!-- Footer -->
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
