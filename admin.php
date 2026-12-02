```php
<?php
// Admin Login Page
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login - Indian Saree Shop</title>


<!-- Header CSS -->
    <link rel="stylesheet" href="include\header.css">
<link rel="stylesheet" href="css/admin-login.css">


</head>



<body>
<!-- Header -->

    <?php include "include/header.php"; ?>




<div class="admin-box">



<h2>
Admin Login
</h2>




<input 
type="email" 
id="adminEmail" 
name="adminEmail"
placeholder="Enter Admin Email">





<input 
type="password" 
id="adminPassword"
name="adminPassword"
placeholder="Enter Password">





<button onclick="adminLogin()">

Login

</button>





<p>

<a href="index.php">
Back to Home
</a>

</p>




</div>







<script src="js/admin-login.js"></script>




</body>

</html>
```
