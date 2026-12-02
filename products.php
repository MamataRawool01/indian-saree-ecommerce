<?php

session_start();

include "include/database.php";


/* ========================================
   LOGIN STATUS
======================================== */

$isLogin = isset($_SESSION['user_id'])
    ? "true"
    : "false";


/* ========================================
   WISHLIST
======================================== */

if (isset($_GET['wishlist'])) {

    if (!isset($_SESSION['user_id'])) {

        header("Location: login.php");
        exit();

    }

    $user_id =
        intval($_SESSION['user_id']);

    $product_id =
        intval($_GET['wishlist']);


    $check = mysqli_query(
        $conn,
        "SELECT id
         FROM wishlist
         WHERE user_id='$user_id'
         AND product_id='$product_id'"
    );


    if (
        $check &&
        mysqli_num_rows($check) > 0
    ) {

        $_SESSION['wishlist_msg'] =
            "Already Added ❤️";

    }
    else {

        mysqli_query(
            $conn,
            "INSERT INTO wishlist
            (user_id, product_id)
            VALUES
            ('$user_id', '$product_id')"
        );

        $_SESSION['wishlist_msg'] =
            "Added to Wishlist ❤️";

    }


    header("Location: products.php");
    exit();

}


/* ========================================
   CATEGORY FILTER
======================================== */

$category = "";


if (
    isset($_GET['category']) &&
    $_GET['category'] != ""
) {

    $category =
        mysqli_real_escape_string(
            $conn,
            $_GET['category']
        );

}


/* ========================================
   PRODUCT QUERY
======================================== */

if ($category != "") {

    $result = mysqli_query(
        $conn,
        "SELECT *
         FROM products
         WHERE category='$category'
         ORDER BY id DESC"
    );

}
else {

    $result = mysqli_query(
        $conn,
        "SELECT *
         FROM products
         ORDER BY id DESC"
    );

}


if (!$result) {

    die(
        "Product Query Error : " .
        mysqli_error($conn)
    );

}


/* ========================================
   ONLY 6 CATEGORIES
======================================== */

$categories = [

    "Paithani Saree",

    "Wedding Saree",

    "Cotton Saree",

    "Net Saree",

    "Bollywood Saree",

    "Silk Saree"

];


/* ========================================
   AUTOMATIC CATEGORY IMAGES
======================================== */

$categoryImages = [];


/* ========================================
   ALL IMAGE
======================================== */

$allImageQuery = mysqli_query(
    $conn,

    "SELECT image
     FROM products
     WHERE image IS NOT NULL
     AND image != ''
     ORDER BY id DESC
     LIMIT 1"
);


if (
    $allImageQuery &&
    mysqli_num_rows($allImageQuery) > 0
) {

    $allRow =
        mysqli_fetch_assoc(
            $allImageQuery
        );

    $categoryImages["All"] =
        $allRow['image'];

}
else {

    $categoryImages["All"] =
        "default.jpg";

}


/* ========================================
   CATEGORY IMAGE FROM PRODUCT
======================================== */

