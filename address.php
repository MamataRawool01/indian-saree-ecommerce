<?php

session_start();

include "include/database.php";


// ========================================
// LOGIN CHECK
// ========================================

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);


// ========================================
// VARIABLES
// ========================================

$edit_mode = false;
$edit_address_id = 0;

$name = "";
$phone = "";
$address_line1 = "";
$address_line2 = "";
$city = "";
$state = "";
$pincode = "";


// ========================================
// EDIT ADDRESS
// ========================================

if(isset($_GET['edit']) && $_GET['edit'] != "")
{
    $edit_address_id = intval($_GET['edit']);

    if($edit_address_id > 0)
    {
        $edit_sql = "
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
            WHERE id='$edit_address_id'
            AND user_id='$user_id'
            LIMIT 1
        ";

        $edit_result = mysqli_query(
            $conn,
            $edit_sql
        );

        if(
            $edit_result &&
            mysqli_num_rows($edit_result) == 1
        )
        {
            $edit_address = mysqli_fetch_assoc(
                $edit_result
            );

            $edit_mode = true;

            $name =
                $edit_address['name'];

            $phone =
                $edit_address['phone'];

            $address_line1 =
                $edit_address['address_line1'];

            $address_line2 =
                $edit_address['address_line2'];

            $city =
                $edit_address['city'];

            $state =
                $edit_address['state'];

            $pincode =
                $edit_address['pincode'];
        }
        else
        {
            $error = "Address not found.";
        }
    }
}


// ========================================
// SAVE / UPDATE ADDRESS
// ========================================

