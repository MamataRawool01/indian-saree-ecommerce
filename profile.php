<?php

session_start();

include "include/database.php";


// =====================================================
// LOGIN CHECK
// =====================================================

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit();

}

$user_id = $_SESSION["user_id"];

$message = "";
$messageType = "";


// =====================================================
// GET USER
// =====================================================

$userQuery = mysqli_prepare(
    $conn,
    "SELECT id, name, email
     FROM users
     WHERE id = ?
     LIMIT 1"
);

mysqli_stmt_bind_param(
    $userQuery,
    "i",
    $user_id
);

mysqli_stmt_execute($userQuery);

$userResult = mysqli_stmt_get_result($userQuery);

$user = mysqli_fetch_assoc($userResult);

mysqli_stmt_close($userQuery);


if (!$user) {

    session_destroy();

    header("Location: login.php");
    exit();

}


// =====================================================
// UPDATE PROFILE
// =====================================================

if (
    $_SERVER["REQUEST_METHOD"] === "POST"
    &&
    isset($_POST["updateProfile"])
) {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");


    if ($name === "") {

        $message = "Please enter your name.";

    }

    elseif (!preg_match("/^[A-Za-z ]+$/", $name)) {

        $message =
            "Name should contain only letters and spaces.";

    }

    elseif (strlen($name) < 2) {

        $message =
            "Name must be at least 2 characters.";

    }

    elseif ($email === "") {

        $message =
            "Please enter your email.";

    }

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message =
            "Please enter a valid email.";

    }

    else {


        // =================================================
        // CHECK EMAIL
        // =================================================

        $check = mysqli_prepare(
            $conn,
            "SELECT id
             FROM users
             WHERE email = ?
             AND id != ?
             LIMIT 1"
        );

        mysqli_stmt_bind_param(
            $check,
            "si",
            $email,
            $user_id
        );

        mysqli_stmt_execute($check);

        mysqli_stmt_store_result($check);


        if (mysqli_stmt_num_rows($check) > 0) {

            $message =
                "This email is already registered.";

        }

        else {


            // =================================================
            // UPDATE USER
            // =================================================

            $update = mysqli_prepare(
                $conn,
                "UPDATE users
                 SET name = ?, email = ?
                 WHERE id = ?"
            );

            mysqli_stmt_bind_param(
                $update,
                "ssi",
                $name,
                $email,
                $user_id
            );


            if (mysqli_stmt_execute($update)) {

                $_SESSION["name"] = $name;
                $_SESSION["email"] = $email;

                $user["name"] = $name;
                $user["email"] = $email;

                $message =
                    "Profile updated successfully.";

                $messageType = "success";

            }

            else {

                $message =
                    "Profile update failed.";

            }


            mysqli_stmt_close($update);

        }


        mysqli_stmt_close($check);

    }

}


// =====================================================
// GET ORDERS
// =====================================================

$orders = [];

$orderQuery = mysqli_prepare(
    $conn,

    "SELECT id
     FROM orders
     WHERE user_id = ?
     ORDER BY id DESC"
);


if ($orderQuery) {

    mysqli_stmt_bind_param(
        $orderQuery,
        "i",
        $user_id
    );

    mysqli_stmt_execute($orderQuery);

    $orderResult =
        mysqli_stmt_get_result($orderQuery);


    while ($row = mysqli_fetch_assoc($orderResult)) {

        $orders[] = $row;

    }

    mysqli_stmt_close($orderQuery);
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
        My Profile - Indian Saree Shop
    </title>


    <link
        rel="stylesheet"
        href="include/header.css"
    >

    <link
        rel="stylesheet"
        href="css/profile.css?v=20"
    >

</head>


<body>


<!-- =====================================================
     HEADER
===================================================== -->

<?php include "include/header.php"; ?>



<main class="profile-page">


    <!-- =================================================
         PROFILE HEADER
    ================================================== -->

    <section class="profile-header">

        <div class="profile-avatar">

            <?php

            echo strtoupper(
                substr($user["name"], 0, 1)
            );

            ?>

        </div>


        <div class="profile-heading">

            <h1>
                My Profile
            </h1>

            <p>

                Welcome,

                <?php

                echo htmlspecialchars(
                    $user["name"]
                );

                ?>

            </p>

        </div>

    </section>



    <!-- =================================================
         BIG LOGOUT BUTTON
    ================================================== -->

    <div
        class="logout-area"
        style="
            text-align:center;
            margin:25px 0;
        "
    >

        <a
            href="logout.php"
            class="logout-btn"
            style="
                display:inline-block;
                width:90%;
                max-width:500px;
                padding:18px 25px;
                background:#8b0000;
                color:white;
                text-decoration:none;
                border-radius:10px;
                font-size:20px;
                font-weight:bold;
                text-align:center;
                box-sizing:border-box;
            "
        >

            Logout

        </a>

    </div>



    <!-- =================================================
         MESSAGE
    ================================================== -->

    <?php if ($message !== "") { ?>

        <div
            class="profile-message <?php echo $messageType; ?>"
        >

            <?php

            echo htmlspecialchars($message);

            ?>

        </div>

    <?php } ?>



    <!-- =================================================
         PERSONAL INFORMATION
    ================================================== -->

    <section class="profile-card">

        <h2>
            Personal Information
        </h2>


        <form method="POST">


            <!-- NAME -->

            <div class="form-group">

                <label>
                    Full Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="<?php

                    echo htmlspecialchars(
                        $user["name"]
                    );

                    ?>"
                    required
                >

            </div>


            <!-- EMAIL -->

            <div class="form-group">

                <label>
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="<?php

                    echo htmlspecialchars(
                        $user["email"]
                    );

                    ?>"
                    required
                >

            </div>


            <!-- UPDATE -->

            <button
                type="submit"
                name="updateProfile"
                class="update-btn"
            >

                Update Profile

            </button>


        </form>

    </section>



    <!-- =================================================
         MY ORDERS
    ================================================== -->

    <section class="profile-card">

        <div class="section-title">

            <h2>
                📦 My Orders
            </h2>

            <a
                href="My Orders.php"
                class="section-link"
            >

                View All

            </a>

        </div>


        <?php if (count($orders) > 0) { ?>


            <div class="order-box">

                <div class="order-icon">

                    📦

                </div>


                <div class="order-text">

                    <h3>
                        Your Orders
                    </h3>


                    <p>

                        You have

                        <strong>
                            <?php echo count($orders); ?>
                        </strong>

                        order(s).

                    </p>

                </div>


                <a
                    href="My Orders.php"
                    class="order-btn"
                >

                    View My Orders

                </a>

            </div>


        <?php } else { ?>


            <div class="empty-box">

                <div class="empty-icon">

                    📦

                </div>


                <h3>
                    No Orders Yet
                </h3>


                <p>
                    You haven't placed any orders yet.
                </p>


                <a
                    href="products.php"
                    class="shop-btn"
                >

                    Start Shopping

                </a>

            </div>


        <?php } ?>

    </section>


</main>



<!-- =====================================================
     FOOTER
===================================================== -->

<footer class="site-footer">

    <p>

        © 2026 Indian Saree Shop |
        All Rights Reserved.

    </p>

</footer>


</body>

</html>
