<?php

session_start();

include "include/database.php";

$message = "";
$messageType = "";
$mode = "login";

$nameValue = "";
$emailValue = "";


// =====================================================
// EMAIL VALIDATION FUNCTION
// =====================================================

function validEmail($email)
{
    return preg_match(
        "/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/",
        $email
    );
}


// =====================================================
// REGISTER
// =====================================================

if (
    $_SERVER["REQUEST_METHOD"] == "POST"
    &&
    isset($_POST["register"])
) {

    $mode = "register";


    $name =
        trim($_POST["name"] ?? "");

    $email =
        trim($_POST["email"] ?? "");

    $password =
        $_POST["password"] ?? "";

    $confirmPassword =
        $_POST["confirmPassword"] ?? "";


    $nameValue = $name;
    $emailValue = $email;



    // =================================================
    // NAME VALIDATION
    // =================================================

    if ($name == "") {

        $message =
            "Please enter your name.";

    }

    elseif (!preg_match("/^[A-Za-z ]+$/", $name)) {

        $message =
            "Name should contain only letters and spaces.";

    }

    elseif (strlen($name) < 2) {

        $message =
            "Name must be at least 2 characters.";

    }



    // =================================================
    // EMAIL VALIDATION
    // =================================================

    elseif ($email == "") {

        $message =
            "Please enter your email.";

    }

    elseif (!validEmail($email)) {

        $message =
            "Please enter a valid email address.";

    }



    // =================================================
    // PASSWORD VALIDATION
    // =================================================

    elseif ($password == "") {

        $message =
            "Please enter your password.";

    }

    elseif (strlen($password) < 6) {

        $message =
            "Password must be at least 6 characters.";

    }

    elseif ($confirmPassword == "") {

        $message =
            "Please confirm your password.";

    }

    elseif ($password !== $confirmPassword) {

        $message =
            "Passwords do not match.";

    }



    // =================================================
    // CHECK EMAIL IN DATABASE
    // =================================================

    else {

        $check = mysqli_prepare(
            $conn,

            "SELECT id
             FROM users
             WHERE email = ?
             LIMIT 1"
        );


        mysqli_stmt_bind_param(
            $check,
            "s",
            $email
        );


        mysqli_stmt_execute($check);

        mysqli_stmt_store_result($check);


        if (
            mysqli_stmt_num_rows($check) > 0
        ) {

            $message =
                "This email is already registered. Please Login.";

        }

        else {


            // =================================================
            // INSERT USER
            // =================================================

            $insert = mysqli_prepare(
                $conn,

                "INSERT INTO users
                (name, email, password)
                VALUES (?, ?, ?)"
            );


            mysqli_stmt_bind_param(
                $insert,
                "sss",
                $name,
                $email,
                $password
            );


            if (
                mysqli_stmt_execute($insert)
            ) {

                $message =
                    "Registration successful. Please Login.";

                $messageType =
                    "success";


                // Show Login form

                $mode =
                    "login";


                // Keep email

                $emailValue =
                    $email;


                $nameValue =
                    "";

            }

            else {

                $message =
                    "Registration failed. Please try again.";

            }


            mysqli_stmt_close($insert);

        }


        mysqli_stmt_close($check);

    }

}



// =====================================================
// LOGIN
// =====================================================

