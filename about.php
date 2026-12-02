<?php

include "include/database.php";

// Get About Data
$query = mysqli_query($conn, "SELECT * FROM about LIMIT 1");

$about = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us - Indian Saree Shop</title>

    <!-- Header CSS -->
    <link rel="stylesheet" href="include\header.css">

    <!-- About CSS -->
    <link rel="stylesheet" href="CSS/about.css">

</head>

<body>


    <!-- Header -->

    <?php include "include/header.php"; ?>


    <!-- Banner -->

    <section class="banner">

        <h1>
            About Indian Saree Shop
        </h1>

        <p>
            Traditional Elegance with Modern Style
        </p>

    </section>


    <!-- About Section -->

    <div class="container">

        <div class="about">

            <!-- Fixed Image Path -->

            <img
                src="images/aa.png"
                alt="Indian Saree"
            >


            <div class="about-text">

                <h2>
                    Who We Are
                </h2>


                <p>

                    <?php

                    if (!empty($about['description'])) {

                        echo htmlspecialchars($about['description']);

                    } else {

                        echo "Welcome to Indian Saree Shop, your destination for beautiful traditional Indian sarees.";

                    }

                    ?>

                </p>


                <p>

                    Our mission is to preserve India's rich textile heritage
                    while delivering high-quality sarees with excellent
                    customer service and secure shopping.

                </p>


                <p>

                    We believe every woman deserves to look elegant on every
                    occasion. Our collection is carefully selected to match
                    every style and budget.

                </p>

            </div>

        </div>


        <!-- Features -->

        <div class="features">

            <h2>
                Why Choose Us?
            </h2>


            <div class="cards">


                <div class="card">

                    <h3>
                        🌸 Premium Quality
                    </h3>

                    <p>
                        Best quality traditional sarees.
                    </p>

                </div>


                <div class="card">

                    <h3>
                        🚚 Fast Delivery
                    </h3>

                    <p>
                        Delivery all over India.
                    </p>

                </div>


                <div class="card">

                    <h3>
                        💳 Secure Payment
                    </h3>

                    <p>
                        100% Safe Online Payment.
                    </p>

                </div>


                <div class="card">

                    <h3>
                        🎁 Latest Collection
                    </h3>

                    <p>
                        New Designer Sarees Every Week.
                    </p>

                </div>


            </div>

        </div>

    </div>


    <!-- Footer -->

    <footer>

        <h1>

            <?php

            if (!empty($about['title'])) {

                echo htmlspecialchars($about['title']);

            } else {

                echo "Indian Saree Shop";

            }

            ?>

        </h1>

        <p>
            © 2026 All Rights Reserved.
        </p>

    </footer>


    <script src="script.js"></script>

</body>

</html>
