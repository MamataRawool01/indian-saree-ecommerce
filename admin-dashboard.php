<?php

session_start();

include "include/database.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin-login.php");
    exit();
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>
    <!-- Header CSS -->
    <link rel="stylesheet" href="include\header.css">

    <link rel="stylesheet" href="./CSS/admin-dashboard.css?v=999">

</head>

<body>

    <!-- Header -->

    <?php include "include/header.php"; ?>




    <section class="new-dashboard">

        <div class="new-dashboard-content">

            <h1>Admin Dashboard</h1>

            <p class="new-subtitle">
                Welcome to Indian Saree Shop Admin Panel
            </p>


            <div class="new-card-container">


                <a href="manage-products.php" class="new-card">

                    <div class="new-icon">
                        🛍️
                    </div>

                    <h2>
                        Manage Products
                    </h2>

                    <p>
                        Add, edit and delete saree products
                    </p>

                </a>


                <a href="view-orders.php" class="new-card">

                    <div class="new-icon">
                        📦
                    </div>

                    <h2>
                        View Orders
                    </h2>

                    <p>
                        Check and manage customer orders
                    </p>

                </a>


                <a href="users.php" class="new-card">

                    <div class="new-icon">
                        👥
                    </div>

                    <h2>
                        Registered Users
                    </h2>

                    <p>
                        View registered customers
                    </p>

                </a>


            </div>

        </div>

    </section>


    <footer class="new-footer">

        <p>
            © 2026 Indian Saree Shop. All Rights Reserved.
        </p>

    </footer>


</body>

</html>
