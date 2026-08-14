<?php
include 'connect.php'; // Ensure connect.php uses PDO

if(isset($_COOKIE['user_id'])){
   $user_id = $_COOKIE['user_id'];
}else{
   setcookie('user_id', create_unique_id(), time() + 60*60*24*30);
}

// Add Product
if(isset($_POST['add'])){
   $id = create_unique_id();
   $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
   $price = filter_var($_POST['price'], FILTER_SANITIZE_STRING);
   
   $image = $_FILES['image']['name'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $ext = pathinfo($image, PATHINFO_EXTENSION);
   $rename = create_unique_id().'.'.$ext;
   $image_folder = 'uploaded_files/'.$rename;

   if (!is_dir('uploaded_files')) {
      mkdir('uploaded_files', 0777, true);
   }

   if ($_FILES['image']['size'] > 2000000) {
      $warning_msg[] = 'Image size is too large!';
   } else {
      $add_product = $conn->prepare("INSERT INTO laptop (id, name, price, image) VALUES (?, ?, ?, ?)");
      if ($add_product->execute([$id, $name, $price, $rename])) {
         move_uploaded_file($image_tmp_name, $image_folder);
         $success_msg[] = 'Product added!';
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
      $image_path = 'uploaded_files/'.$image_data['image'];
      if (file_exists($image_path)) {
         unlink($image_path); // Delete the image file from the server
      }
   }

   // Delete the product from the database
   $delete_query = $conn->prepare("DELETE FROM laptop WHERE id = ?");
   if($delete_query->execute([$delete_id])){
      header('Location: http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/laptop/add_products_laptop.php');
      exit();
   } else {
      header('Location: http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/laptop/add_products_laptop.php');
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
      $update_p_image_folder = 'uploaded_files/'.$rename;

      // Delete old image if exists
      $old_image_path = 'uploaded_files/'.$old_image;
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
      header('location:http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/laptop/add_products_laptop.php');
   } else {
      header('location:http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/laptop/add_products_laptop.php');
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
   <link rel="stylesheet" href="add_products_laptop..css">
</head>
<body>
   
<section class="product-form">
   <form action="" method="POST" enctype="multipart/form-data">
      <h3>Product Info</h3>
      <p>Product Name <span>*</span></p>
      <input type="text" name="name" placeholder="Enter product name" required maxlength="50" class="box">
      <p>Product Price <span>*</span></p>
      <input type="number" name="price" placeholder="Enter product price" required min="0" max="9999999999" class="box">
      <p>Product Image <span>*</span></p>
      <input type="file" name="image" required accept="image/*" class="box">
      <input type="submit" class="btn" name="add" value="Add Product">
   </form>
</section>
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
            <td><img src="uploaded_files/<?php echo $row['image']; ?>" height="100" alt=""></td>
            <td><?php echo $row['name']; ?></td>
            <td>$<?php echo $row['price']; ?>/-</td>
            <td>
               <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/laptop/add_products_laptop.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('are your sure you want to delete this?');"> <i class="fas fa-trash"></i> delete </a>
               <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/Frontend/shopping%20cart%20for%20ecom/project/laptop/add_products_laptop.php?edit=<?php echo $row['id']; ?>" class="option-btn"> <i class="fas fa-edit"></i> update </a>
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
         <img src="uploaded_files/<?php echo htmlspecialchars($fetch_edit['image']); ?>" height="200" alt="">
         <input type="hidden" name="update_p_id" value="<?php echo $fetch_edit['id']; ?>">
         <input type="text" class="box" required name="update_p_name" value="<?php echo htmlspecialchars($fetch_edit['name']); ?>">
         <input type="number" min="0" class="box" required name="update_p_price" value="<?php echo htmlspecialchars($fetch_edit['price']); ?>">
         <input type="file" class="box" name="update_p_image" accept="image/*">
         <input type="submit" value="Update the Product" name="update_product" class="btn">
         <input type="reset" value="Cancel" id="close-edit" class="option-btn">
      </form>
   <?php
         }
      }
      echo "<script>document.querySelector('.edit-form-container').style.display = 'flex';</script>";
   }
   ?>
   

</section>

</div>







<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="script.js"></script>

<?php include 'alert.php'; ?>

</body>
</html>
