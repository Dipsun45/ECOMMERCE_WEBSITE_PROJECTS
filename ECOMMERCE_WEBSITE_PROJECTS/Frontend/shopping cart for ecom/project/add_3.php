<?php

include 'connect.php';

if(isset($_COOKIE['user_id'])){
   $user_id = $_COOKIE['user_id'];
}else{
   setcookie('user_id', create_unique_id(), time() + 60*60*24*30);
}

if(isset($_POST['add'])){

   $id = create_unique_id();
   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $price = $_POST['price'];
   $price = filter_var($price, FILTER_SANITIZE_STRING);

   $image = $_FILES['image']['name'];
   $image = filter_var($image, FILTER_SANITIZE_STRING);
   $ext = pathinfo($image, PATHINFO_EXTENSION);
   $rename = create_unique_id().'.'.$ext;
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_size = $_FILES['image']['size'];
   $image_folder = 'uploaded_files_laptop/'.$rename;

   // Ensure directory exists
   if (!is_dir('uploaded_files_laptop')) {
      mkdir('uploaded_files_laptop', 0777, true);
   }

   if ($image_size > 2000000) {
      $warning_msg[] = 'Image size is too large!';
   } else {
      $add_product = $conn->prepare("INSERT INTO `laptop` (id, name, price, image) VALUES (?, ?, ?, ?)");
      if ($add_product->execute([$id, $name, $price, $rename])) {
         if (move_uploaded_file($image_tmp_name, $image_folder)) {
            $success_msg[] = 'Product added!';
         } else {
            $warning_msg[] = 'Failed to upload image!';
         }
      } else {
         $warning_msg[] = 'Failed to add product!';
      }
   }
}


if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];

   // Fetch the product image name before deleting
   $get_image = $conn->prepare("SELECT image FROM laptop WHERE id = ?");
   $get_image->execute([$delete_id]);
   $image_data = $get_image->fetch(PDO::FETCH_ASSOC);

   if ($image_data) {
      $image_path = 'uploaded_files_laptop/'.$image_data['image'];
      if (file_exists($image_path)) {
         unlink($image_path); // Delete the image file from the server
      }
   }

   // Delete the product from the database
   $delete_query = $conn->prepare("DELETE FROM laptop WHERE id = ?");
   if($delete_query->execute([$delete_id])){
      header('Location: http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/add_3.php');
      exit();
   } else {
      header('Location: http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/add_3.php');
      exit();
   }
}

