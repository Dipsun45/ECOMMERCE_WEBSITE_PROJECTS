<?php
include 'connect.php'; // Make sure this file connects to your DB

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM orders_laptop WHERE id = ?");
    $stmt->execute([$id]);

    // Redirect back to the orders page
    header("Location: http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/user_order_detail.php");
    exit;
}
?>
