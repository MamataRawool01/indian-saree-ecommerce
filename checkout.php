<?php

session_start();

include "include/database.php";


/* ========================================
   LOGIN CHECK
======================================== */

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}

$user_id = intval($_SESSION['user_id']);

$total = 0;
$buyNow = false;


/* ========================================
   UPDATE CART QUANTITY
======================================== */

if (isset($_POST['update_quantity'])) {

    $product_id = intval(
        $_POST['product_id'] ?? 0
    );

    $quantity = intval(
        $_POST['quantity'] ?? 1
    );


    if ($product_id <= 0) {
        exit();
    }


    if ($quantity < 1) {
        $quantity = 1;
    }


    /* GET STOCK */

    $stock_result = mysqli_query(
        $conn,

        "SELECT stock
         FROM products
         WHERE id='$product_id'
         LIMIT 1"
    );


    if (
        $stock_result &&
        mysqli_num_rows($stock_result) > 0
    ) {

        $stock_row =
            mysqli_fetch_assoc(
                $stock_result
            );


        $stock =
            intval(
                $stock_row['stock']
            );


        if ($stock <= 0) {

            $quantity = 0;

        }
        elseif ($quantity > $stock) {

            $quantity = $stock;

        }


        mysqli_query(
            $conn,

            "UPDATE cart
             SET quantity='$quantity'
             WHERE user_id='$user_id'
             AND product_id='$product_id'"
        );

    }


    exit();

}


/* ========================================
   BUY NOW
======================================== */

if (
    isset($_GET['id']) &&
    $_GET['id'] != ""
) {

    $product_id = intval(
        $_GET['id']
    );


    $sql = "
        SELECT
            id AS product_id,
            name,
            price,
            image,
            stock
        FROM products
        WHERE id='$product_id'
        LIMIT 1
    ";


    $result = mysqli_query(
        $conn,
        $sql
    );


    if (!$result) {

        die(
            "Product Query Failed : " .
            mysqli_error($conn)
        );

    }


    $buyNow = true;

}


/* ========================================
   CART CHECKOUT
======================================== */

else {

    $sql = "
        SELECT
            cart.product_id,
            cart.quantity,
            products.name,
            products.price,
            products.image,
            products.stock
        FROM cart

        INNER JOIN products
        ON cart.product_id = products.id

        WHERE cart.user_id='$user_id'

        ORDER BY cart.id DESC
    ";


    $result = mysqli_query(
        $conn,
        $sql
    );


    if (!$result) {

        die(
            "Cart Query Failed : " .
            mysqli_error($conn)
        );

    }


    $buyNow = false;

}


/* ========================================
   FETCH ADDRESS
======================================== */

$address_sql = "
    SELECT
        id,
        name,
        phone,
        address_line1,
        address_line2,
        city,
        state,
        pincode

    FROM address

    WHERE user_id='$user_id'

    ORDER BY id DESC
";


$address_result = mysqli_query(
    $conn,
    $address_sql
);


