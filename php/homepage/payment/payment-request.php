<?php
session_start();
include('../connect.php'); // adjust path if needed

if (isset($_POST['submit'])) {
    // Get values from POST
    $amount = $_POST['inputAmount4'] * 100; // in paisa
    $purchase_order_id = $_POST['inputPurchasedOrderId4'];
    $purchase_order_name = $_POST['inputPurchasedOrderName'];

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $address = $_POST['address'];
    $province = $_POST['province'];
    $city = $_POST['city'];
    $phone = $_POST['phone'];

    // Validate
    if (empty($fname) || empty($lname) || empty($address) || empty($province) || empty($city) || empty($phone) || empty($purchase_order_id) || empty($purchase_order_name)) {
        $_SESSION["validate_msg"] = '<script>
        Swal.fire({
            icon: "error",
            title: "All fields are required",
            showConfirmButton: false,
            timer: 1500
        });
        </script>';
        header("Location: checkout.php");
        exit();
    }

    if (!is_numeric($amount)) {
        $_SESSION["validate_msg"] = '<script>
        Swal.fire({
            icon: "error",
            title: "Amount must be a number",
            showConfirmButton: false,
            timer: 1500
        });
        </script>';
        header("Location: checkout.php");
        exit();
    }

    if (!is_numeric($phone)) {
        $_SESSION["validate_msg"] = '<script>
        Swal.fire({
            icon: "error",
            title: "Phone must be a number",
            showConfirmButton: false,
            timer: 1500
        });
        </script>';
        header("Location: checkout.php");
        exit();
    }

    // Store shipping info in session for later use (payment-response.php)
    $_SESSION['shipping_fname'] = $fname;
    $_SESSION['shipping_lname'] = $lname;
    $_SESSION['shipping_address'] = $address;
    $_SESSION['shipping_province'] = $province;
    $_SESSION['shipping_city'] = $city;
    $_SESSION['shipping_phone'] = $phone;

    // Send to Khalti
    $postFields = array(
        "return_url" => "http://localhost/Online%20Cloud%20Art%20Gallery/php/homepage/payment/payment-response.php",
        "website_url" => "http://localhost/Online%20Cloud%20Art%20Gallery/",
        "amount" => $amount,
        "purchase_order_id" => $purchase_order_id,
        "purchase_order_name" => $purchase_order_name,
        "customer_info" => array(
            "name" => $fname . " " . $lname,
            "phone" => $phone
        )
    );

    $jsonData = json_encode($postFields);

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://a.khalti.com/api/v2/epayment/initiate/',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $jsonData,
        CURLOPT_HTTPHEADER => array(
            'Authorization: key live_secret_key_68791341fdd94846a146f0457ff7b455',
            'Content-Type: application/json',
        ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);

    if ($response === false) {
        echo 'Error: ' . curl_error($curl);
    } else {
        $responseArray = json_decode($response, true);

        if (isset($responseArray['payment_url'])) {
            header('Location: ' . $responseArray['payment_url']);
            exit();
        } elseif (isset($responseArray['error'])) {
            echo 'Error: ' . $responseArray['error']['message'] ?? 'Unknown error';
        } else {
            echo 'Unexpected response: ' . $response;
        }
    }
}
?>
