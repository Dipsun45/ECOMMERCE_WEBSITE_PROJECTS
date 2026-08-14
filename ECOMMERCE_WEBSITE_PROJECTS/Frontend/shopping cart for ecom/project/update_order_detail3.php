<?php
include 'connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch order details
    $stmt = $conn->prepare("SELECT * FROM orders_laptop WHERE id = ?");
    $stmt->execute([$id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        echo "No order found with ID: " . htmlspecialchars($id); // No $row here!
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Update logic
        $name = $_POST['name'];
        $number = $_POST['number'];
        $email = $_POST['email'];
        $address = $_POST['address'];
        $address_type = $_POST['address_type'];
        $method = $_POST['method'];
        $status = $_POST['status'];

        $update = $conn->prepare("UPDATE orders_laptop SET name = ?, number = ?, email = ?, address = ?, address_type = ?, method = ?, status = ? WHERE id = ?");
        $update->execute([$name, $number, $email, $address, $address_type, $method, $status, $id]);

        header("Location: user_order_detail.php");
        exit;
    }
} else {
    echo "No order ID provided.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Order</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
    <link rel="stylesheet" href="add_products_laptop.css">
</head>
<body>
<header>
   <center><h1>Admin Panel</h1></center>
</header>

<section class="product-form">
   <form action="" method="POST" enctype="multipart/form-data">
      <h3>Update User Order Details</h3>

      <p>Name <span>*</span></p>
      <input type="text" name="name" placeholder="Enter Name" class="box" value="<?= htmlspecialchars($order['name']) ?>">

      <p>Number<span>*</span></p>
      <input type="text" name="number" placeholder="Enter number" class="box" value="<?= htmlspecialchars($order['number']) ?>">

      <p>Email<span>*</span></p>
      <input type="email" name="email" placeholder="Enter email" class="box" value="<?= htmlspecialchars($order['email']) ?>">

      <p>Address<span>*</span></p>
      <input type="text" name="address" placeholder="Enter address" class="box" value="<?= htmlspecialchars($order['address']) ?>">

      <p>Address Type<span>*</span></p>
      <input type="text" name="address_type" placeholder="Enter address type" class="box" value="<?= htmlspecialchars($order['address_type']) ?>">

      <p>Payment Method <span>*</span></p>
      <input type="text" name="method" placeholder="Enter payment method" class="box" value="<?= htmlspecialchars($order['method']) ?>">

      <p>Status <span>*</span></p>
      <select name="status" class="input" required> 
         <option value="in progress" <?= $order['status'] === 'in progress' ? 'selected' : '' ?>>In Progress</option>
         <option value="shipped" <?= $order['status'] === 'shipped' ? 'selected' : '' ?>>Shipped</option>
         <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
      </select>

      <input type="submit" class="btn" name="add" value="Update">
   </form>
</section>
</body>
</html>
