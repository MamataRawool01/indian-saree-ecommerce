<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "saree_shop";
$port = 3306;

$conn = mysqli_connect($servername, $username, $password, $database, $port);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>
