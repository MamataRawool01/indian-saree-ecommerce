<?php

session_start();

include "include/database.php";


// ========================================
// LOGIN CHECK
// ========================================

if(!isset($_SESSION['user_id']))
{
    echo "Please Login First";
    exit();
}


$user_id = $_SESSION['user_id'];


// ========================================
// PRODUCT ID
// ========================================

if(!isset($_GET['id']))
{
    echo "Product Not Found";
    exit();
}


$product_id = intval($_GET['id']);


// ========================================
// CHECK PRODUCT
// ========================================

$product = mysqli_query(
    $conn,
    "SELECT * FROM products
     WHERE id='$product_id'"
);


if(mysqli_num_rows($product) == 0)
{
    echo "Product Not Found";
    exit();
}


$row = mysqli_fetch_assoc($product);


// ========================================
// STOCK CHECK
// ========================================

if($row['stock'] <= 0)
{
    echo "Product Out Of Stock";
    exit();
}


// ========================================
// CHECK CART
// ========================================

$check = mysqli_query(
    $conn,
    "SELECT * FROM cart
     WHERE user_id='$user_id'
     AND product_id='$product_id'"
);


// ========================================
// ALREADY IN CART
// ========================================

if(mysqli_num_rows($check) > 0)
{

    mysqli_query(
        $conn,
        "UPDATE cart
         SET quantity = quantity + 1
         WHERE user_id='$user_id'
         AND product_id='$product_id'"
    );

}


// ========================================
// NEW CART PRODUCT
// ========================================

else
{

    mysqli_query(
        $conn,
        "INSERT INTO cart
        (user_id, product_id, quantity)
        VALUES
        ('$user_id', '$product_id', '1')"
    );

}


echo "Product Added To Cart";

?>
