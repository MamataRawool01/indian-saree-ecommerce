<?php

session_start();

include "include/database.php";



if(!isset($_SESSION['user_id']))
{
    header("location:login.php");
    exit();
}



$user_id = $_SESSION['user_id'];





$sql = "SELECT * FROM orders

        WHERE user_id='$user_id'

        ORDER BY id DESC";



$result = mysqli_query($conn,$sql);



?>





<!DOCTYPE html>

<html lang="en">


<head>


<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>
My Orders - Indian Saree Shop
</title>
<!-- Header CSS -->
    <link rel="stylesheet" href="include\header.css">


<link rel="stylesheet" href="CSS/My Orders.css">


</head>





<body>




<!-- Header -->

    <?php include "include/header.php"; ?>



<div class="container">





<h2>
My Orders
</h2>







<?php


if(mysqli_num_rows($result)>0)

{


while($row = mysqli_fetch_assoc($result))

{


?>








<div class="order-card">







<?php

if($row['product_image'] != "")
{

?>

<img src="images/<?php echo $row['product_image']; ?>" width="150">


<?php

}

else

{

?>


<img src="images/no-image.png" width="150">


<?php

}

?>









<div class="order-details">





<h3>

<?php echo $row['product_name']; ?>

</h3>






<p>

<b>Order ID:</b>

<?php echo $row['id']; ?>

</p>







<p>

<b>Quantity:</b>

<?php echo $row['quantity']; ?>

</p>







<p>

<b>Price:</b>

₹<?php echo $row['price']; ?>

</p>







<p>

<b>Total Price:</b>

₹<?php echo $row['total_price']; ?>

</p>







<p>

<b>Order Date:</b>

<?php echo $row['order_date']; ?>

</p>







<p class="delivered">

Order Status:

<?php echo $row['order_status']; ?>

</p>







</div>







</div>








<?php


}

}

else

{


echo "<h3>No Orders Found</h3>";


}



?>







</div>






</body>


</html>