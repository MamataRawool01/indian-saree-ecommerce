<?php

session_start();

include "include/database.php";


// =====================================================
// FETCH ALL ORDERS
// =====================================================

$sql = "SELECT
            orders.*,
            users.name AS customer_name,
            users.email
        FROM orders
        LEFT JOIN users
            ON orders.user_id = users.id
        ORDER BY orders.id DESC";


$result = mysqli_query($conn, $sql);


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
        All Orders - Admin
    </title>


    <!-- HEADER CSS -->

    <link
        rel="stylesheet"
        href="include/header.css"
    >


    <!-- ORDERS CSS -->

    <link
        rel="stylesheet"
        href="CSS/view_orders.css?v=10"
    >

</head>


<body>


<!-- =====================================================
     HEADER
===================================================== -->

<?php include "include/header.php"; ?>



<!-- =====================================================
     MAIN PAGE
===================================================== -->

<main class="orders-page">


    <div class="container">


        <!-- =================================================
             TITLE
        ================================================== -->

        <div class="page-header">

            <h1>
                All Customer Orders
            </h1>

            <p>
                View and manage customer orders
            </p>

        </div>



        <!-- =================================================
             ORDERS CARD
        ================================================== -->

        <div class="orders-card">


            <div class="table-wrapper">


                <table>


                    <thead>

                        <tr>

                            <th>
                                Order ID
                            </th>

                            <th>
                                Customer Name
                            </th>

                            <th>
                                Email
                            </th>

                            <th>
                                Image
                            </th>

                            <th>
                                Saree Name
                            </th>

                            <th>
                                Quantity
                            </th>

                            <th>
                                Total Price
                            </th>

                            <th>
                                Order Date
                            </th>

                            <th>
                                Status
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php

                    if (
                        mysqli_num_rows($result) > 0
                    ) {


                        while (
                            $row =
                            mysqli_fetch_assoc($result)
                        ) {

                    ?>


                        <tr>


                            <!-- ORDER ID -->

                            <td>

                                <span class="order-id">

                                    #
                                    <?php
                                    echo (int)
                                        $row['id'];
                                    ?>

                                </span>

                            </td>


                            <!-- CUSTOMER -->

                            <td>

                                <strong>

                                    <?php

                                    echo htmlspecialchars(
                                        $row['customer_name']
                                        ?? "Guest"
                                    );

                                    ?>

                                </strong>

                            </td>


                            <!-- EMAIL -->

                            <td class="email">

                                <?php

                                echo htmlspecialchars(
                                    $row['email']
                                    ?? "N/A"
                                );

                                ?>

                            </td>


                            <!-- IMAGE -->

                            <td>

                                <?php

                                if (
                                    !empty(
                                        $row['product_image']
                                    )
                                ) {

                                ?>

                                    <img
                                        class="order-image"
                                        src="images/<?php

                                        echo htmlspecialchars(
                                            $row['product_image']
                                        );

                                        ?>"
                                        alt="Saree"
                                        onerror="
                                        this.style.display='none';
                                        "
                                    >

                                <?php

                                } else {

                                ?>

                                    <span class="no-image">
                                        No Image
                                    </span>

                                <?php

                                }

                                ?>

                            </td>


                            <!-- PRODUCT NAME -->

                            <td>

                                <strong>

                                    <?php

                                    echo htmlspecialchars(
                                        $row['product_name']
                                    );

                                    ?>

                                </strong>

                            </td>


                            <!-- QUANTITY -->

                            <td>

                                <span class="quantity">

                                    <?php

                                    echo (int)
                                        $row['quantity'];

                                    ?>

                                </span>

                            </td>


                            <!-- TOTAL PRICE -->

                            <td>

                                <span class="price">

                                    ₹<?php

                                    echo number_format(
                                        (float)
                                        $row['total_price'],
                                        2
                                    );

                                    ?>

                                </span>

                            </td>


                            <!-- ORDER DATE -->

                            <td class="order-date">

                                <?php

                                echo htmlspecialchars(
                                    $row['order_date']
                                );

                                ?>

                            </td>


                            <!-- STATUS -->

                            <td>


                                <form
                                    method="POST"
                                    action="update-status.php"
                                    class="status-form"
                                >


                                    <input
                                        type="hidden"
                                        name="order_id"
                                        value="<?php

                                        echo (int)
                                            $row['id'];

                                        ?>"
                                    >


                                    <select
                                        name="status"
                                        class="status-select"
                                    >


                                        <option
                                            value="Pending"

                                            <?php

                                            if (
                                                ($row['order_status']
                                                ?? '')
                                                ==
                                                "Pending"
                                            ) {

                                                echo "selected";

                                            }

                                            ?>
                                        >

                                            Pending

                                        </option>


                                        <option
                                            value="Confirmed"

                                            <?php

                                            if (
                                                ($row['order_status']
                                                ?? '')
                                                ==
                                                "Confirmed"
                                            ) {

                                                echo "selected";

                                            }

                                            ?>
                                        >

                                            Confirmed

                                        </option>


                                        <option
                                            value="Shipped"

                                            <?php

                                            if (
                                                ($row['order_status']
                                                ?? '')
                                                ==
                                                "Shipped"
                                            ) {

                                                echo "selected";

                                            }

                                            ?>
                                        >

                                            Shipped

                                        </option>


                                        <option
                                            value="Delivered"

                                            <?php

                                            if (
                                                ($row['order_status']
                                                ?? '')
                                                ==
                                                "Delivered"
                                            ) {

                                                echo "selected";

                                            }

                                            ?>
                                        >

                                            Delivered

                                        </option>


                                        <option
                                            value="Cancelled"

                                            <?php

                                            if (
                                                ($row['order_status']
                                                ?? '')
                                                ==
                                                "Cancelled"
                                            ) {

                                                echo "selected";

                                            }

                                            ?>
                                        >

                                            Cancelled

                                        </option>


                                    </select>


                                    <button
                                        type="submit"
                                        class="update-btn"
                                    >

                                        Update

                                    </button>


                                </form>


                            </td>


                        </tr>


                    <?php

                        }

                    } else {

                    ?>


                        <tr>

                            <td
                                colspan="9"
                                class="no-orders"
                            >

                                No Orders Found

                            </td>

                        </tr>


                    <?php

                    }

                    ?>


                    </tbody>


                </table>


            </div>


        </div>



        <!-- =================================================
             BACK BUTTON
        ================================================== -->

        <div class="back-area">

            <a
                href="admin-dashboard.php"
                class="back"
            >

                ← Back to Dashboard

            </a>

        </div>


    </div>


</main>



<!-- =====================================================
     BLACK FOOTER
===================================================== -->

<footer class="site-footer">

    <p>
        © 2026 Indian Saree Shop | All Rights Reserved.
    </p>

</footer>


</body>

</html>
