<?php

session_start();

include "include/database.php";


/* Admin Login Check */

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin-login.php");
    exit();
}


/* Check Form */

if(isset($_POST['update_status']))
{

    $order_id = $_POST['order_id'];

    $order_status = $_POST['order_status'];


    /* Update Order */

    $sql = "UPDATE orders
            SET order_status='$order_status'
            WHERE id='$order_id'";


    if(mysqli_query($conn, $sql))
    {
        header("Location: admin-orders.php");
        exit();
    }
    else
    {
        echo "Order Status Update Failed";
    }

}

else
{

    header("Location: admin-orders.php");
    exit();

}

?>
