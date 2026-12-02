<?php

session_start();

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "saree_shop",
    3306
);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

$error = "";

if (isset($_POST["login"])) {

    $email = trim($_POST["adminEmail"] ?? "");
    $password = trim($_POST["adminPassword"] ?? "");

    if ($email == "") {

        $error = "Please enter email.";

    } elseif ($password == "") {

        $error = "Please enter password.";

    } else {

        /*
         * Admin table:
         * id
         * username
         * email
         * password
         * created_at
         */

        $sql = "SELECT id, username, email, password
                FROM admin
                WHERE TRIM(email) = ?
                LIMIT 1";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {

            $error = "Database error: " . mysqli_error($conn);

        } else {

            mysqli_stmt_bind_param(
                $stmt,
                "s",
                $email
            );

            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);

            if ($result && mysqli_num_rows($result) > 0) {

                $admin = mysqli_fetch_assoc($result);

                /*
                 * Plain password
                 */

                if (
                    trim($admin["password"]) ===
                    $password
                ) {

                    $_SESSION["admin_id"] =
                        $admin["id"];

                    $_SESSION["admin_name"] =
                        $admin["username"];

                    $_SESSION["admin_email"] =
                        $admin["email"];

                    header(
                        "Location: admin-dashboard.php"
                    );

                    exit();

                } else {

                    $error = "Wrong Password.";

                }

            } else {

                $error = "Email not found.";

            }

            mysqli_stmt_close($stmt);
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

    <title>Admin Login - Indian Saree Shop</title>

    <link
        rel="stylesheet"
        href="include/header.css"
    >

    <link
        rel="stylesheet"
        href="CSS/admin.css?v=30"
    >

</head>


<body>


<!-- HEADER -->

<?php include "include/header.php"; ?>


<!-- MAIN -->

<main class="admin-page">

    <div class="login-container">


        <!-- LEFT IMAGE -->

        <div class="image-side">

            <img
                src="images/imgaesad.png"
                alt="Indian Saree"
            >

        </div>


        <!-- RIGHT FORM -->

        <div class="form-side">

            <div class="login-form">

                <h2>
                    Admin Login
                </h2>

                <p class="subtitle">
                    Indian Saree Shop
                </p>


                <?php if ($error != "") { ?>

                    <div class="error">

                        <?php
                        echo htmlspecialchars($error);
                        ?>

                    </div>

                <?php } ?>


                <form method="POST" action="">


                    <label for="adminEmail">
                        Admin Email
                    </label>


                    <input
                        type="email"
                        id="adminEmail"
                        name="adminEmail"
                        placeholder="Enter Admin Email"
                        value="<?php
                        echo htmlspecialchars(
                            $_POST["adminEmail"] ?? ""
                        );
                        ?>"
                        autocomplete="off"
                        required
                    >


                    <label for="adminPassword">
                        Password
                    </label>


                    <input
                        type="password"
                        id="adminPassword"
                        name="adminPassword"
                        placeholder="Enter Password"
                        autocomplete="off"
                        required
                    >


                    <button
                        type="submit"
                        name="login"
                    >
                        Login
                    </button>


                </form>


                <a
                    href="index.php"
                    class="back-home"
                >
                    ← Back to Home
                </a>

            </div>

        </div>

    </div>

</main>


<!-- BLACK FOOTER -->

<footer class="admin-footer">

    <p>
        © 2026 Indian Saree Shop | All Rights Reserved.
    </p>

</footer>


</body>

</html>
