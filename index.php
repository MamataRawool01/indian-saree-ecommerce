<?php

session_start();

include "include/database.php";

$isLogin = isset($_SESSION['user_id']);

$user_id = 0;

if ($isLogin) {
    $user_id = (int)$_SESSION['user_id'];
}


/* =====================================================
   ADD TO WISHLIST
===================================================== */

if (isset($_GET['wishlist'])) {

    if (!$isLogin) {
        header("Location: login.php");
        exit();
    }

    $product_id = (int)$_GET['wishlist'];

    if ($product_id > 0) {

        $checkProduct = mysqli_query(
            $conn,
            "SELECT id
             FROM products
             WHERE id='$product_id'
             LIMIT 1"
        );

        if (
            $checkProduct &&
            mysqli_num_rows($checkProduct) > 0
        ) {

            $checkWishlist = mysqli_query(
                $conn,
                "SELECT id
                 FROM wishlist
                 WHERE user_id='$user_id'
                 AND product_id='$product_id'
                 LIMIT 1"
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
        }
    }

    header("Location: index.php");
    exit();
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

    <title>Indian Saree Shop</title>


    <!-- HEADER CSS -->

    <link
        rel="stylesheet"
        href="include/header.css?v=20"
    >


    <!-- HOME CSS -->

    <link
        rel="stylesheet"
        href="CSS/index.css?v=100"
    >

</head>


<body>


<!-- =====================================================
     HEADER
===================================================== -->

<?php include "include/header.php"; ?>



<!-- =====================================================
     CART MESSAGE
===================================================== -->

<div
    id="cart-message"
    class="cart-message"
></div>



<!-- =====================================================
     HERO
===================================================== -->

<section class="hero">

    <div class="hero-content">

        <p class="welcome">
            WELCOME TO INDIAN SAREE SHOP
        </p>

        <h1>
            Elegance Woven<br>
            In Every Saree
        </h1>

        <p class="hero-text">
            Discover beautiful sarees for weddings,
            festivals and every special occasion.
        </p>

        <a href="products.php" class="shop-btn">
            Shop Now
        </a>

    </div>


    <div class="hero-image">

        <img
            src="images/home image.png"
            alt="Indian Saree Collection"
        >

    </div>

</section>
<!-- =====================================================
     CATEGORY
===================================================== -->

<section class="category-section">


    <div class="section-title">

        <p>
            EXPLORE OUR COLLECTION
        </p>

        <h2>
            Shop By Category
        </h2>

    </div>



    <div class="category-container">


<?php

$category_query = mysqli_query(
    $conn,

    "SELECT
        category,
        MIN(id) AS first_id

     FROM products

     WHERE category IS NOT NULL
     AND TRIM(category) != ''

     GROUP BY category

     ORDER BY category ASC"
);


if (
    $category_query &&
    mysqli_num_rows($category_query) > 0
) {

    while (
        $category =
        mysqli_fetch_assoc(
            $category_query
        )
    ) {

        $category_name =
            $category['category'];

        $first_id =
            (int)$category['first_id'];


        $category_image_query =
            mysqli_query(
                $conn,

                "SELECT image
                 FROM products
                 WHERE id='$first_id'
                 LIMIT 1"
            );


        $category_image_row =
            mysqli_fetch_assoc(
                $category_image_query
            );


        $category_image = '';


        if ($category_image_row) {

            $category_image =
                trim(
                    $category_image_row['image']
                );
        }

?>

        <a
            href="products.php?category=<?php
                echo urlencode(
                    $category_name
                );
            ?>"
            class="category-card"
        >

            <div class="category-image">

<?php if (!empty($category_image)) { ?>

                <img
                    src="images/<?php
                        echo htmlspecialchars(
                            $category_image
                        );
                    ?>"
                    alt="<?php
                        echo htmlspecialchars(
                            $category_name
                        );
                    ?>"
                >

<?php } else { ?>

                <div class="category-no-image">
                    No Image
                </div>

<?php } ?>

            </div>


            <h3>

                <?php
                echo htmlspecialchars(
                    $category_name
                );
                ?>

            </h3>

        </a>

<?php

    }

} else {

?>

        <div class="no-category">
            No categories available yet.
        </div>

<?php

}

?>

    </div>

</section>



<!-- =====================================================
     NEW ARRIVALS
===================================================== -->

<section class="new-arrivals">


    <div class="section-title">

        <p>
            JUST ARRIVED
        </p>

        <h2>
            New Arrivals
        </h2>

    </div>



    <div class="product-container">


<?php

$product_query = mysqli_query(
    $conn,

    "SELECT *
     FROM products
     ORDER BY id DESC
     LIMIT 4"
);


if (
    $product_query &&
    mysqli_num_rows($product_query) > 0
) {

    while (
        $product =
        mysqli_fetch_assoc(
            $product_query
        )
    ) {

        $product_id =
            (int)$product['id'];

        $product_name =
            $product['name'];

        $product_price =
            $product['price'];

        $product_image =
            trim($product['image']);


        $stock = 1;

        if (isset($product['stock'])) {
            $stock =
                (int)$product['stock'];
        }


        /* CHECK WISHLIST */

        $in_wishlist = false;


        if ($isLogin) {

            $wishlist_check =
                mysqli_query(
                    $conn,

                    "SELECT id
                     FROM wishlist
                     WHERE user_id='$user_id'
                     AND product_id='$product_id'
                     LIMIT 1"
                );


            if (
                $wishlist_check &&
                mysqli_num_rows(
                    $wishlist_check
                ) > 0
            ) {

                $in_wishlist = true;

            }
        }

?>



        <!-- PRODUCT CARD -->

        <div class="product-card">


            <!-- IMAGE -->

            <div class="product-image">


                <img
                    src="images/<?php
                        echo htmlspecialchars(
                            $product_image
                        );
                    ?>"
                    alt="<?php
                        echo htmlspecialchars(
                            $product_name
                        );
                    ?>"
                >



                <!-- WISHLIST -->

                <a
                    href="<?php
                    if ($isLogin) {
                        echo 'index.php?wishlist=' .
                             $product_id;
                    } else {
                        echo 'login.php';
                    }
                    ?>"
                    class="home-wishlist-icon <?php
                        if ($in_wishlist) {
                            echo 'wishlist-active';
                        }
                    ?>"
                    title="Wishlist"
                >

<?php if ($in_wishlist) { ?>

                    ❤️

<?php } else { ?>

                    ♡

<?php } ?>

                </a>



<?php if ($stock <= 0) { ?>

                <span class="home-out-stock">
                    Out of Stock
                </span>

<?php } ?>


            </div>



            <!-- PRODUCT INFO -->

            <div class="product-info">


                <h3>

                    <?php
                    echo htmlspecialchars(
                        $product_name
                    );
                    ?>

                </h3>


                <p class="price">

                    ₹<?php
                    echo number_format(
                        (float)$product_price,
                        2
                    );
                    ?>

                </p>



                <!-- BUTTONS -->

                <div class="product-buttons">


<?php if ($stock > 0) { ?>


                    <!-- ADD TO CART -->

                    <button
                        type="button"
                        class="add-cart-button"
                        onclick="
                            addToCart(
                                <?php echo $product_id; ?>,
                                this
                            )
                        "
                    >

                        🛒 Add to Cart

                    </button>



                    <!-- BUY NOW -->

                    <a
                        href="checkout.php?id=<?php
                            echo $product_id;
                        ?>"
                        class="buy-now-button"
                    >

                        ⚡ Buy Now

                    </a>


<?php } else { ?>


                    <button
                        type="button"
                        class="add-cart-button"
                        disabled
                    >

                        Out of Stock

                    </button>


                    <button
                        type="button"
                        class="buy-now-button"
                        disabled
                    >

                        Buy Now

                    </button>


<?php } ?>


                </div>


            </div>


        </div>


<?php

    }

} else {

?>

        <div class="no-products">
            No products available yet.
        </div>

<?php

}

?>


    </div>



    <!-- VIEW ALL -->

    <div class="view-all">

        <a href="products.php">
            View All Sarees
        </a>

    </div>


</section>



<!-- =====================================================
     COLLECTION BANNER
===================================================== -->

<section class="collection-banner">


    <div class="collection-content">


        <p>
            SPECIAL COLLECTION
        </p>


        <h2>

            Tradition Meets
            <br>
            Modern Elegance

        </h2>


        <p>
            Find the perfect saree for
            every beautiful occasion.
        </p>


        <a href="products.php">
            Explore Collection
        </a>


    </div>


</section>



<!-- =====================================================
     WHY CHOOSE US
===================================================== -->

<section class="why-section">


    <div class="section-title">

        <p>
            SHOP WITH CONFIDENCE
        </p>

        <h2>
            Why Choose Us?
        </h2>

    </div>



    <div class="why-container">


        <div class="why-card">

            <div class="why-icon">
                🚚
            </div>

            <h3>
                Fast Delivery
            </h3>

            <p>
                Quick and safe delivery
                at your doorstep.
            </p>

        </div>



        <div class="why-card">

            <div class="why-icon">
                💎
            </div>

            <h3>
                Quality Sarees
            </h3>

            <p>
                Beautiful sarees with
                premium quality.
            </p>

        </div>



        <div class="why-card">

            <div class="why-icon">
                🔒
            </div>

            <h3>
                Secure Payment
            </h3>

            <p>
                Safe and secure payment
                options.
            </p>

        </div>



        <div class="why-card">

            <div class="why-icon">
                ❤️
            </div>

            <h3>
                Best Service
            </h3>

            <p>
                We care about every
                customer.
            </p>

        </div>


    </div>


</section>



<!-- =====================================================
     FOOTER
===================================================== -->

<footer class="site-footer">


    <div class="footer-container">


        <div class="footer-column">

            <h2>
                🛍 Indian Saree Shop
            </h2>

            <p>
                Beautiful sarees for
                every beautiful occasion.
            </p>

        </div>



        <div class="footer-column">

            <h3>
                Quick Links
            </h3>

            <a href="index.php">
                Home
            </a>

            <a href="products.php">
                Products
            </a>

            <a href="about.php">
                About
            </a>

            <a href="contact.php">
                Contact
            </a>

        </div>



        <div class="footer-column">

            <h3>
                Contact
            </h3>

            <p>
                📞 +91 98765 43210
            </p>

            <p>
                ✉️ info@indiansareeshop.com
            </p>

        </div>


    </div>



    <div class="footer-bottom">

        © 2026 Indian Saree Shop |
        All Rights Reserved.

    </div>


</footer>



<!-- =====================================================
     ADD TO CART JAVASCRIPT
===================================================== -->

<script>

function addToCart(productId, button)
{

    /* LOGIN CHECK */

    <?php if (!$isLogin) { ?>

        window.location.href = "login.php";
        return;

    <?php } ?>


    /* BUTTON DISABLE */

    button.disabled = true;

    button.innerHTML =
        "Adding...";


    /* SEND REQUEST */

    fetch(
        "add-to-cart.php?id=" +
        productId
    )

    .then(function(response) {

        return response.text();

    })

    .then(function(data) {

        data = data.trim();


        /* SUCCESS */

        if (
            data === "Product Added To Cart" ||
            data.includes(
                "Product Added To Cart"
            )
        ) {

            showCartMessage(
                "✓ Product Added To Cart",
                false
            );


            button.innerHTML =
                "✓ Added To Cart";


            button.classList.add(
                "cart-added"
            );


            setTimeout(function() {

                button.innerHTML =
                    "🛒 Add to Cart";

                button.disabled =
                    false;

                button.classList.remove(
                    "cart-added"
                );

            }, 1500);

        }


        /* LOGIN */

        else if (
            data === "Please Login First"
        ) {

            showCartMessage(
                "Please Login First",
                true
            );


            setTimeout(function() {

                window.location.href =
                    "login.php";

            }, 1000);

        }


        /* OTHER MESSAGE */

        else {

            showCartMessage(
                data,
                true
            );


            button.innerHTML =
                "🛒 Add to Cart";

            button.disabled =
                false;

        }

    })


    /* ERROR */

    .catch(function(error) {

        console.log(error);


        showCartMessage(
            "Something went wrong",
            true
        );


        button.innerHTML =
            "🛒 Add to Cart";


        button.disabled =
            false;

    });

}



/* =====================================================
   MESSAGE
===================================================== */

function showCartMessage(
    message,
    isError
)
{

    let messageBox =
        document.getElementById(
            "cart-message"
        );


    messageBox.innerHTML =
        message;


    messageBox.classList.remove(
        "show",
        "error"
    );


    if (isError) {

        messageBox.classList.add(
            "error"
        );

    }


    setTimeout(function() {

        messageBox.classList.add(
            "show"
        );

    }, 10);


    setTimeout(function() {

        messageBox.classList.remove(
            "show"
        );

    }, 2200);

}

</script>


</body>

</html>