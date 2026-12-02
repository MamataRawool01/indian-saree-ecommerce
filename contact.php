<?php

// Database Connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "saree_shop";
$port = 3306;

$conn = mysqli_connect(
    $servername,
    $username,
    $password,
    $database,
    $port
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Us - Indian Saree Store</title>
    <!-- Header CSS -->
    <link rel="stylesheet" href="include\header.css">

    <link rel="stylesheet" href="CSS/contact.css">

</head>

<body>
<!-- Header -->

    <?php include "include/header.php"; ?>


<section class="contact-section">

    <div class="container">

        <h1>Contact Us</h1>

        <p>
            We are here to help you find the perfect saree for every occasion.
        </p>

        <div class="contact-container">

            <div class="contact-form">

                <h2>Send a Message</h2>

                <form action="/indian_saree_shop/contact-save.php" method="POST">


                    <input
                        type="text"
                        name="name"
                        placeholder="Your Name"
                        required
                    >

                    <input
                        type="email"
                        name="email"
                        placeholder="Your Email"
                        required
                    >

                    <input
                        type="tel"
                        name="mobile"
                        placeholder="Mobile Number"
                        required
                    >

                    <textarea
                        name="message"
                        rows="5"
                        placeholder="Your Message"
                        required
                    ></textarea>

                    <button type="submit">
                        Send Message
                    </button>

                </form>

            </div>

        </div>

    </div>

</section>

</body>

</html>

<?php
// Close database connection
mysqli_close($conn);
?>