if (!$address_result) {

    die(
        "Address Query Failed : " .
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
Checkout - Indian Saree Shop
</title>


<link
    rel="stylesheet"
    href="include/header.css?v=20"
>


<link
    rel="stylesheet"
    href="CSS/checkout.css?v=50"
>

</head>


<body>


<?php include "include/header.php"; ?>


<div class="checkout-page">


<h1>
Checkout
</h1>


<div class="checkout">


<h2>
Order Summary
</h2>


<div id="orderList">


<?php


if (
    mysqli_num_rows($result) > 0
) {


    while (
        $row =
        mysqli_fetch_assoc($result)
    ) {


        /* ====================================
           PRODUCT ID
        ==================================== */

        $product_id =
            intval(
                $row['product_id']
            );


        /* ====================================
           QUANTITY
        ==================================== */

        if ($buyNow) {

            $quantity = 1;

        }
        else {

            $quantity =
                intval(
                    $row['quantity']
                );

        }


        /* ====================================
           PRICE
        ==================================== */

        $price =
            floatval(
                $row['price']
            );


        /* ====================================
           STOCK
        ==================================== */

        $stock =
            intval(
                $row['stock']
            );


        /* ====================================
           OUT OF STOCK
        ==================================== */

        if ($stock <= 0) {

?>

<div class="out-of-stock">

<?php

echo htmlspecialchars(
    $row['name']
);

?>

- Out Of Stock

</div>

<?php

            continue;

        }


        /* ====================================
           LIMIT QUANTITY TO STOCK
        ==================================== */

        if ($quantity > $stock) {

            $quantity = $stock;

        }


        if ($quantity < 1) {

            $quantity = 1;

        }


        /* ====================================
           ITEM TOTAL
        ==================================== */

        $item_total =
            $price * $quantity;


        $total +=
            $item_total;

?>


<div

    class="order-item"

    data-product-id="<?php
        echo $product_id;
    ?>"

    data-price="<?php
        echo $price;
    ?>"

    data-stock="<?php
        echo $stock;
    ?>"
>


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


<div class="product-details">


<h3>

<?php

echo htmlspecialchars(
    $row['name']
);

?>

</h3>


<p>

Price :

₹<?php

echo number_format(
    $price,
    2
);

?>

</p>


<!-- ====================================
     QUANTITY
==================================== -->

<p class="quantity-row">


<span class="quantity-label">

Quantity :

</span>


<button

    type="button"

    class="qty-btn minus-btn"

    onclick="changeQuantity(
        <?php echo $product_id; ?>,
        -1
    )"

>

−

</button>


<span

    class="quantity-number"

    id="quantity_<?php
        echo $product_id;
    ?>"

>

<?php

echo $quantity;

?>

</span>


<button

    type="button"

    class="qty-btn plus-btn"

    onclick="changeQuantity(
        <?php echo $product_id; ?>,
        1
    )"

>

+

</button>


</p>


<!-- ====================================
     HIDDEN QUANTITY
==================================== -->

<input

    type="hidden"

    id="quantityInput_<?php
        echo $product_id;
    ?>"

    value="<?php
        echo $quantity;
    ?>"

>


<!-- ====================================
     BUY NOW QUANTITY
==================================== -->

<?php

if ($buyNow) {

?>

<input

    type="hidden"

    name="quantity"

    id="buyNowQuantity"

    value="<?php
        echo $quantity;
    ?>"

>


<?php

}

?>


<!-- ====================================
     SUBTOTAL
==================================== -->

<p>

Subtotal :

<span

    id="subtotal_<?php
        echo $product_id;
    ?>"

>

₹<?php

echo number_format(
    $item_total,
    2
);

?>

</span>

</p>


</div>


</div>


<hr>


<?php

    }

}
else {

?>

<h2>
Your Cart is Empty
</h2>

<?php

}

?>


</div>


<!-- ====================================
     GRAND TOTAL
==================================== -->

<h2 class="grand-total">

Total Amount :

₹<span id="grandTotal">

<?php

echo number_format(
    $total,
    2
);

?>

</span>

</h2>


<?php

if ($total > 0) {

?>


<!-- ====================================
     DELIVERY ADDRESS
==================================== -->

<h2>
Delivery Address
</h2>


<form

    action="payment.php"

    method="POST"

    id="checkoutForm"

>


<div class="address-section">


<?php


if (
    mysqli_num_rows($address_result) > 0
) {


    while (
        $address =
        mysqli_fetch_assoc(
            $address_result
        )
    ) {


        $address_id =
            intval(
                $address['id']
            );

?>


<div

    class="address-card"

    onclick="chooseAddress(
        <?php
            echo $address_id;
        ?>
    )"

>


<input

    type="radio"

    name="address_id"

    value="<?php
        echo $address_id;
    ?>"

    id="address_<?php
        echo $address_id;
    ?>"

>


<div class="address-content">


<strong>

<?php

echo htmlspecialchars(
    $address['name']
);

?>

</strong>


<p>

📞

<?php

echo htmlspecialchars(
    $address['phone']
);

?>

</p>


<p>

<?php

echo htmlspecialchars(
    $address['address_line1']
);

?>


<?php

if (
    !empty(
        $address['address_line2']
    )
) {

?>

<br>

<?php

echo htmlspecialchars(
    $address['address_line2']
);

?>

<?php

}

?>

</p>


<p>

<?php

echo htmlspecialchars(
    $address['city']
);

?>,

<?php

echo htmlspecialchars(
    $address['state']
);

?>

-

<?php

echo htmlspecialchars(
    $address['pincode']
);

?>

</p>


<a

    href="address.php?edit=<?php
        echo $address_id;
    ?>"

    class="edit-address-btn"

    onclick="
        event.stopPropagation();
    "

>

Edit Address

</a>


</div>


</div>


<?php

    }

}
else {

?>

<div class="no-address">

<p>

You don't have any saved address.

</p>

</div>

<?php

}

