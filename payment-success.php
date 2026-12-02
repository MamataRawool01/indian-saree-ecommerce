<?php

session_start();

include "include/database.php";

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Order Successful - Indian Saree Shop</title>

<link rel="stylesheet" href="include/header.css">

<link rel="stylesheet" href="CSS/payment-success.css?v=10">

</head>

<body>

<?php include "include/header.php"; ?>


<div class="success-page">

    <div class="success-box">

        <div class="success-icon">
            ✓
        </div>

        <h1>
            Order Placed Successfully!
        </h1>

        <p>
            Thank you for shopping with
            <strong>Indian Saree Shop</strong>.
        </p>

        <p>
            Your order has been successfully placed.
        </p>

        <div class="cod-message">

            Payment Method :
            <strong>Cash On Delivery</strong>

        </div>

        <div class="success-buttons">

            <a href="products.php" class="shop-link">
                Continue Shopping
            </a>

            <a href="index.php" class="home-link">
                Go To Home
            </a>

        </div>

    </div>

</div>


<footer class="site-footer">

    <p>
        © 2026 Indian Saree Shop | All Rights Reserved.
    </p>

</footer>

</body>
</html>
