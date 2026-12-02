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

// Check Database Connection

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}


// Check Form Submission

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get Form Data

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $mobile = trim($_POST["mobile"] ?? "");
    $message = trim($_POST["message"] ?? "");


    // Validate Fields

    if (empty($name) || empty($email) || empty($mobile) || empty($message)) {

        die("Please fill all fields.");

    }


    // Validate Email

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        die("Please enter a valid email address.");

    }


    // Insert Data

    $sql = "INSERT INTO contacts (name, email, mobile, message)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);


    if (!$stmt) {

        die("Database error: " . mysqli_error($conn));

    }


    // Bind Values

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $name,
        $email,
        $mobile,
        $message
    );


    // Execute Query

    if (mysqli_stmt_execute($stmt)) {

        /*
         * Data successfully saved.
         * Redirect back to contact page.
         */

        header("Location: /indian_saree_shop/contact.php?success=1");
        exit();

    } else {

        die("Error while saving message: " . mysqli_stmt_error($stmt));

    }


    mysqli_stmt_close($stmt);

}


mysqli_close($conn);

?>
