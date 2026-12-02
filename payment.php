<?php

session_start();

include "include/database.php";


/* ========================================
   LOGIN CHECK
======================================== */

if (!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);


/* ========================================
   CUSTOMER ADDRESS
======================================== */

$customer_name = "";
$customer_phone = "";

$address_line1 = "";
$address_line2 = "";

$city = "";
$state = "";
$pincode = "";

$full_address = "";

$address_id = 0;


if (
    isset($_POST['address_id']) &&
    $_POST['address_id'] != ""
)
{
    $address_id = intval(
        $_POST['address_id']
    );


    $address_sql = "
        SELECT
            name,
            phone,
            address_line1,
            address_line2,
            city,
            state,
            pincode
        FROM address
        WHERE id = '$address_id'
        AND user_id = '$user_id'
        LIMIT 1
    ";


    $address_result = mysqli_query(
        $conn,
        $address_sql
    );


    if (!$address_result)
    {
        die(
            "Address Query Error : " .
            mysqli_error($conn)
        );
    }


    if (
        mysqli_num_rows($address_result) > 0
    )
    {
        $address_row =
            mysqli_fetch_assoc(
                $address_result
            );


        $customer_name =
            $address_row['name'];

        $customer_phone =
            $address_row['phone'];

        $address_line1 =
            $address_row['address_line1'];

        $address_line2 =
            $address_row['address_line2'];

        $city =
            $address_row['city'];

        $state =
            $address_row['state'];

        $pincode =
            $address_row['pincode'];


        $full_address =
            $address_line1;


        if (!empty($address_line2))
        {
            $full_address .=
                ", " . $address_line2;
        }


        $full_address .=
            ", " .
            $city .
            ", " .
            $state .
            " - " .
            $pincode;
    }
}


/* ========================================
   PLACE ORDER
======================================== */