?>


</div>


<!-- ====================================
     ADD ADDRESS
==================================== -->

<div class="new-address-box">


<h3>
Add New Address
</h3>


<p>
Want to deliver to a new address?
</p>


<a

    href="address.php"

    class="add-address-link"

>

+ Add New Address

</a>


</div>


<!-- ====================================
     TOTAL
==================================== -->

<input

    type="hidden"

    name="total"

    id="totalInput"

    value="<?php
        echo $total;
    ?>"

>


<!-- ====================================
     BUY NOW PRODUCT ID
==================================== -->

<input

    type="hidden"

    name="product_id"

    value="<?php

        if ($buyNow) {

            echo $product_id;

        }

    ?>"

>


<!-- ====================================
     BUY NOW FLAG
==================================== -->

<input

    type="hidden"

    name="buy_now"

    value="<?php

        echo $buyNow
            ? '1'
            : '0';

    ?>"

>


<!-- ====================================
     PAYMENT BUTTON
==================================== -->

<button

    type="button"

    class="payment-btn"

    onclick="goPayment()"

>

Continue To Payment

</button>


</form>


<?php

}
else {

?>

<p class="empty-message">

Please add products to cart first.

</p>

<?php

}

?>


</div>

</div>


<footer class="site-footer">

<p>

© 2026 Indian Saree Shop |

All Rights Reserved.

</p>

</footer>


<script>


/* ========================================
   BUY NOW
======================================== */

const isBuyNow =
    <?php
        echo $buyNow
            ? 'true'
            : 'false';
    ?>;


/* ========================================
   SELECT ADDRESS
======================================== */

function chooseAddress(addressId)
{

    let radio =
        document.getElementById(
            "address_" + addressId
        );


    if (!radio) {

        return;

    }


    radio.checked = true;


    let cards =
        document.querySelectorAll(
            ".address-card"
        );


    cards.forEach(
        function(card)
        {

            card.classList.remove(
                "selected-address"
            );

        }
    );


    let selectedCard =
        radio.closest(
            ".address-card"
        );


    if (selectedCard) {

        selectedCard.classList.add(
            "selected-address"
        );

    }

}


/* ========================================
   GO PAYMENT
======================================== */

function goPayment()
{

    let selectedAddress =
        document.querySelector(
            'input[name="address_id"]:checked'
        );


    if (!selectedAddress) {

        alert(
            "Please select a delivery address."
        );

        return;

    }


    let form =
        document.getElementById(
            "checkoutForm"
        );


    if (!form) {

        alert(
            "Checkout form not found."
        );

        return;

    }


    /* ====================================
       BUY NOW QUANTITY
    ==================================== */

    if (isBuyNow) {

        let quantityElement =
            document.getElementById(
                "buyNowQuantity"
            );


        if (!quantityElement) {

            alert(
                "Quantity not found."
            );

            return;

        }


        let quantity =
            parseInt(
                quantityElement.value
            );


        if (
            isNaN(quantity) ||
            quantity < 1
        ) {

            quantity = 1;

        }


        /*
         * CREATE / UPDATE QUANTITY
         */

        let quantityInput =
            form.querySelector(
                'input[name="quantity"]'
            );


        if (quantityInput) {

            quantityInput.value =
                quantity;

        }
        else {

            let input =
                document.createElement(
                    "input"
                );


            input.type =
                "hidden";


            input.name =
                "quantity";


            input.value =
                quantity;


            form.appendChild(
                input
            );

        }

    }


    form.submit();

}


/* ========================================
   CHANGE QUANTITY
======================================== */

