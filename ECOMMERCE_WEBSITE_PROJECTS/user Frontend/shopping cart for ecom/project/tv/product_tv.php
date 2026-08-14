


<?php


include 'connect.php';

if(isset($_COOKIE['user_id'])){
   $user_id = $_COOKIE['user_id'];
}else{
   setcookie('user_id', create_unique_id(), time() + 60*60*24*30);
}

if(isset($_POST['add_to_cart'])){

   $id = create_unique_id();
   $product_id = $_POST['product_id'];
   $product_id = filter_var($product_id, FILTER_SANITIZE_STRING);
   $qty = $_POST['qty'];
   $qty = filter_var($qty, FILTER_SANITIZE_STRING);
   
   $verify_cart = $conn->prepare("SELECT * FROM `cart_tv` WHERE user_id = ? AND product_id = ?");   
   $verify_cart->execute([$user_id, $product_id]);

   $max_cart_items = $conn->prepare("SELECT * FROM `cart_tv` WHERE user_id = ?");
   $max_cart_items->execute([$user_id]);

   if($verify_cart->rowCount() > 0){
      $warning_msg[] = 'Already added to cart!';
   }elseif($max_cart_items->rowCount() == 10){
      $warning_msg[] = 'Cart is full!';
   }else{

      $select_price = $conn->prepare("SELECT * FROM `tv` WHERE id = ? LIMIT 1");
      $select_price->execute([$product_id]);
      $fetch_price = $select_price->fetch(PDO::FETCH_ASSOC);

      $insert_cart = $conn->prepare("INSERT INTO `cart_tv`(id, user_id, product_id, price, qty) VALUES(?,?,?,?,?)");
      $insert_cart->execute([$id, $user_id, $product_id, $fetch_price['price'], $qty]);
      $success_msg[] = 'Added to cart!';
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShoppitSmart</title>
    <link rel="stylesheet" href="product_tv..css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>


<body>




<section id="Home">
        <nav>
            <div class="logo">
                <img src="logo1.png">
            </div>

            <ul>
                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20Frontend/Home/home.php">Home</a></li>
                <li><a href="">Products</a></li>
                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20Frontend/Home/About.php">About-Us</a></li>
                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20Frontend/shopping%20cart%20for%20ecom/project/orders.php">Order</a></li>
                <li><a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20Frontend/user_profile/website/message.php">Contact Us</a></li>




            </ul>

            <div class="icon">
           
                
        
            <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20Frontend/user_profile/website/user_page..php">
            <i class="fas fa-user"></a></i>  

            <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20Frontend/shopping%20cart%20for%20ecom/project/shopping_cart.php">  
                <i class="fa-solid fa-cart-shopping"></i>  </a>
                <?php
            $count_cart_items = $conn->prepare("SELECT * FROM `cart_tv` WHERE user_id = ?");
            $count_cart_items->execute([$user_id]);
            $total_cart_items = $count_cart_items->rowCount();
         ?>
        <span>[<?= $total_cart_items; ?>]</span></a>

            </div>

        </nav>


    <body>

<div class="header">
    <div class="icon-container">
    <div class="review_profile">
        <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20Frontend/shopping%20cart%20for%20ecom/project/project1_mobile.php">
        
        <img src="1..webp"></a>
    </div>
    <div class="review_profile">
        <a href="">
        <img src="4..webp"></a>
    </div>
    <div class="review_profile">
        <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20Frontend/shopping%20cart%20for%20ecom/project/laptop/project_laptop.php">
        <img src="6..webp"></a>
    </div>
    <div class="review_profile">
        <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20Frontend/shopping%20cart%20for%20ecom/project/Refrigerator/product_rf.php">
        <img src="rr.avif"></a>
    </div>
    <div class="review_profile">
        <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20Frontend/shopping%20cart%20for%20ecom/project/WashingMachine/wm_product.php">
        <img src="9..webp"></a>
    </div>
    <div class="review_profile">
        <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20Frontend/shopping%20cart%20for%20ecom/project/watch/watch_product.php">
        <img src="10..png"></a>
    </div>
    <div class="review_profile">
        <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20Frontend/shopping%20cart%20for%20ecom/project/camera/cm_product.php">
        <img src="c8.webp"></a>
    </div>
    <div class="review_profile">
        <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20Frontend/shopping%20cart%20for%20ecom/project/tab/product_tab.php">
        <img src="7..jpg"></a>
    </div>
    <div class="review_profile">
        <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20Frontend/shopping%20cart%20for%20ecom/project/burds/burds_product.php">
        <img src="bbb.webp"></a>
    </div>
    <div class="review_profile">
        <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20Frontend/shopping%20cart%20for%20ecom/project/ac/product_ac.php">
        <img src="12..webp"></a>
    </div>
    </div>
</div>




        <div class="main">

<div class="men_text">
<h1><span>ShoppitSmart</span><br>Smarter Choices,<br> Smarter Shopping</h1>
</div>

<div class="main_image">
    <img src="t46.jpg">
</div>

</div>

<p><b>
ShoppitSmart is your go-to destination for a smarter, seamless shopping experience. With a wide range of high-quality products, unbeatable deals, and a commitment to customer satisfaction, ShoppitSmart ensures you get the best value for your money. Shop smarter, save more, and enjoy convenience like never before with ShoppitSmart!
  </b> </p>

<div class="main_btn">
<a href="#">Order Now</a>
<i class="fa-solid fa-angle-right"></i>

</div>
    </section>




<br>
<br>
<br>
<br>
<br>

  
<div class="review" id="Review">
<h1>Amazing<span>Products</span></h1>
  
<article class="products">


<div class="box-container">

<?php 
   $select_products = $conn->prepare("SELECT * FROM `tv`");
   $select_products->execute();
   if($select_products->rowCount() > 0){
      while($fetch_prodcut = $select_products->fetch(PDO::FETCH_ASSOC)){
?>





<form action="" method="POST" class="box">
    <a href="detail2.php">
   <img src="uploaded_files/<?= $fetch_prodcut['image']; ?>" class="image" alt=""></a>
   <h3 class="name"><?= $fetch_prodcut['name'] ?></h3>
   <input type="hidden" name="product_id" value="<?= $fetch_prodcut['id']; ?>">
   <div class="flex">
      <p class="price"><i class="fas fa-indian-rupee-sign"></i><?= $fetch_prodcut['price'] ?></p>
      <input type="number" name="qty" required min="1" value="1" max="99" maxlength="2" class="qty">
   </div>
   <input type="submit" name="add_to_cart" value="add to cart" class="btn">
   <a href="http://localhost/ECOMMERCE_WEBSITE_PROJECT/user%20Frontend/shopping%20cart%20for%20ecom/project/TV/checkout_tv.php?get_id=<?= $fetch_prodcut['id']; ?>" class="delete-btn">buy now</a>
</form>
<?php
   }
}else{
   echo '<p class="empty">no products found!</p>';
}
?>

</div>

</article>








<div class="review" id="Review">
<h1>Customer<span>Review</span></h1>

<div class="review_box">
<div class="review_card">

    <div class="review_profile">
        <img src="review_1.png">
    </div>

    <div class="review_text">
        <h2 class="name">MRS Flair</h2>

        <div class="review_icon">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star-half-stroke"></i>
        </div>

        <div class="review_social">
            <i class="fa-brands fa-facebook-f"></i>
            <i class="fa-brands fa-instagram"></i>
            <i class="fa-brands fa-linkedin-in"></i>
        </div>

        <p>
            I recently purchased a smart TV from ShoppitSmart, and the experience was outstanding. The website was easy to navigate, and I found the perfect model within minutes. The product arrived well-packaged and in pristine condition. I was impressed with the prompt delivery and excellent customer support that helped me track my order. I’ll definitely be shopping here again for all my electronics!
        </p>

    </div>

</div>

<div class="review_card">

    <div class="review_profile">
        <img src="review_2.png">
    </div>

    <div class="review_text">
        <h2 class="name">John Deo</h2>

        <div class="review_icon">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star-half-stroke"></i>
        </div>

        <div class="review_social">
            <i class="fa-brands fa-facebook-f"></i>
            <i class="fa-brands fa-instagram"></i>
            <i class="fa-brands fa-linkedin-in"></i>
        </div>

        <p>
            ShoppitSmart has completely changed the way I shop for electronics online. From the easy-to-use website to the detailed product descriptions and reviews, everything is top-notch. I bought a wireless earbud set, and the sound quality is amazing. What impressed me the most was their customer service—they followed up to ensure my satisfaction. Highly recommend this site for anyone looking for quality gadgets!
        </p>

    </div>

</div>

<div class="review_card">

    <div class="review_profile">
        <img src="review_3.png">
    </div>

    <div class="review_text">
        <h2 class="name">Shelvi Verma</h2>

        <div class="review_icon">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star-half-stroke"></i>
        </div>

        <div class="review_social">
            <i class="fa-brands fa-facebook-f"></i>
            <i class="fa-brands fa-instagram"></i>
            <i class="fa-brands fa-linkedin-in"></i>
        </div>

        <p>
            I’ve bought several gadgets from ShoppitSmart, including a gaming console and smartphone accessories, and each time I’ve been more impressed. The prices are reasonable, and I always find the latest models. What I appreciate most is their excellent return policy, which gives me peace of mind. I’m now a loyal customer and will continue recommending them to friends and family!
        </p>

    </div>

</div>

<div class="review_card">

    <div class="review_profile">
        <img src="review_4.png">
    </div>

    <div class="review_text">
        <h2 class="name">David Willams</h2>

        <div class="review_icon">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star-half-stroke"></i>
        </div>

        <div class="review_social">
            <i class="fa-brands fa-facebook-f"></i>
            <i class="fa-brands fa-instagram"></i>
            <i class="fa-brands fa-linkedin-in"></i>
        </div>

        <p>
            Shopping at ShoppitSmart was a breeze. I purchased a laptop, and the process was so smooth from browsing to checkout. The site’s filter options helped me narrow down my choices, and I was able to make an informed decision. My laptop arrived a day early, and the performance is exceptional. I’ll definitely return for future electronics needs. This is hands down one of the best online shopping experiences I’ve had!


        </p>

    </div>

</div>

</div>

</div>

<br>
<br>



<!--Team-->

<div class="team">
<h1>Our<span>Servises</span></h1>
<br>


<div class="team_box">
<div class="profile">
    <img src="s1.jpeg">

    <div class="info">
        <h2 class="name">Smart Shopping</h2>
        <p class="bio"></p>Personalized product <br>recommendations for a <br>smarter shopping experience.</p>
        <h2 class="name">ShoppitSmart  SSSS</h2>


    </div>

</div>

<div class="profile">
    <img src="s2.jpeg">

    <div class="info">
        <h2 class="name">Secure Payments</h2>
        <p class="bio"></p>Safe and encrypted <br>payment options for worry- <br>free transactions.</p>
        <h2 class="name">ShoppitSmart  SSSS</h2>

    </div>

</div>

<div class="profile">
    <img src="s3.jpeg">

    <div class="info">
        <h2 class="name">Speedy Delivery</h2>
        <p class="bio">Fast and reliable delivery to your doorste</p>
        <h2 class="name">ShoppitSmart  SSSS</h2>
    </div>

</div>

<div class="profile">
    <img src="s4.jpeg">

    <div class="info">
        <h2 class="name">Savings Deals</h2>
        <p class="bio">Exclusive discounts and offers to help you save more</p>
        <h2 class="name">ShoppitSmart  SSSS</h2>

    </div>

</div>

</div>

</div>









<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<script src="script.js"></script>

<?php include 'alert.php'; ?>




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