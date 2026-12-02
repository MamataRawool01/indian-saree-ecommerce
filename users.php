<?php

session_start();

include "include/database.php";


/* =========================================
   ADMIN LOGIN CHECK
========================================= */

if (!isset($_SESSION['admin_id'])) {

    header("Location: admin-login.php");

    exit();

}


/* =========================================
   GET REGISTERED USERS
========================================= */

$sql = "SELECT id, name, email, created_at
        FROM users
        ORDER BY id DESC";


$result = mysqli_query($conn, $sql);


if (!$result) {

    die("Database Error: " . mysqli_error($conn));

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Registered Users | Indian Saree Shop</title>

    <!-- Header CSS -->
    <link rel="stylesheet" href="include\header.css">

    <link rel="stylesheet"
          href="CSS/users.css?v=2026">

</head>


<body>


<!-- Header -->

    <?php include "include/header.php"; ?>



    



<!-- =========================================
     MAIN
========================================= -->

<main class="users-main">


    <div class="users-wrapper">


        <!-- PAGE HEADING -->

        <div class="users-heading">

            <div class="heading-decoration">
                ✦
            </div>

            <h1>
                Registered Users
            </h1>

            <p>
                Manage and view all customers
            </p>

        </div>



        <!-- =====================================
             USER STATISTICS
        ====================================== -->

        <div class="user-stat-card">

            <div class="stat-icon">
                👥
            </div>


            <div class="stat-info">

                <span>
                    TOTAL CUSTOMERS
                </span>

                <strong>
                    <?php echo mysqli_num_rows($result); ?>
                </strong>

            </div>


        </div>



        <!-- =====================================
             USERS TABLE
        ====================================== -->

        <div class="users-table-container">


            <div class="table-header">

                <div>

                    <h2>
                        Customer List
                    </h2>

                    <p>
                        Registered customer information
                    </p>

                </div>

                <div class="gold-symbol">
                    ❖
                </div>

            </div>



            <div class="table-scroll">


                <table class="users-table">


                    <thead>

                        <tr>

                            <th>
                                #
                            </th>

                            <th>
                                CUSTOMER
                            </th>

                            <th>
                                EMAIL ADDRESS
                            </th>

                            <th>
                                REGISTERED DATE
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php if (mysqli_num_rows($result) > 0): ?>


                        <?php while ($user = mysqli_fetch_assoc($result)): ?>


                            <tr>


                                <!-- ID -->

                                <td>

                                    <span class="id-badge">

                                        <?php

                                        echo htmlspecialchars(
                                            $user['id']
                                        );

                                        ?>

                                    </span>

                                </td>



                                <!-- NAME -->

                                <td>

                                    <div class="customer-info">


                                        <div class="customer-avatar">

                                            <?php

                                            echo strtoupper(
                                                substr(
                                                    $user['name'],
                                                    0,
                                                    1
                                                )
                                            );

                                            ?>

                                        </div>


                                        <div>

                                            <strong>

                                                <?php

                                                echo htmlspecialchars(
                                                    $user['name']
                                                );

                                                ?>

                                            </strong>

                                            <small>
                                                Customer
                                            </small>

                                        </div>


                                    </div>

                                </td>



                                <!-- EMAIL -->

                                <td>

                                    <span class="email-text">

                                        <?php

                                        echo htmlspecialchars(
                                            $user['email']
                                        );

                                        ?>

                                    </span>

                                </td>



                                <!-- DATE -->

                                <td>

                                    <span class="date-badge">

                                        📅

                                        <?php

                                        echo htmlspecialchars(
                                            $user['created_at']
                                        );

                                        ?>

                                    </span>

                                </td>


                            </tr>


                        <?php endwhile; ?>


                    <?php else: ?>


                        <tr>

                            <td
                                colspan="4"
                                class="empty-users"
                            >

                                <div class="empty-icon">
                                    👥
                                </div>

                                <h3>
                                    No Registered Users
                                </h3>

                                <p>
                                    No customers have registered yet.
                                </p>

                            </td>

                        </tr>


                    <?php endif; ?>


                    </tbody>


                </table>


            </div>


        </div>


    </div>


</main>



<!-- =========================================
     FOOTER
========================================= -->

<footer class="users-footer">

    <div class="footer-line"></div>

    <p>
        © 2026 Indian Saree Shop
        <span>•</span>
        All Rights Reserved
    </p>

</footer>


</body>

</html>
