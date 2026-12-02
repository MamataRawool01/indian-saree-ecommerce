<?php

session_start();

include "include/database.php";


// LOGIN CHECK

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}


$user_id = $_SESSION['user_id'];




// REMOVE WISHLIST PRODUCT

if(isset($_GET['remove']))
{

    $product_id = intval($_GET['remove']);


    mysqli_query($conn,

    "DELETE FROM wishlist
     WHERE user_id='$user_id'
     AND product_id='$product_id'");


    header("Location: wishlist.php");
    exit();

}





// GET WISHLIST PRODUCTS

$query = mysqli_query($conn,

"SELECT products.*
 FROM wishlist

 INNER JOIN products

 ON wishlist.product_id = products.id

 WHERE wishlist.user_id='$user_id'");


?>



<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Wishlist | Indian Saree Shop</title>

<!-- Header CSS -->
    <link rel="stylesheet" href="include\header.css">


<link rel="stylesheet" href="CSS/wishlist.css?v=1">


</head>



<body>

<!-- Header -->

    <?php include "include/header.php"; ?>


<section class="wishlist">


<h1 class="wishlist-title">

❤️ My Wishlist

</h1>




<div class="wishlist-container">



<?php


if(mysqli_num_rows($query)>0)

{


while($row=mysqli_fetch_assoc($query))

{


?>



<div class="wishlist-card">



<img src="images/<?php echo $row['image']; ?>">



<div class="wishlist-info">



<h2>

<?php echo $row['name']; ?>

</h2>




<p>

Price : ₹<?php echo $row['price']; ?>

</p>





<a href="wishlist.php?remove=<?php echo $row['id']; ?>">

<button class="remove-btn">

Remove

</button>

</a>






<a href="checkout.php?id=<?php echo $row['id']; ?>">

<button class="cart-btn">

Buy Now

</button>

</a>






</div>


</div>



<?php


}

}

else

{


echo "<h2 class='empty'>Your Wishlist is Empty ❤️</h2>";


}


?>



</div>


</section>







<footer>

<p>

© 2026 Indian Saree Shop

</p>

</footer>




</body>

</html>