<?php
include 'connect.php'; // update this to your actual database config

// Fetch all orders
$stmt = $conn->prepare("SELECT * FROM orders_laptop");
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
   <title>All Orders</title>
   <link rel="stylesheet" href="user_detail_panel.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>





















<section id="Home">
        <nav>
            <div class="logo">
                <img src="logo1.png">
            </div>

            <ul>
                <li><a href="">Home</a></li>
                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/project1_mobile.php">Products</a></li>
                <li><a href="About.php">About-Us</a></li>
                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/orders.php">Order</a></li>
                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/user_order_detail.php">User Order Details</a></li>

                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/add_product.php">Add Products</a></li>


            </ul>

            <div class="icon">
            <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/user_profile/website/user_page..php">
            <i class="fas fa-user"></a></i> 


            <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/shopping_cart.php">
                <i class="fa-solid fa-cart-shopping"></i> </a>
     

            
            </div>

        </nav>
    </section>



<br>
<br>
<br>
<br>


<center><h1>Admin Panel</h1></center>

<table>
<tr>
      <th><center><a href="user_order_detail.php"><button class="custom-btn btn-5"><span>Mobile</span></button></center></th>
      <th><center><a href="tv_order.php"><button class="custom-btn btn-5"><span>TV</span></button></center></th>
      <th><center><a href=""><button class="custom-btn btn-5"><span>Laptop </span></button></center></th>
      <th><center><a href="rf_order.php"><button class="custom-btn btn-5"><span>Refrigerator</span> </button></center></th>
      <th><center><a href="wm_order.php"><button class="custom-btn btn-5"><span>Washing Machine</span> </button></center></th>
      <th><center><a href="watch_order.php"><button class="custom-btn btn-5"><span>Watch</span> </button></center></th>
      <th><center><a href="camera_order.php"><button class="custom-btn btn-5"><span>Camera</span> </button></center></th>
      <th><center><a href="tab_order.php"><button class="custom-btn btn-5"><span>Tablet </span></button></center></th>
      <th><center><a href="burds_order.php"><button class="custom-btn btn-5"><span>Ear Burds </span></button></center></th>
      <th><center><a href="ac_order.php"><button class="custom-btn btn-5"><span>AC </span></button></center></th>
     
   </tr>
</table>

<center><h2>Mobile Orders</h2></center>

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
      <th>Actions</th>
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
      <td>

      <a href="laptop_update.php?id=<?= $order['id'] ?>"><button>Update</button></a>
      <a href="laptop_delete.php?id=<?= $order['id'] ?>" onclick="return confirm('Are you sure?')"><br><button>Delete</button></a>
      </td>
   </tr>
   <?php endforeach; ?>
</table>
</div>

</body>
</html>