if(isset($_POST['update_product'])){
   $update_p_id = $_POST['update_p_id'];
   $update_p_name = filter_var($_POST['update_p_name'], FILTER_SANITIZE_STRING);
   $update_p_price = filter_var($_POST['update_p_price'], FILTER_SANITIZE_STRING);

   // Get existing product details
   $get_old_data = $conn->prepare("SELECT image FROM laptop WHERE id = ?");
   $get_old_data->execute([$update_p_id]);
   $old_data = $get_old_data->fetch(PDO::FETCH_ASSOC);
   $old_image = $old_data['image'];

   // Check if new image is uploaded
   if (!empty($_FILES['update_p_image']['name'])) {
      $update_p_image = $_FILES['update_p_image']['name'];
      $update_p_image_tmp_name = $_FILES['update_p_image']['tmp_name'];
      $ext = pathinfo($update_p_image, PATHINFO_EXTENSION);
      $rename = create_unique_id().'.'.$ext;
      $update_p_image_folder = 'uploaded_files_laptop/'.$rename;

      // Delete old image if exists
      $old_image_path = 'uploaded_files_laptop/'.$old_image;
      if (file_exists($old_image_path)) {
         unlink($old_image_path);
      }

      // Move new image
      move_uploaded_file($update_p_image_tmp_name, $update_p_image_folder);

   } else {
      $rename = $old_image; // Keep the old image if no new image is uploaded
   }

   // Update database
   $update_query = $conn->prepare("UPDATE laptop SET name = ?, price = ?, image = ? WHERE id = ?");
   if($update_query->execute([$update_p_name, $update_p_price, $rename, $update_p_id])){
      header('location:http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/add_3.php');
   } else {
      header('location:http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/add_3.php');
   }
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Add Product</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

   <link rel="stylesheet" href="add.css">
</head>
<body>






<article id="Home">
        <nav>
            <div class="logo">
                <img src="logo1.png">
            </div>

            <ul>
                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/Home/home.php">Home</a></li>
                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/project1_mobile.php">Products</a></li>
                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/Home/About.php">About-Us</a></li>
                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20frontend/user_profile/website/user_detail_panel.php">User Details Panel</a></li>
                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/user_order_detail.php">User Order Details</a></li>

                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/add_product.php">Add Products</a></li>
                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20Frontend/user_profile/website/see_message.php">User Messages</a></li>




            </ul>

            <div class="icon">
           
            <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/user_profile/website/user_page..php">
            <i class="fas fa-user"></a></i>               

    
            </div>

        </nav>

</article>


<div class="header">
    <div class="icon-container">
    <div class="review_profile">
        <a href="add_1.php">
        
        <img src="1..webp"></a>
    </div>
    <div class="review_profile">
        <a href="add_2.php">
        <img src="4..webp"></a>
    </div>
    <div class="review_profile">
        <a href="">
        <img src="6..webp"></a>
    </div>
    <div class="review_profile">
        <a href="add_4.php">
        <img src="rr.avif"></a>
    </div>
    <div class="review_profile">
        <a href="add_5.php">
        <img src="9..webp"></a>
    </div>
    <div class="review_profile">
        <a href="add_6.php">
        <img src="10..png"></a>
    </div>
    <div class="review_profile">
        <a href="add_7.php">
        <img src="c8.webp"></a>
    </div>
    <div class="review_profile">
        <a href="add_8.php">
        <img src="7..jpg"></a>
    </div>
    <div class="review_profile">
        <a href="add_9.php">
        <img src="bbb.webp"></a>
    </div>
    <div class="review_profile">
        <a href="add_10.php">
        <img src="12..webp"></a>
    </div>
    </div>
</div>


<br>
<br>
<br>
<br>
<br>
<br>


<h1 style="font-size: 40px; font-weight: bold; ">
 <center> Admin Panel </center>
</h1>

<br>
<br>


<section class="product-form">

   <form action="" method="POST" enctype="multipart/form-data">
      <h3>Add New Laptop Products</h3>
      <p>product name <span>*</span></p>
      <input type="text" name="name" placeholder="enter product name" required maxlength="50" class="box">
      <p>product price <span>*</span></p>
      <input type="number" name="price" placeholder="enter product price" required min="0" max="9999999999" maxlength="10" class="box">
      <p>product image <span>*</span></p>
      <input type="file" name="image" required accept="image/*" class="box">
      <input type="submit" class="btn" name="add" value="add product">
   </form>

</section>

<br>
<br>
<br>

<h1 style="font-size: 40px; font-weight: bold; ">
 <center> Laptop Product List </center>
</h1>

<br>
<br>


<section class="display-product-table">

   <table>

      <thead>
         <th>product image</th>
         <th>product name</th>
         <th>product price</th>
         <th>action</th>
      </thead>

         <?php
         
         $select_products = $conn->prepare("SELECT * FROM laptop");
         $select_products->execute();
         
         if($select_products->rowCount() > 0){
            while($row = $select_products->fetch(PDO::FETCH_ASSOC)){
         
         ?>

         <tr>
            <td><img src="uploaded_files_laptop/<?php echo $row['image']; ?>" height="100" alt=""></td>
            <td><?php echo $row['name']; ?></td>
            <td>₹<?php echo $row['price']; ?>/-</td>
            <td>
               <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/add_3.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('are your sure you want to delete this?');"> <i class="fas fa-trash"></i> delete </a>
               <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/add_3.php?edit=<?php echo $row['id']; ?>" class="option-btn"> <i class="fas fa-edit"></i> update </a>
            </td>
         </tr>

         <?php
            };    
            }else{
               echo "<div class='empty'>no product added</div>";
            };
         ?>
      </tbody>
   </table>

</section>

<section class="edit-form-container">

   <?php
   
   if(isset($_GET['edit'])){
      $edit_id = $_GET['edit'];
      $edit_query = $conn->prepare("SELECT * FROM laptop WHERE id = ?");
      $edit_query->execute([$edit_id]);
   
      if($edit_query->rowCount() > 0){
         while($fetch_edit = $edit_query->fetch(PDO::FETCH_ASSOC)){
   ?>
      <form action="" method="post" enctype="multipart/form-data">
         <img src="uploaded_files_laptop/<?php echo htmlspecialchars($fetch_edit['image']); ?>" height="200" alt="">
         <input type="hidden" name="update_p_id" value="<?php echo $fetch_edit['id']; ?>">
         <input type="text" class="box" required name="update_p_name" value="<?php echo htmlspecialchars($fetch_edit['name']); ?>">
         <input type="number" min="0" class="box" required name="update_p_price" value="<?php echo htmlspecialchars($fetch_edit['price']); ?>">
         <input type="file" class="box" name="update_p_image" accept="image/*">
         <input type="submit" value="Update the Product" name="update_product" class="btn">
      </form>
   <?php
         }
      }
      echo "<script>document.querySelector('.edit-form-container').style.display = 'flex';</script>";
   }
   ?>
   

</section>

</div>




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

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="script.js"></script>

<?php include 'alert.php'; ?>

</body>
</html>

