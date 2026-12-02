<?php

session_start();

include "include/database.php";


if(!isset($_SESSION['user_id']))
{
    echo "Please Login First";
    exit();
}


$user_id = $_SESSION['user_id'];

$product_id = intval($_GET['id']);



$check = mysqli_query($conn,

"SELECT * FROM wishlist 
 WHERE user_id='$user_id'
 AND product_id='$product_id'");


if(mysqli_num_rows($check)>0)
{

    echo "Already Added ❤️";

}
else
{

    mysqli_query($conn,

    "INSERT INTO wishlist(user_id,product_id)
     VALUES('$user_id','$product_id')");


    echo "Added to Wishlist ❤️";

}

?>