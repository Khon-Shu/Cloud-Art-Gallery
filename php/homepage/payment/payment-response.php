<?php
session_start();
include('../../connect.php');

$pidx = $_GET['pidx'] ?? null;

if (!$pidx) {
    $_SESSION['transaction_msg'] = '<script>
        Swal.fire({
            icon: "error",
            title: "Invalid payment attempt.",
            showConfirmButton: false,
            timer: 1500
        });
    </script>';
    header("Location: ../homepage/payment/checkout.php");
    exit();
}

// Call Khalti API to verify payment
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://a.khalti.com/api/v2/epayment/lookup/',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode(['pidx' => $pidx]),
    CURLOPT_HTTPHEADER => array(
        'Authorization: key live_secret_key_68791341fdd94846a146f0457ff7b455',
        'Content-Type: application/json',
    ),
));

$response = curl_exec($curl);
curl_close($curl);

if (!$response) {
    $_SESSION['transaction_msg'] = '<script>
        Swal.fire({
            icon: "error",
            title: "Failed to verify payment.",
            showConfirmButton: false,
            timer: 1500
        });
    </script>';
    header("Location: ../homepage/payment/checkout.php");
    exit();
}

$responseArray = json_decode($response, true);

if (!isset($responseArray['status']) || $responseArray['status'] !== 'Completed') {
    $_SESSION['transaction_msg'] = '<script>
        Swal.fire({
            icon: "error",
            title: "Transaction not completed.",
            showConfirmButton: false,
            timer: 1500
        });
    </script>';
    header("Location: ../homepage/payment/checkout.php");
    exit();
}

// All good, proceed with order creation
$user_id = $_SESSION['user_id'];
$order_reference = $responseArray['purchase_order_id'];
$total_amount = $responseArray['total_amount'] / 100;
$khalti_token = $pidx;

// Insert into orders
$insert_order = "INSERT INTO orders (order_reference, user_id, total_amount, status, payment_method, khalti_token, payment_status)
                 VALUES ('$order_reference', $user_id, $total_amount, 'Pending', 'Khalti', '$khalti_token', 'Paid')";
if (!$conn->query($insert_order)) {
    $_SESSION['transaction_msg'] = '<script>
        Swal.fire({
            icon: "error",
            title: "Failed to create order.",
            showConfirmButton: false,
            timer: 1500
        });
    </script>';
    header("Location: ../homepage/payment/checkout.php");
    exit();
}

$order_id = $conn->insert_id;

// Insert shipping info
$fname = $_SESSION['shipping_fname'] ?? '';
$lname = $_SESSION['shipping_lname'] ?? '';
$address = $_SESSION['shipping_address'] ?? '';
$province = $_SESSION['shipping_province'] ?? '';
$city = $_SESSION['shipping_city'] ?? '';
$phone = $_SESSION['shipping_phone'] ?? '';

if ($fname && $lname && $address && $province && $city && $phone) {
    $check = $conn->query("SELECT * FROM shipping_info WHERE user_id = $user_id");
    if ($check && $check->num_rows > 0) {
        $conn->query("UPDATE shipping_info SET 
            fname = '$fname', lname = '$lname', address = '$address', 
            province = '$province', city = '$city', phone = '$phone'
            WHERE user_id = $user_id");
    } else {
        $conn->query("INSERT INTO shipping_info (user_id, fname, lname, address, province, city, phone)
                      VALUES ($user_id, '$fname', '$lname', '$address', '$province', '$city', '$phone')");
    }

    // Optionally clear session shipping data
    unset($_SESSION['shipping_fname'], $_SESSION['shipping_lname'], $_SESSION['shipping_address'],
          $_SESSION['shipping_province'], $_SESSION['shipping_city'], $_SESSION['shipping_phone']);
}

// Insert order items from cart
$cart_query = "SELECT cart.product_id, cart.quantity, products.price 
               FROM cart 
               JOIN products ON cart.product_id = products.id 
               WHERE cart.user_id = $user_id";

$cart_result = $conn->query($cart_query);

if ($cart_result && $cart_result->num_rows > 0) {
    while ($item = $cart_result->fetch_assoc()) {
        $pid = $item['product_id'];
        $qty = $item['quantity'];
        $price = $item['price'];

        $conn->query("INSERT INTO order_item (order_id, product_id, quantity, price)
                      VALUES ($order_id, $pid, $qty, $price)");

        $conn->query("UPDATE products SET quantity = quantity - $qty WHERE id = $pid");
    }

    // Clear the cart
    $conn->query("DELETE FROM cart WHERE user_id = $user_id");
}

// Set success message
$_SESSION['transaction_msg'] = '<script>
    Swal.fire({
        icon: "success",
        title: "Payment Successful!",
        text: "Your order has been placed.",
        showConfirmButton: false,
        timer: 2000
    });
</script>';

// Redirect to message/thank-you page
header("Location: message.php");
exit();
?>