if (isset($_POST['place_order']))
{

    /* ====================================
       ADDRESS
    ==================================== */

    $address_id = intval(
        $_POST['address_id'] ?? 0
    );


    /* ====================================
       CUSTOMER DETAILS
    ==================================== */

    $customer_name =
        mysqli_real_escape_string(
            $conn,
            $_POST['customer_name'] ?? ''
        );


    $customer_phone =
        mysqli_real_escape_string(
            $conn,
            $_POST['customer_phone'] ?? ''
        );


    $full_address =
        mysqli_real_escape_string(
            $conn,
            $_POST['full_address'] ?? ''
        );


    /* ====================================
       BUY NOW PRODUCT
    ==================================== */

    $product_id = intval(
        $_POST['product_id'] ?? 0
    );


    $buy_now_quantity = intval(
        $_POST['quantity'] ?? 1
    );


    if ($buy_now_quantity < 1)
    {
        $buy_now_quantity = 1;
    }


    /* ====================================
       BUY NOW
    ==================================== */

    if ($product_id > 0)
    {

        /* =================================
           GET PRODUCT
        ================================= */

        $product_sql = "
            SELECT
                id,
                name,
                price,
                image,
                stock
            FROM products
            WHERE id = '$product_id'
            LIMIT 1
        ";


        $product_result = mysqli_query(
            $conn,
            $product_sql
        );


        if (!$product_result)
        {
            die(
                "Product Query Error : " .
                mysqli_error($conn)
            );
        }


        if (
            mysqli_num_rows($product_result) == 0
        )
        {
            die("Product not found.");
        }


        $row =
            mysqli_fetch_assoc(
                $product_result
            );


        $stock =
            intval($row['stock']);


        /* =================================
           STOCK CHECK
        ================================= */

        if ($stock <= 0)
        {
            die(
                "Product is out of stock."
            );
        }


        /* =================================
           QUANTITY CHECK
        ================================= */

        if ($buy_now_quantity > $stock)
        {
            die(
                "Only " .
                $stock .
                " item(s) available."
            );
        }


        $quantity =
            $buy_now_quantity;


        $price =
            floatval($row['price']);


        $total_price =
            $price * $quantity;


        $product_name =
            mysqli_real_escape_string(
                $conn,
                $row['name']
            );


        $product_image =
            mysqli_real_escape_string(
                $conn,
                $row['image']
            );


        /* =================================
           START TRANSACTION
        ================================= */

        mysqli_begin_transaction($conn);


        try
        {

            /* =============================
               STOCK UPDATE FIRST
            ============================= */

            $update = mysqli_query(
                $conn,

                "UPDATE products
                 SET stock = stock - $quantity
                 WHERE id = '$product_id'
                 AND stock >= $quantity"
            );


            if (
                !$update ||
                mysqli_affected_rows($conn) != 1
            )
            {
                throw new Exception(
                    "Stock is no longer available."
                );
            }


            /* =============================
               INSERT ORDER
            ============================= */

            $insert = mysqli_query(
                $conn,

                "INSERT INTO orders
                (
                    user_id,
                    product_id,
                    product_name,
                    product_image,
                    price,
                    quantity,
                    total_price
                )
                VALUES
                (
                    '$user_id',
                    '$product_id',
                    '$product_name',
                    '$product_image',
                    '$price',
                    '$quantity',
                    '$total_price'
                )"
            );


            if (!$insert)
            {
                throw new Exception(
                    "Order Insert Error : " .
                    mysqli_error($conn)
                );
            }


            /* =============================
               COMMIT
            ============================= */

            mysqli_commit($conn);


            header(
                "Location: payment-success.php"
            );

            exit();

        }
        catch (Exception $e)
        {

            mysqli_rollback($conn);

            die(
                $e->getMessage()
            );
        }

    }


    /* ====================================
       CART CHECKOUT
    ==================================== */

    else
    {

        /* =================================
           GET CART
        ================================= */

        $sql = "
            SELECT
                cart.product_id,
                cart.quantity,
                products.name,
                products.price,
                products.stock,
                products.image
            FROM cart
            INNER JOIN products
            ON cart.product_id = products.id
            WHERE cart.user_id = '$user_id'
        ";


        $result = mysqli_query(
            $conn,
            $sql
        );


        if (!$result)
        {
            die(
                "Cart Query Error : " .
                mysqli_error($conn)
            );
        }


        if (
            mysqli_num_rows($result) == 0
        )
        {
            header("Location: cart.php");
            exit();
        }


        /* =================================
           START TRANSACTION
        ================================= */

        mysqli_begin_transaction($conn);


        try
        {

            /* =============================
               PROCESS CART PRODUCTS
            ============================= */

            while (
                $row =
                mysqli_fetch_assoc($result)
            )
            {

                $product_id =
                    intval(
                        $row['product_id']
                    );


                $quantity =
                    intval(
                        $row['quantity']
                    );


                $stock =
                    intval(
                        $row['stock']
                    );


                $price =
                    floatval(
                        $row['price']
                    );


                /* =============================
                   QUANTITY CHECK
                ============================= */

                if ($quantity < 1)
                {
                    throw new Exception(
                        "Invalid quantity."
                    );
                }


                /* =============================
                   STOCK CHECK
                ============================= */

                if ($stock < $quantity)
                {
                    throw new Exception(
                        "Not enough stock for " .
                        $row['name']
                    );
                }


                $product_name =
                    mysqli_real_escape_string(
                        $conn,
                        $row['name']
                    );


                $product_image =
                    mysqli_real_escape_string(
                        $conn,
                        $row['image']
                    );


                $total_price =
                    $price * $quantity;


                /* =============================
                   UPDATE STOCK
                ============================= */

                $update = mysqli_query(
                    $conn,

                    "UPDATE products
                     SET stock = stock - $quantity
                     WHERE id = '$product_id'
                     AND stock >= $quantity"
                );


                if (
                    !$update ||
                    mysqli_affected_rows($conn) != 1
                )
                {
                    throw new Exception(
                        "Stock update failed for " .
                        $row['name']
                    );
                }


                /* =============================
                   INSERT ORDER
                ============================= */

                $insert = mysqli_query(
                    $conn,

                    "INSERT INTO orders
                    (
                        user_id,
                        product_id,
                        product_name,
                        product_image,
                        price,
                        quantity,
                        total_price
                    )
                    VALUES
                    (
                        '$user_id',
                        '$product_id',
                        '$product_name',
                        '$product_image',
                        '$price',
                        '$quantity',
                        '$total_price'
                    )"
                );


                if (!$insert)
                {
                    throw new Exception(
                        "Order Insert Error : " .
                        mysqli_error($conn)
                    );
                }

            }


            /* =============================
               CLEAR CART
            ============================= */

            $delete_cart = mysqli_query(
                $conn,

                "DELETE FROM cart
                 WHERE user_id = '$user_id'"
            );


            if (!$delete_cart)
            {
                throw new Exception(
                    "Cart clear failed."
                );
            }


            /* =============================
               COMMIT
            ============================= */

            mysqli_commit($conn);


            header(
                "Location: payment-success.php"
            );

            exit();

        }
        catch (Exception $e)
        {

            mysqli_rollback($conn);

            die(
                $e->getMessage()
            );
        }

    }

}

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>
Payment - Indian Saree Shop
</title>