if(isset($_POST['save_address']))
{

    $name =
        trim($_POST['name']);

    $phone =
        trim($_POST['phone']);

    $address_line1 =
        trim($_POST['address_line1']);

    $address_line2 =
        trim($_POST['address_line2']);

    $city =
        trim($_POST['city']);

    $state =
        trim($_POST['state']);

    $pincode =
        trim($_POST['pincode']);


    $posted_address_id = 0;

    if(isset($_POST['address_id']))
    {
        $posted_address_id =
            intval($_POST['address_id']);
    }


    // ====================================
    // VALIDATION
    // ====================================

    if(
        $name == "" ||
        $phone == "" ||
        $address_line1 == "" ||
        $city == "" ||
        $state == "" ||
        $pincode == ""
    )
    {
        $error =
            "Please fill all required fields.";
    }

    elseif(
        !preg_match(
            '/^[0-9]{10}$/',
            $phone
        )
    )
    {
        $error =
            "Please enter a valid 10 digit mobile number.";
    }

    elseif(
        !preg_match(
            '/^[0-9]{6}$/',
            $pincode
        )
    )
    {
        $error =
            "Please enter a valid 6 digit pincode.";
    }

    else
    {

        // ====================================
        // ESCAPE DATA
        // ====================================

        $name_db =
            mysqli_real_escape_string(
                $conn,
                $name
            );

        $phone_db =
            mysqli_real_escape_string(
                $conn,
                $phone
            );

        $address_line1_db =
            mysqli_real_escape_string(
                $conn,
                $address_line1
            );

        $address_line2_db =
            mysqli_real_escape_string(
                $conn,
                $address_line2
            );

        $city_db =
            mysqli_real_escape_string(
                $conn,
                $city
            );

        $state_db =
            mysqli_real_escape_string(
                $conn,
                $state
            );

        $pincode_db =
            mysqli_real_escape_string(
                $conn,
                $pincode
            );


        // ====================================
        // UPDATE EXISTING ADDRESS
        // ====================================

        if($posted_address_id > 0)
        {

            $check_sql = "
                SELECT id
                FROM address
                WHERE id='$posted_address_id'
                AND user_id='$user_id'
                LIMIT 1
            ";

            $check_result =
                mysqli_query(
                    $conn,
                    $check_sql
                );


            if(
                $check_result &&
                mysqli_num_rows($check_result) == 1
            )
            {

                $update_sql = "

                    UPDATE address

                    SET
                        name='$name_db',
                        phone='$phone_db',
                        address_line1='$address_line1_db',
                        address_line2='$address_line2_db',
                        city='$city_db',
                        state='$state_db',
                        pincode='$pincode_db'

                    WHERE id='$posted_address_id'
                    AND user_id='$user_id'

                ";


                $update_result =
                    mysqli_query(
                        $conn,
                        $update_sql
                    );


                if($update_result)
                {
                    header(
                        "Location: checkout.php"
                    );

                    exit();
                }
                else
                {
                    $error =
                        "Address update failed: " .
                        mysqli_error($conn);
                }

            }
            else
            {
                $error =
                    "Invalid address.";
            }

        }


        // ====================================
        // ADD NEW ADDRESS
        // ====================================

        else
        {

            $insert_sql = "

                INSERT INTO address
                (
                    user_id,
                    name,
                    phone,
                    address_line1,
                    address_line2,
                    city,
                    state,
                    pincode
                )

                VALUES
                (
                    '$user_id',
                    '$name_db',
                    '$phone_db',
                    '$address_line1_db',
                    '$address_line2_db',
                    '$city_db',
                    '$state_db',
                    '$pincode_db'
                )

            ";


            $insert_result =
                mysqli_query(
                    $conn,
                    $insert_sql
                );


            if($insert_result)
            {
                header(
                    "Location: checkout.php"
                );

                exit();
            }
            else
            {
                $error =
                    "Address save failed: " .
                    mysqli_error($conn);
            }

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


<title>

<?php

if($edit_mode)
{
    echo "Edit Address";
}
else
{
    echo "Add Address";
}

?>

- Indian Saree Shop

</title>


<link
    rel="stylesheet"
    href="include/header.css"
>


<link
    rel="stylesheet"
    href="CSS/address.css?v=2"
>

</head>


<body>


<?php include "include/header.php"; ?>


<!-- ========================================
     ADDRESS PAGE
======================================== -->

<div class="address-page">


<div class="address-container">


<h1>

<?php

if($edit_mode)
{
    echo "Edit Address";
}
else
{
    echo "Add New Address";
}

?>

</h1>


<?php

if(isset($error))
{

?>

<div class="error-message">

<?php

echo htmlspecialchars($error);

?>

</div>

<?php

}

?>


<form
    method="POST"
    action="address.php<?php

        if($edit_mode)
        {
            echo "?edit=" . $edit_address_id;
        }

    ?>"
>


<?php

if($edit_mode)
{

?>

<input
    type="hidden"
    name="address_id"
    value="<?php echo $edit_address_id; ?>"
>

<?php

}

?>


<!-- NAME -->

<label>
Full Name
</label>

<input
    type="text"
    name="name"
    placeholder="Enter your full name"
    maxlength="100"
    pattern="[A-Za-z ]{2,100}"
    title="Name should contain only letters and spaces"
    value="<?php echo htmlspecialchars($name); ?>"
    required
>


<!-- PHONE -->

<label>
Mobile Number
</label>

<input
    type="tel"
    name="phone"
    placeholder="Enter 10 digit mobile number"
    maxlength="10"
    pattern="[0-9]{10}"
    title="Please enter exactly 10 digit mobile number"
    value="<?php echo htmlspecialchars($phone); ?>"
    required
>


<!-- ADDRESS LINE 1 -->

<label>
Address Line 1
</label>

<textarea
    name="address_line1"
    placeholder="House No, Street, Area"
    maxlength="255"
    minlength="5"
    required
><?php echo htmlspecialchars($address_line1); ?></textarea>


<!-- ADDRESS LINE 2 -->

<label>
Address Line 2
</label>

<textarea
    name="address_line2"
    placeholder="Landmark, Apartment, etc. (Optional)"
    maxlength="255"
><?php echo htmlspecialchars($address_line2); ?></textarea>


<!-- CITY -->

<label>
City
</label>

<input
    type="text"
    name="city"
    placeholder="Enter city"
    maxlength="100"
    value="<?php echo htmlspecialchars($city); ?>"
    required
>


<!-- STATE -->

<label>
State
</label>

<input
    type="text"
    name="state"
    placeholder="Enter state"
    maxlength="100"
    value="<?php echo htmlspecialchars($state); ?>"
    required
>


<!-- PINCODE -->

<label>
Pincode
</label>

<input
    type="text"
    name="pincode"
    placeholder="Enter 6 digit pincode"
    maxlength="6"
    pattern="[0-9]{6}"
    title="Please enter exactly 6 digit pincode"
    value="<?php echo htmlspecialchars($pincode); ?>"
    required
>


<!-- BUTTONS -->

<div class="address-buttons">


<button
    type="submit"
    name="save_address"
    class="save-address-btn"
>

<?php

if($edit_mode)
{
    echo "Update Address";
}
else
{
    echo "Save Address";
}

?>

</button>


<a
    href="checkout.php"
    class="cancel-btn"
>

Cancel

</a>


</div>


</form>


</div>


</div>


<!-- FOOTER -->

<footer class="site-footer">

<p>
© 2026 Indian Saree Shop | All Rights Reserved.
</p>

</footer>


</body>

</html>