if (
    $_SERVER["REQUEST_METHOD"] == "POST"
    &&
    isset($_POST["login"])
) {

    $mode = "login";


    $email =
        trim($_POST["email"] ?? "");

    $password =
        $_POST["password"] ?? "";


    $emailValue =
        $email;



    // =================================================
    // EMAIL VALIDATION
    // =================================================

    if ($email == "") {

        $message =
            "Please enter your email.";

    }

    elseif (!validEmail($email)) {

        $message =
            "Please enter a valid email address.";

    }



    // =================================================
    // PASSWORD VALIDATION
    // =================================================

    elseif ($password == "") {

        $message =
            "Please enter your password.";

    }

    elseif (strlen($password) < 6) {

        $message =
            "Password must be at least 6 characters.";

    }



    // =================================================
    // CHECK USER
    // =================================================

    else {


        $query = mysqli_prepare(
            $conn,

            "SELECT
                id,
                name,
                email,
                password

             FROM users

             WHERE email = ?

             LIMIT 1"
        );


        mysqli_stmt_bind_param(
            $query,
            "s",
            $email
        );


        mysqli_stmt_execute($query);


        $result =
            mysqli_stmt_get_result($query);



        // =================================================
        // USER FOUND
        // =================================================

        if (
            $result
            &&
            mysqli_num_rows($result) == 1
        ) {

            $user =
                mysqli_fetch_assoc($result);



            // =================================================
            // PASSWORD CHECK
            // =================================================

            if (
                $password ===
                $user["password"]
            ) {


                session_regenerate_id(true);


                $_SESSION["user_id"] =
                    $user["id"];

                $_SESSION["name"] =
                    $user["name"];

                $_SESSION["email"] =
                    $user["email"];



                // Successful Login

                header(
                    "Location: products.php"
                );

                exit();

            }

            else {

                $message =
                    "Incorrect password.";

            }

        }

        else {

            $message =
                "Email is not registered.";

        }


        mysqli_stmt_close($query);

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
        Login / Register - Indian Saree Shop
    </title>


    <!-- HEADER CSS -->

    <link
        rel="stylesheet"
        href="include/header.css"
    >


    <!-- LOGIN CSS -->

    <link
        rel="stylesheet"
        href="css/login.css?v=10"
    >

</head>


<body>


<!-- =====================================================
     HEADER
===================================================== -->

<?php include "include/header.php"; ?>



<!-- =====================================================
     AUTH PAGE
===================================================== -->

<main class="auth-page">


    <div class="auth-card">


        <!-- =================================================
             TITLE
        ================================================== -->

        <h2 id="formTitle">

            <?php

            if ($mode == "register") {

                echo "Create Account";

            }
            else {

                echo "Login";

            }

            ?>

        </h2>



        <!-- =================================================
             MESSAGE
        ================================================== -->

        <?php if ($message != "") { ?>

            <div
                class="message <?php echo $messageType; ?>"
            >

                <?php

                echo htmlspecialchars(
                    $message
                );

                ?>

            </div>

        <?php } ?>



        <!-- =================================================
             LOGIN FORM
        ================================================== -->

        <form
            method="POST"
            id="loginForm"

            <?php

            if ($mode == "register") {

                echo 'style="display:none;"';

            }

            ?>
        >


            <!-- EMAIL -->

            <div class="input-group">

                <label for="loginEmail">

                    Email

                </label>


                <input
                    type="email"
                    name="email"
                    id="loginEmail"

                    placeholder="Enter your email"

                    value="<?php

                    echo htmlspecialchars(
                        $emailValue
                    );

                    ?>"

                    autocomplete="email"
                    required
                >

            </div>



            <!-- PASSWORD -->

            <div class="input-group">

                <label for="loginPassword">

                    Password

                </label>


                <input
                    type="password"
                    name="password"
                    id="loginPassword"

                    placeholder="Enter your password"

                    autocomplete="current-password"
                    required
                >

            </div>



            <!-- LOGIN BUTTON -->

            <button
                type="submit"
                name="login"
                class="auth-button"
            >

                Login

            </button>



            <!-- REGISTER LINK -->

            <p class="switch-text">

                Don't have an account?

                <span onclick="showRegister()">

                    Create Account

                </span>

            </p>


        </form>



        <!-- =================================================
             REGISTER FORM
        ================================================== -->

        <form
            method="POST"
            id="registerForm"

            <?php

            if ($mode == "login") {

                echo 'style="display:none;"';

            }

            ?>
        >


            <!-- NAME -->

            <div class="input-group">

                <label for="name">

                    Full Name

                </label>


                <input
                    type="text"
                    name="name"
                    id="name"

                    placeholder="Enter your name"

                    maxlength="50"

                    value="<?php

                    echo htmlspecialchars(
                        $nameValue
                    );

                    ?>"

                    autocomplete="name"
                    required
                >

            </div>



            <!-- EMAIL -->

            <div class="input-group">

                <label for="registerEmail">

                    Email

                </label>


                <input
                    type="email"
                    name="email"
                    id="registerEmail"

                    placeholder="Enter your email"

                    value="<?php

                    echo htmlspecialchars(
                        $emailValue
                    );

                    ?>"

                    autocomplete="email"
                    required
                >

            </div>



            <!-- PASSWORD -->

            <div class="input-group">

                <label for="registerPassword">

                    Password

                </label>


                <input
                    type="password"
                    name="password"
                    id="registerPassword"

                    placeholder="Minimum 6 characters"

                    autocomplete="new-password"
                    required
                >

            </div>



            <!-- CONFIRM PASSWORD -->

            <div class="input-group">

                <label for="confirmPassword">

                    Confirm Password

                </label>


                <input
                    type="password"
                    name="confirmPassword"
                    id="confirmPassword"

                    placeholder="Confirm your password"

                    autocomplete="new-password"
                    required
                >

            </div>



            <!-- REGISTER BUTTON -->

            <button
                type="submit"
                name="register"
                class="auth-button"
            >

                Create Account

            </button>



            <!-- LOGIN LINK -->

            <p class="switch-text">

                Already have an account?

                <span onclick="showLogin()">

                    Login

                </span>

            </p>


        </form>


    </div>

</main>



<!-- =====================================================
     FOOTER
===================================================== -->

<footer>

    <p>

        © 2026 Indian Saree Shop |
        All Rights Reserved.

    </p>

</footer>



<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script>


// =====================================================
// SHOW REGISTER
// =====================================================

function showRegister()
{

    document.getElementById(
        "loginForm"
    ).style.display = "none";


    document.getElementById(
        "registerForm"
    ).style.display = "block";


    document.getElementById(
        "formTitle"
    ).innerText =
        "Create Account";

}



// =====================================================
// SHOW LOGIN
// =====================================================

function showLogin()
{

    document.getElementById(
        "registerForm"
    ).style.display = "none";


    document.getElementById(
        "loginForm"
    ).style.display = "block";


    document.getElementById(
        "formTitle"
    ).innerText =
        "Login";

}

</script>


</body>

</html>