foreach (
    $categories as $cat
) {

    $safeCat =
        mysqli_real_escape_string(
            $conn,
            $cat
        );


    $imageQuery = mysqli_query(
        $conn,

        "SELECT image
         FROM products
         WHERE category='$safeCat'
         AND image IS NOT NULL
         AND image != ''
         ORDER BY id DESC
         LIMIT 1"
    );


    if (
        $imageQuery &&
        mysqli_num_rows($imageQuery) > 0
    ) {

        $imageRow =
            mysqli_fetch_assoc(
                $imageQuery
            );


        $categoryImages[$cat] =
            $imageRow['image'];

    }
    else {

        $categoryImages[$cat] =
            "default.jpg";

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
Products - Indian Saree Shop
</title>


<link
    rel="stylesheet"
    href="include/header.css"
>


<link
    rel="stylesheet"
    href="CSS/products.css?v=102"
>


</head>


<body>


<?php

include "include/header.php";

?>


<!-- ========================================
     TITLE
======================================== -->

<section class="products-header">

    <h1>
        Our Saree Collection
    </h1>

</section>


<!-- ========================================
     WISHLIST MESSAGE
======================================== -->

<?php

if (
    isset($_SESSION['wishlist_msg'])
) {

?>

<script>

alert(
    <?php

    echo json_encode(
        $_SESSION['wishlist_msg']
    );

    ?>
);

</script>

<?php

unset(
    $_SESSION['wishlist_msg']
);

}

?>


<!-- ========================================
     CATEGORY SECTION
======================================== -->

<section class="category-section">


    <div class="category-list">


        <?php

        foreach (
            $categoryImages
            as $catName =>
            $catImage
        ) {


            /* ==============================
               LINK
            ============================== */

            if (
                $catName == "All"
            ) {

                $link =
                    "products.php";

            }
            else {

                $link =
                    "products.php?category=" .
                    urlencode($catName);

            }


            /* ==============================
               ACTIVE CATEGORY
            ============================== */

            $active = "";


            if (
                (
                    $catName == "All" &&
                    $category == ""
                )
                ||
                (
                    $catName == $category
                )
            ) {

                $active =
                    "active-category";

            }

        ?>


        <a
            href="<?php
                echo htmlspecialchars($link);
            ?>"
            class="category-item
            <?php
                echo $active;
            ?>"
        >


            <!-- ROUND IMAGE -->

            <div class="category-circle">


                <img
                    src="images/<?php
                        echo htmlspecialchars(
                            $catImage
                        );
                    ?>"
                    alt="<?php
                        echo htmlspecialchars(
                            $catName
                        );
                    ?>"
                    onerror="
                        this.onerror=null;
                        this.src='images/default.jpg';
                    "
                >


            </div>


            <!-- CATEGORY NAME -->

            <span>

                <?php

                echo htmlspecialchars(
                    $catName
                );

                ?>

            </span>


        </a>


        <?php

        }

        ?>


    </div>


</section>


<!-- ========================================
     PRODUCTS
======================================== -->

<div class="products">


<?php

if (
    mysqli_num_rows($result) > 0
) {


    while (
        $row =
        mysqli_fetch_assoc($result)
    ) {


        $productId =
            intval($row['id']);


        $name =
            $row['name'] ?? "";


        $price =
            floatval(
                $row['price']
            );


        $stock =
            intval(
                $row['stock']
            );


        $description =
            $row['description'] ?? "";


        $image1 =
            $row['image'] ?? "";


        $image2 =
            $row['image2'] ?? "";


        $image3 =
            $row['image3'] ?? "";


        $image4 =
            $row['image4'] ?? "";

?>


<!-- ========================================
     PRODUCT CARD
======================================== -->

<div class="card">


    <!-- ====================================
         IMAGE AREA
    ===================================== -->

    <div class="product-image-area">


        <!-- WISHLIST -->

        <button
            type="button"
            class="wishlist-icon"
            onclick="
                addWishlist(
                    <?php
                    echo $productId;
                    ?>
                )
            "
            title="Add to Wishlist"
        >

            ♡

        </button>


        <!-- MAIN IMAGE -->

        <img
            id="mainImage_<?php
                echo $productId;
            ?>"
            class="main-product-image"
            src="images/<?php
                echo htmlspecialchars(
                    $image1
                );
            ?>"
            alt="<?php
                echo htmlspecialchars(
                    $name
                );
            ?>"
            onerror="
                this.onerror=null;
                this.src='images/default.jpg';
            "
        >


        <!-- =================================
             THUMBNAILS
        ================================== -->

        <div class="product-thumbnails">


        <?php

        $productImages = [

            $image1,
            $image2,
            $image3,
            $image4

        ];


        $thumbNumber = 0;


        foreach (
            $productImages
            as $productImage
        ) {


            if (
                empty($productImage)
            ) {

                continue;

            }


            $thumbNumber++;

        ?>


        <button
            type="button"
            class="thumbnail-button"
            onclick="
                changeProductImage(
                    <?php
                    echo $productId;
                    ?>,
                    '<?php
                    echo htmlspecialchars(
                        $productImage,
                        ENT_QUOTES
                    );
                    ?>'
                )
            "
        >


            <img
                src="images/<?php
                    echo htmlspecialchars(
                        $productImage
                    );
                ?>"
                alt="Product Image <?php
                    echo $thumbNumber;
                ?>"
                onerror="
                    this.parentElement.style.display='none';
                "
            >


        </button>


        <?php

        }

        ?>


        </div>


    </div>


    <!-- ====================================
         PRODUCT DETAILS
    ===================================== -->

    <div class="product-details">


        <!-- NAME -->

        <h3>

            <?php

            echo htmlspecialchars(
                $name
            );

            ?>

        </h3>


        <!-- PRICE -->

        <p class="price">

            ₹<?php

            echo number_format(
                $price,
                2
            );

            ?>

        </p>


        <!-- DESCRIPTION -->

        <?php

        if (
            !empty($description)
        ) {

        ?>

        <p class="description">

            <?php

            echo htmlspecialchars(
                $description
            );

            ?>

        </p>

        <?php

        }


        /* =================================
           CATEGORY
        ================================= */

        ?>

        <p class="product-category">

            <?php

            echo htmlspecialchars(
                $row['category'] ?? ''
            );

            ?>

        </p>


        <!-- =================================
             STOCK
        ================================= -->

        <?php

        if ($stock > 0) {

        ?>

        <p class="stock available-stock">

            In Stock :
            <?php
            echo $stock;
            ?>

        </p>


        <?php

        }
        else {

        ?>

        <span class="out-of-stock">

            Out Of Stock

        </span>

        <?php

        }


        /* =================================
           BUTTONS
        ================================= */

        if ($stock > 0) {

        ?>


        <div class="product-buttons">


            <!-- ADD CART -->

            <button
                type="button"
                class="cart-btn"
                onclick="
                    checkLogin(
                        'cart',
                        <?php
                        echo $productId;
                        ?>,
                        '<?php
                        echo $isLogin;
                        ?>'
                    )
                "
            >

                Add To Cart

            </button>


            <!-- BUY NOW -->

            <button
                type="button"
                class="buy-btn"
                onclick="
                    checkLogin(
                        'buy',
                        <?php
                        echo $productId;
                        ?>,
                        '<?php
                        echo $isLogin;
                        ?>'
                    )
                "
            >

                Buy Now

            </button>


        </div>


        <?php

        }

        ?>


    </div>


</div>


<?php

    }

}
else {

?>


<!-- ========================================
     NO PRODUCTS
======================================== -->

<div class="no-products">

    <h2>
        No Products Found
    </h2>

</div>


<?php

}

?>


</div>


<!-- ========================================
     FOOTER
======================================== -->

<footer class="site-footer">

    <p>

        © 2026 Indian Saree Shop |
        All Rights Reserved.

    </p>

</footer>


<!-- ========================================
     JAVASCRIPT
======================================== -->

<script>


/* ========================================
   CHANGE PRODUCT IMAGE
======================================== */

function changeProductImage(
    productId,
    imageName
)
{

    let mainImage =
        document.getElementById(
            "mainImage_" + productId
        );


    if (!mainImage) {

        return;

    }


    mainImage.src =
        "images/" + imageName;

}


/* ========================================
   WISHLIST
======================================== */

function addWishlist(id)
{

    fetch(
        "add-wishlist.php?id=" + id
    )

    .then(
        response =>
        response.text()
    )

    .then(
        data => {

            alert(data);

        }
    )

    .catch(
        error => {

            alert(
                "Something went wrong!"
            );

        }
    );

}


/* ========================================
   LOGIN / CART / BUY
======================================== */

function checkLogin(
    type,
    id,
    login
)
{

    if (
        login == "false"
    ) {

        alert(
            "Please Login First"
        );

        window.location.href =
            "login.php";

        return;

    }


    /* ====================================
       CART
    ==================================== */

    if (
        type == "cart"
    ) {

        fetch(
            "add-to-cart.php?id=" + id
        )

        .then(
            response =>
            response.text()
        )

        .then(
            data => {

                alert(data);

            }
        )

        .catch(
            error => {

                alert(
                    "Unable to add product to cart."
                );

            }
        );

    }


    /* ====================================
       BUY NOW
    ==================================== */

    if (
        type == "buy"
    ) {

        window.location.href =
            "checkout.php?id=" + id;

    }

}

</script>


</body>

</html>