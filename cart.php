<?php

session_start();

include "include/database.php";


// ========================================
// LOGIN CHECK
// ========================================

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}

$user_id = (int) $_SESSION['user_id'];


// ========================================
// ADD TO CART
// ========================================

if (isset($_GET['id'])) {

    $product_id = (int) $_GET['id'];

    $check = mysqli_query(
        $conn,
        "SELECT id
         FROM cart
         WHERE user_id='$user_id'
         AND product_id='$product_id'"
    );

    if ($check && mysqli_num_rows($check) > 0) {

        mysqli_query(
            $conn,
            "UPDATE cart
             SET quantity = quantity + 1
             WHERE user_id='$user_id'
             AND product_id='$product_id'"
        );

    } else {

        mysqli_query(
            $conn,
            "INSERT INTO cart
            (user_id, product_id, quantity)
            VALUES
            ('$user_id', '$product_id', '1')"
        );

    }

    header("Location: cart.php");
    exit();

}


// ========================================
// MOVE TO WISHLIST
// ========================================

if (isset($_GET['wishlist'])) {

    $cart_id = (int) $_GET['wishlist'];


    $cartProduct = mysqli_query(
        $conn,

        "SELECT product_id
         FROM cart
         WHERE id='$cart_id'
         AND user_id='$user_id'"
    );


    if ($cartProduct && mysqli_num_rows($cartProduct) > 0) {

        $cartRow = mysqli_fetch_assoc($cartProduct);

        $product_id = (int) $cartRow['product_id'];


        $checkWishlist = mysqli_query(
            $conn,

            "SELECT id
             FROM wishlist
             WHERE user_id='$user_id'
             AND product_id='$product_id'"
        );


        if (
            $checkWishlist &&
            mysqli_num_rows($checkWishlist) == 0
        ) {

            mysqli_query(
                $conn,

                "INSERT INTO wishlist
                (user_id, product_id)
                VALUES
                ('$user_id', '$product_id')"
            );

        }


        mysqli_query(
            $conn,

            "DELETE FROM cart
             WHERE id='$cart_id'
             AND user_id='$user_id'"
        );

    }


    header("Location: cart.php");
    exit();

}


// ========================================
// REMOVE CART
// ========================================

if (isset($_GET['remove'])) {

    $cart_id = (int) $_GET['remove'];

    mysqli_query(
        $conn,

        "DELETE FROM cart
         WHERE id='$cart_id'
         AND user_id='$user_id'"
    );

    header("Location: cart.php");
    exit();

}


// ========================================
// PLUS QUANTITY
// ========================================

/* ========================================
   PLUS QUANTITY
======================================== */

if (isset($_GET['plus'])) {

    $cart_id = (int) $_GET['plus'];

    $check = mysqli_query(
        $conn,
        "SELECT cart.quantity, products.stock
         FROM cart
         INNER JOIN products
         ON cart.product_id = products.id
         WHERE cart.id='$cart_id'
         AND cart.user_id='$user_id'"
    );

    if ($check && mysqli_num_rows($check) > 0) {

        $row = mysqli_fetch_assoc($check);

        $quantity = (int) $row['quantity'];
        $stock = (int) $row['stock'];

        if ($quantity < $stock) {

            mysqli_query(
                $conn,
                "UPDATE cart
                 SET quantity = quantity + 1
                 WHERE id='$cart_id'
                 AND user_id='$user_id'"
            );

        }
    }

    header("Location: cart.php");
    exit();
}

// ========================================
// MINUS QUANTITY
// ========================================

if (isset($_GET['minus'])) {

    $cart_id = (int) $_GET['minus'];

    mysqli_query(
        $conn,

        "UPDATE cart
         SET quantity = quantity - 1
         WHERE id='$cart_id'
         AND user_id='$user_id'
         AND quantity > 1"
    );

    header("Location: cart.php");
    exit();

}


// ========================================
// FETCH CART PRODUCTS
// ========================================

$result = mysqli_query(
    $conn,

    "SELECT

        cart.id AS cart_id,

        cart.quantity,

        products.id AS product_id,

        products.name,

        products.price,

        products.image

     FROM cart

     INNER JOIN products
     ON cart.product_id = products.id

     WHERE cart.user_id='$user_id'

     ORDER BY cart.id DESC"
);