function changeQuantity(
    productId,
    change
)
{

    let quantityElement =
        document.getElementById(
            "quantity_" + productId
        );


    if (!quantityElement) {

        return;

    }


    let currentQuantity =
        parseInt(
            quantityElement.innerText
        );


    if (
        isNaN(currentQuantity)
    ) {

        currentQuantity = 1;

    }


    let productBox =
        document.querySelector(
            '[data-product-id="' +
            productId +
            '"]'
        );


    if (!productBox) {

        return;

    }


    let price =
        parseFloat(
            productBox.getAttribute(
                "data-price"
            )
        );


    let stock =
        parseInt(
            productBox.getAttribute(
                "data-stock"
            )
        );


    if (isNaN(price)) {

        price = 0;

    }


    if (isNaN(stock)) {

        stock = 0;

    }


    /* ====================================
       NEW QUANTITY
    ==================================== */

    let newQuantity =
        currentQuantity + change;


    /* MINIMUM */

    if (newQuantity < 1) {

        newQuantity = 1;

    }


    /* MAXIMUM */

    if (newQuantity > stock) {

        newQuantity = stock;


        alert(
            "Only " +
            stock +
            " item(s) available."
        );

    }


    /* ====================================
       DISPLAY QUANTITY
    ==================================== */

    quantityElement.innerText =
        newQuantity;


    /* ====================================
       HIDDEN QUANTITY
    ==================================== */

    let quantityInput =
        document.getElementById(
            "quantityInput_" +
            productId
        );


    if (quantityInput) {

        quantityInput.value =
            newQuantity;

    }


    /* ====================================
       BUY NOW QUANTITY
    ==================================== */

    if (isBuyNow) {

        let buyNowQuantity =
            document.getElementById(
                "buyNowQuantity"
            );


        if (buyNowQuantity) {

            buyNowQuantity.value =
                newQuantity;

        }

    }


    /* ====================================
       SUBTOTAL
    ==================================== */

    let subtotal =
        price * newQuantity;


    let subtotalElement =
        document.getElementById(
            "subtotal_" +
            productId
        );


    if (subtotalElement) {

        subtotalElement.innerText =
            "₹" +
            subtotal.toFixed(2);

    }


    /* ====================================
       GRAND TOTAL
    ==================================== */

    updateTotal();


    /* ====================================
       UPDATE CART DATABASE
    ==================================== */

    if (!isBuyNow) {

        updateDatabase(
            productId,
            newQuantity
        );

    }

}


/* ========================================
   UPDATE TOTAL
======================================== */

function updateTotal()
{

    let total = 0;


    let products =
        document.querySelectorAll(
            ".order-item"
        );


    products.forEach(
        function(product)
        {

            let price =
                parseFloat(
                    product.getAttribute(
                        "data-price"
                    )
                );


            if (isNaN(price)) {

                price = 0;

            }


            let productId =
                product.getAttribute(
                    "data-product-id"
                );


            let quantityElement =
                document.getElementById(
                    "quantity_" +
                    productId
                );


            if (!quantityElement) {

                return;

            }


            let quantity =
                parseInt(
                    quantityElement.innerText
                );


            if (
                isNaN(quantity)
            ) {

                quantity = 1;

            }


            total +=
                price * quantity;

        }
    );


    let grandTotal =
        document.getElementById(
            "grandTotal"
        );


    if (grandTotal) {

        grandTotal.innerText =
            total.toFixed(2);

    }


    let totalInput =
        document.getElementById(
            "totalInput"
        );


    if (totalInput) {

        totalInput.value =
            total.toFixed(2);

    }

}


/* ========================================
   UPDATE CART DATABASE
======================================== */

function updateDatabase(
    productId,
    quantity
)
{

    let formData =
        new FormData();


    formData.append(
        "update_quantity",
        "1"
    );


    formData.append(
        "product_id",
        productId
    );


    formData.append(
        "quantity",
        quantity
    );


    fetch(
        window.location.href,
        {
            method: "POST",
            body: formData
        }
    )

    .then(
        function(response)
        {
            return response.text();
        }
    )

    .then(
        function(data)
        {

            console.log(
                "Cart quantity updated."
            );

        }
    )

    .catch(
        function(error)
        {

            console.log(
                "Quantity update error:",
                error
            );

        }
    );

}


</script>


</body>

</html>