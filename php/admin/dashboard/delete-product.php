<?php
session_start();
include('../connect.php');

// Check if an ID is provided
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $error = false;
    $tablesToCheck = ['cart', 'order_item']; // Add all relevant tables
    
    // Check if the product exists in any related tables
    foreach ($tablesToCheck as $table) {
        $checkSql = "SELECT * FROM $table WHERE product_id = $id";
        $checkResult = $conn->query($checkSql);
        
        if ($checkResult && $checkResult->num_rows > 0) {
            $error = true;
            break;
        }
    }

    if ($error) {
        // Product exists in related tables, cannot delete
        echo "<script>
            alert('This product cannot be deleted because it is referenced in other parts of the system!');
            window.location.href='update-products.php';
        </script>";
    } else {
        // First delete the product image if exists
        $getImageSql = "SELECT image FROM products WHERE id = $id";
        $imageResult = $conn->query($getImageSql);
        
        if ($imageResult && $imageResult->num_rows > 0) {
            $row = $imageResult->fetch_assoc();
            $imagePath = "../admin/uploads/" . $row['image'];
            if (file_exists($imagePath)) {
                unlink($imagePath); // Delete the image file
            }
        }

        // Proceed to delete the product
        $deleteSql = "DELETE FROM products WHERE id = $id";

        if ($conn->query($deleteSql) === TRUE) {
            echo "<script>
                alert('Product deleted successfully!');
                window.location.href='update-products.php';
            </script>";
        } else {
            echo "<script>
                alert('Error deleting product: " . $conn->error . "');
                window.location.href='update-products.php';
            </script>";
        }
    }
} else {
    header("Location: update-products.php");
    exit();
}

$conn->close();
?>