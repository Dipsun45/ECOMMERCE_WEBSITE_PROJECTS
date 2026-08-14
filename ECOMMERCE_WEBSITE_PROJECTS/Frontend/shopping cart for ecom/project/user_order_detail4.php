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
   <link rel="stylesheet" href="user_details_panel.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>







<section id="Home">
        <nav>
            <div class="logo">
                <img src="logo1.png">
            </div>

            <ul>
                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/Home/home.php">Home</a></li>
                <li><a href="">Products</a></li>
                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/Home/About.php">About-Us</a></li>
                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20frontend/user_profile/website/user_detail_panel.php">User Details Panel</a></li>
                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/user_order_detail.php">User Order Details</a></li>

                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/add_1.php">Add Products</a></li>
                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20Frontend/user_profile/website/see_message.php">User Messages</a></li>




            </ul>

            <div class="icon">
           
            <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/user_profile/website/user_page..php">
            <i class="fas fa-user"></a></i>               

    
            </div>

        </nav>

        </section>


<div class="header">
    <div class="icon-container">
    <div class="review_profile">
        <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/user_order_detail.php">
        
        <img src="1..webp"></a>
    </div>
    <div class="review_profile">
        <a href="user_order_detail1.php">
        <img src="4..webp"></a>
    </div>
    <div class="review_profile">
        <a href="user_order_detail2.php">
        <img src="6..webp"></a>
    </div>
    <div class="review_profile">
        <a href="user_order_detail3.php">
        <img src="rr.avif"></a>
    </div>
    <div class="review_profile">
        <a href="">
        <img src="9..webp"></a>
    </div>
    <div class="review_profile">
        <a href="user_order_detail5.php">
        <img src="10..png"></a>
    </div>
    <div class="review_profile">
        <a href="user_order_detail6.php">
        <img src="c8.webp"></a>
    </div>
    <div class="review_profile">
        <a href="user_order_detail7.php">
        <img src="7..jpg"></a>
    </div>
    <div class="review_profile">
        <a href="user_order_detail8.php">
        <img src="bbb.webp"></a>
    </div>
    <div class="review_profile">
        <a href="user_order_detail9.php">
        <img src="12..webp"></a>
    </div>
    </div>
</div>








<br> <br> <br> <br> <br> <br>





<br>
<br>


<center><h1>Admin Panel</h1></center>
<br>
<br>
<br>
<center>
<table>

</table>

<center><h2>Washing Machine Orders</h2></center>
<br>
<br>
<br>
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

      <a href="update_order_detail5.php?id=<?= $order['id'] ?>"><button>Update</button></a><br>
      <a href="delete_order_detail5.php?id=<?= $order['id'] ?>" onclick="return confirm('Are you sure?')"><br><button>Delete</button></a>
      </td>
   </tr>
   <?php endforeach; ?>
</table>
   </center>
</div>


<br> <br>  <br> <br> <br> <br> <br>

<footer>
<div class="footer_main">

<div class="footer_tag">
    <h2>Location</h2>
    <p>Surat</p>
    <p>Delhi</p>
    <p>Mumbai</p>
    <p>Chennai</p>
    <p>Bangalore</p>
</div>

<div class="footer_tag">
    <h2>Populer Products</h2>
    <p>Mobile Phone</p>
    <p>Television</p>
    <p>Refrigerator</p>
    <p>Air Conditioner</p>
    <p>Computer</p>
</div>

<div class="footer_tag">
    <h2>Contact</h2>
    <p>+91 78620 41942 </p>
    <p>pateldipsun23145@gmail.com</p>

</div>

<div class="footer_tag">
    <h2>Our Service</h2>
    <p>Fast Delivery</p>
    <p>Easy Payments</p>
    <p>24 x 7 Service</p>
</div>

<div class="footer_tag">
    <h2>Follows</h2>
    <i class="fa-brands fa-facebook-f"></i>
    <i class="fa-brands fa-instagram"></i>
    <i class="fa-brands fa-linkedin-in"></i>
</div>

</div>

<p class="end"><span><i class="fa-solid fa-face-grin"></i>ShoppitSmart</span></p>

</footer>

</body>
</html>