<link
    rel="stylesheet"
    href="include/header.css"
>


<link
    rel="stylesheet"
    href="CSS/payment.css?v=10"
>

</head>


<body>


<?php include "include/header.php"; ?>


<div class="payment-page">


<h1>
Payment
</h1>


<div class="payment-box">


<h2>
Customer Details
</h2>


<p>

<strong>
Customer Name :
</strong>

<?php
echo htmlspecialchars(
    $customer_name
);
?>

</p>


<p>

<strong>
Mobile :
</strong>

<?php
echo htmlspecialchars(
    $customer_phone
);
?>

</p>


<p>

<strong>
Delivery Address :
</strong>

<br>

<?php
echo htmlspecialchars(
    $full_address
);
?>

</p>


<hr>


<h2>

Total Amount :

₹<?php

echo htmlspecialchars(
    $_POST['total'] ?? '0'
);

?>

</h2>


<h2>
Payment Method
</h2>


<div class="payment-option">

<label class="cod-option">

<input
    type="radio"
    name="payment"
    value="COD"
    checked
>

Cash On Delivery

</label>

</div>


<form method="POST">


<input
    type="hidden"
    name="customer_name"
    value="<?php
        echo htmlspecialchars(
            $customer_name
        );
    ?>"
>


<input
    type="hidden"
    name="customer_phone"
    value="<?php
        echo htmlspecialchars(
            $customer_phone
        );
    ?>"
>


<input
    type="hidden"
    name="full_address"
    value="<?php
        echo htmlspecialchars(
            $full_address
        );
    ?>"
>


<input
    type="hidden"
    name="address_id"
    value="<?php
        echo $address_id;
    ?>"
>


<input
    type="hidden"
    name="total"
    value="<?php
        echo htmlspecialchars(
            $_POST['total'] ?? '0'
        );
    ?>"
>


<input
    type="hidden"
    name="product_id"
    value="<?php

        echo isset(
            $_POST['product_id']
        )
        ? intval(
            $_POST['product_id']
        )
        : '';

    ?>"
>


<?php

if (
    isset($_POST['product_id']) &&
    $_POST['product_id'] != ""
)
{

?>

<input
    type="hidden"
    name="quantity"
    value="<?php

        echo intval(
            $_POST['quantity'] ?? 1
        );

    ?>"
>

<?php

}

?>


<input
    type="hidden"
    name="payment"
    value="COD"
>


<button
    type="submit"
    name="place_order"
>

Place Order

</button>


</form>


</div>

</div>


<footer class="site-footer">

<p>

© 2026 Indian Saree Shop |
All Rights Reserved.

</p>

</footer>


</body>

</html>