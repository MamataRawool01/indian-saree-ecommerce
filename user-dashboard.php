<?php

session_start();

include('include/database.php');

if(!isset($_SESSION['email']))
{
    header("Location:login.php");
    exit();
}

$email = $_SESSION['email'];

$query = "SELECT * FROM users WHERE email='$email'";

$result = mysqli_query($conn, $query);

$user = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>User Dashboard - Indian Saree Shop</title>
<!-- Header CSS -->
    <link rel="stylesheet" href="include\header.css">

<link rel="stylesheet" href="CSS/user-dashboard.css">

</head>


<body>


<!-- Header -->

    <?php include "include/header.php"; ?>





<section class="dashboard">


<h2>
Welcome, <?php echo $user['name']; ?>!
</h2>


<p>
Email: <?php echo $user['email']; ?>
</p>



<div class="options">


<a href="products.php" class="option-card">

🛍 View Products

</a>



<a href="My Orders.php" class="option-card">

📦 My Orders

</a>



<a href="profile.php" class="option-card">

👤 Profile Settings

</a>



</div>


</section>



<footer>

<p>
© 2026 Indian Saree Shop. All Rights Reserved.
</p>

</footer>



</body>

</html>