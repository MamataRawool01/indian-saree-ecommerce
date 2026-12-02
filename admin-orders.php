<?php

session_start();

include "include/database.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin-login.php");
    exit();
}


/* UPDATE ORDER STATUS */

if(isset($_POST['update_status']))
{
    $order_id = $_POST['order_id'];
    $order_status = $_POST['order_status'];

    $sql = "UPDATE orders
            SET order_status='$order_status'
            WHERE id='$order_id'";

    mysqli_query($conn, $sql);

    header("Location: admin-orders.php");
    exit();
}


/* GET ORDERS */

$sql = "SELECT * FROM orders ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Orders - Indian Saree Shop</title>


<!-- YOUR HEADER CSS -->

<link rel="stylesheet" href="include/header.css">


<!-- ADMIN ORDERS CSS -->

<link rel="stylesheet" href="CSS/admin-orders.css">

</head>


<body>


<!-- HEADER -->

<?php include "include/header.php"; ?>


<div class="admin-container">

    <h2>Manage Orders</h2>


    <?php

    if(mysqli_num_rows($result) > 0)
    {

        while($row = mysqli_fetch_assoc($result))
        {

    ?>


    <div class="admin-order-card">


        <!-- PRODUCT IMAGE -->

        <div class="order-image">

            <?php

            if($row['product_image'] != "")
            {

            ?>

                <img src="images/<?php echo $row['product_image']; ?>">

            <?php

            }
            else
            {

            ?>

                <img src="images/no-image.png">

            <?php

            }

            ?>

        </div>


        <!-- ORDER DETAILS -->

        <div class="order-info">

            <h3>
                <?php echo $row['product_name']; ?>
            </h3>


            <p>
                <b>Order ID:</b>
                <?php echo $row['id']; ?>
            </p>


            <p>
                <b>User ID:</b>
                <?php echo $row['user_id']; ?>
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


            <p>

                <b>Current Status:</b>

                <span class="status">
                    <?php echo $row['order_status']; ?>
                </span>

            </p>


            <!-- UPDATE STATUS FORM -->

            <form method="POST" class="status-form">

                <input
                    type="hidden"
                    name="order_id"
                    value="<?php echo $row['id']; ?>"
                >


                <select name="order_status">

                    <option value="Pending"
                    <?php
                    if($row['order_status'] == 'Pending')
                    {
                        echo 'selected';
                    }
                    ?>>
                        Pending
                    </option>


                    <option value="Processing"
                    <?php
                    if($row['order_status'] == 'Processing')
                    {
                        echo 'selected';
                    }
                    ?>>
                        Processing
                    </option>


                    <option value="Shipped"
                    <?php
                    if($row['order_status'] == 'Shipped')
                    {
                        echo 'selected';
                    }
                    ?>>
                        Shipped
                    </option>


                    <option value="Delivered"
                    <?php
                    if($row['order_status'] == 'Delivered')
                    {
                        echo 'selected';
                    }
                    ?>>
                        Delivered
                    </option>


                    <option value="Cancelled"
                    <?php
                    if($row['order_status'] == 'Cancelled')
                    {
                        echo 'selected';
                    }
                    ?>>
                        Cancelled
                    </option>

                </select>


                <button type="submit" name="update_status">
                    Update Status
                </button>

            </form>

        </div>

    </div>


    <?php

        }

    }
    else
    {

        echo "<h3 class='no-orders'>No Orders Found</h3>";

    }

    ?>


</div>


<!-- =========================
     FOOTER
========================= -->

<footer class="footer">

    <div class="footer-container">


        <div class="footer-section">

            <h3>Indian Saree Shop</h3>

            <p>
                Discover beautiful traditional and modern
                sarees for every special occasion.
            </p>

        </div>


        <div class="footer-section">

            <h3>Quick Links</h3>

            <a href="index.php">Home</a>

            <a href="shop.php">Shop</a>

            <a href="my-orders.php">My Orders</a>

            <a href="contact.php">Contact Us</a>

        </div>


        <div class="footer-section">

            <h3>Contact Us</h3>

            <p>
                Email: support@indiansareeshop.com
            </p>

            <p>
                Phone: +91 98765 43210
            </p>

            <p>
                India
            </p>

        </div>


    </div>


    <div class="footer-bottom">

        <p>
            &copy; <?php echo date("Y"); ?>
            Indian Saree Shop.
            All Rights Reserved.
        </p>

    </div>

</footer>


</body>

</html>