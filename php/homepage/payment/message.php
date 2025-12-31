<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-light">
    <?php
    session_start();
    if (isset($_SESSION['transaction_msg'])) {
        echo $_SESSION['transaction_msg'];
        unset($_SESSION['transaction_msg']);
    }
    ?>

    <div class="container mt-5 d-flex justify-content-center">
        <div class="text-center">
            <img src="payment-success.jpg" class="img-fluid mb-3" alt="Payment Successful" style="max-width: 300px;">
            <div class="card shadow">
                <div class="card-body bg-success text-white">
                    <h5 class="card-title">Dear Customer,</h5>
                    <p class="card-text">
                        Your payment has been successfully processed.<br>
                        Thank you for shopping with us.
                    </p>
                </div>
                <div class="card-footer bg-white">
                    <a href="../home.php" class="btn btn-primary">Back to Home</a>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
