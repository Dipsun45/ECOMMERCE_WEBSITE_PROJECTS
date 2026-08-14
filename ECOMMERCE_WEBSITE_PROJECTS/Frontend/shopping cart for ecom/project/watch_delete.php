<?php
include 'connect.php'; // Make sure this file connects to your DB

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM orders_watch WHERE id = ?");
    $stmt->execute([$id]);

    // Redirect back to the orders page
    header("Location: watch_order.php");
    exit;
}
?>
