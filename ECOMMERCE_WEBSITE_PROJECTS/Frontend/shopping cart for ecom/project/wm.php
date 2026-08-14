<?php
include 'connect.php'; // update this to your actual database config

// Fetch all orders
$stmt = $conn->prepare("SELECT * FROM orders_wm");
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
   <title>All Orders</title>
   <link rel="stylesheet" href="user_detail_panel..css">

</head>
<body>


<center><h1>Admin Panel</h1></center>

<table>
<tr>
      <th><center><a href="user_order_detail.php"><button class="custom-btn btn-5"><span>Mobile</span></button></center></th>
      <th><center><a href="tv.php"><button class="custom-btn btn-5"><span>TV</span></button></center></th>
      <th><center><a href="laptop.php"><button class="custom-btn btn-5"><span>Laptop </span></button></center></th>
      <th><center><a href="refrigerator.php"><button class="custom-btn btn-5"><span>Refrigerator</span> </button></center></th>
      <th><center><a href=""><button class="custom-btn btn-5"><span>Washing Machine</span> </button></center></th>
      <th><center><a href="watch.php"><button class="custom-btn btn-5"><span>Watch</span> </button></center></th>
      <th><center><a href="camera.php"><button class="custom-btn btn-5"><span>Camera</span> </button></center></th>
      <th><center><a href="tablet.php"><button class="custom-btn btn-5"><span>Tablet </span></button></center></th>
      <th><center><a href="burds.php"><button class="custom-btn btn-5"><span>Ear Burds </span></button></center></th>
      <th><center><a href="ac.php"><button class="custom-btn btn-5"><span>AC </span></button></center></th>
     
   </tr>
</table>

<center><h2>Washing Machine Orders</h2></center>

<div class="table-container">
<table>
   <tr>
      <th>ID</th>
      <th>User ID</th>
      <th>Name</th>
      <th>Number</th>
      <th>Email</th>
      <th>Address</th>
      <th>Address Type</th>
      <th>Method</th>
      <th>Product ID</th>
      <th>Price</th>
      <th>Qty</th>
      <th>Date</th>
      <th>Status</th>
   </tr>
   <?php foreach ($orders as $order): ?>
   <tr>
      <td><?= htmlspecialchars($order['id']) ?></td>
      <td><?= htmlspecialchars($order['user_id']) ?></td>
      <td><?= htmlspecialchars($order['name']) ?></td>
      <td><?= htmlspecialchars($order['number']) ?></td>
      <td><?= htmlspecialchars($order['email']) ?></td>
      <td><?= htmlspecialchars($order['address']) ?></td>
      <td><?= htmlspecialchars($order['address_type']) ?></td>
      <td><?= htmlspecialchars($order['method']) ?></td>
      <td><?= htmlspecialchars($order['product_id']) ?></td>
      <td><?= htmlspecialchars($order['price']) ?></td>
      <td><?= htmlspecialchars($order['qty']) ?></td>
      <td><?= htmlspecialchars($order['date']) ?></td>
      <td><span class="status in-progress"><?= htmlspecialchars($order['status']) ?></span></td>
   </tr>
   <?php endforeach; ?>
</table>
</div>

</body>
</html>