if (!$result) {

    die(
        "Query Failed : " .
        mysqli_error($conn)
    );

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
Your Cart
</title>


<!-- HEADER CSS -->

<link rel="stylesheet" href="include/header.css?v=100">
<link rel="stylesheet" href="CSS/cart.css?v=100">
>

</head>


<body>


<?php include "include/header.php"; ?>


<!-- ========================================
     CART PAGE
======================================== -->

<div class="cart-page">


    <div class="cart-container">


        <?php

        $total = 0;


        if (mysqli_num_rows($result) > 0) {


            while (
                $row =
                mysqli_fetch_assoc($result)
            ) {


                $price =
                    (float) $row['price'];


                $quantity =
                    (int) $row['quantity'];


                $itemTotal =
                    $price * $quantity;


                $total += $itemTotal;


        ?>


        <!-- ========================================
             CART CARD
        ======================================== -->

        <div class="cart-card">


            <!-- PRODUCT IMAGE -->

            <img
                src="images/<?php
                    echo htmlspecialchars(
                        $row['image']
                    );
                ?>"
                alt="<?php
                    echo htmlspecialchars(
                        $row['name']
                    );
                ?>"
            >


            <!-- PRODUCT NAME -->

            <h3>

                <?php

                echo htmlspecialchars(
                    $row['name']
                );

                ?>

            </h3>


            <!-- PRICE -->

            <p class="price">

                Price :
                ₹<?php
                echo number_format(
                    $price,
                    2
                );
                ?>

            </p>


            <!-- ========================================
                 QUANTITY
            ======================================== -->

            <div class="quantity">


                <span>
                    Quantity:
                </span>


                <a
                    href="cart.php?minus=<?php
                    echo (int)$row['cart_id'];
                    ?>"
                >

                    <button
                        type="button"
                        class="qty-btn"
                    >
                        -
                    </button>

                </a>


                <span class="qty-number">

                    <?php
                    echo $quantity;
                    ?>

                </span>


                <a
                    href="cart.php?plus=<?php
                    echo (int)$row['cart_id'];
                    ?>"
                >

                    <button
                        type="button"
                        class="qty-btn"
                    >
                        +
                    </button>

                </a>


            </div>


            <!-- ========================================
                 ITEM TOTAL
            ======================================== -->

            <p class="item-total">

                Total :
                ₹<?php
                echo number_format(
                    $itemTotal,
                    2
                );
                ?>

            </p>


            <!-- ========================================
                 WISHLIST
            ======================================== -->

            <a
                href="cart.php?wishlist=<?php
                echo (int)$row['cart_id'];
                ?>"
                class="action-link"
                onclick="
                    return confirm(
                        'Move this product to Wishlist?'
                    );
                "
            >

                <button
                    type="button"
                    class="wishlist-btn"
                >

                    ❤️ Move to Wishlist

                </button>

            </a>


            <!-- ========================================
                 REMOVE
            ======================================== -->

            <a
                href="cart.php?remove=<?php
                echo (int)$row['cart_id'];
                ?>"
                class="action-link"
                onclick="
                    return confirm(
                        'Remove Product from Cart?'
                    );
                "
            >

                <button
                    type="button"
                    class="remove-btn"
                >

                    🗑️ Remove

                </button>

            </a>
            <a
    href="checkout.php?id=<?php echo (int)$row['product_id']; ?>&quantity=<?php echo (int)$row['quantity']; ?>"
    class="action-link"
>
    <button
        type="button"
        class="buy-now-btn"
    >
        🛍️ Buy Now
    </button>
</a>


        </div>


        <?php

            }

        }
        else {

        ?>


        <!-- EMPTY CART -->

        <div class="empty-cart">

            <h2>
                Your Cart is Empty
            </h2>

        </div>


        <?php

        }

        ?>


    </div>


    <!-- ========================================
         GRAND TOTAL
    ======================================== -->

    <?php

    if ($total > 0) {

    ?>


    <div class="grand-total">

        Grand Total :
        ₹<?php
        echo number_format(
            $total,
            2
        );
        ?>

    </div>


    <!-- ========================================
         CHECKOUT
    ======================================== -->

    <div class="checkout-box">

        <a href="checkout.php">

            <button
                type="button"
                class="checkout-btn"
            >

                Proceed To Checkout

            </button>

        </a>

    </div>


    <?php

    }

    ?>


</div>


<!-- ========================================
     FOOTER
======================================== -->

<footer>

    <p>

        © 2026 Indian Saree Shop |
        All Rights Reserved.

    </p>

</footer>


</body>

</html>