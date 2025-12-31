<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: ../index.php"); // Redirect to login if not logged in
    exit();
}

// Fetch user data from session or database
$email = $_SESSION['email'];
$firstname = "Admin"; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/panel1.css">
    <link rel="icon" type="image/jpg/png" href="../../img/logo.png">
    
    <title>Online Cloud Art Gallery</title>
</head>
<body>

  <!-- NAVBAR -->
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

    <!-- NAVBAR -->

    <!-- CONTENT -->
    <section id="content">
        <!-- MAIN -->
        <main>
            <div class="head-title">
                <div class="left">
                    <h1>Dashboard</h1>
                </div>
            </div>

            <!-- Boxes Section -->
            <div class="boxes">
                <div class="box">
                    <h2>Hello <?php echo htmlspecialchars($firstname); ?></h2>
                    <p>Click to <a href="dashboard/update-profile.php">update your profile</a>.</p>
                </div>
                <div class="box">
                    <h2>Add Admins</h2>
                    <p>Click to <a href="dashboard/add-admin.php">add new admins</a>.</p>
                </div>
                <div class="box">
                    <h2>Products Added</h2>
                    <p>Click to <a href="dashboard/update-products.php">view and update added products</a>.</p>
                </div>
                <div class="box">
                    <h2>Active Posts</h2>
                    <p>Click to <a href="dashboard/view-active-posts.php">view active posts</a>.</p>
                </div>
            </div>
            <!-- End of Boxes Section -->

        </main>
        <!-- MAIN -->
    </section>
    <!-- CONTENT -->
     <script>
  document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.nav-toggle');
    const menu = document.querySelector('.nav-menu');

    toggle?.addEventListener('click', () => {
      menu.classList.toggle('active');
    });
  });
</script>

</body>
</html>
