<?php

include "include/database.php";


// =====================================================
// DELETE PRODUCT
// =====================================================

if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    $delete = mysqli_prepare(
        $conn,
        "DELETE FROM products WHERE id = ?"
    );

    mysqli_stmt_bind_param($delete, "i", $id);

    mysqli_stmt_execute($delete);

    mysqli_stmt_close($delete);

    header("Location: manage-products.php");
    exit();
}


// =====================================================
// GET PRODUCT FOR EDIT
// =====================================================

$edit_product = null;

if (isset($_GET['edit'])) {

    $id = (int) $_GET['edit'];

    $edit_query = mysqli_prepare(
        $conn,
        "SELECT * FROM products WHERE id = ? LIMIT 1"
    );

    mysqli_stmt_bind_param(
        $edit_query,
        "i",
        $id
    );

    mysqli_stmt_execute($edit_query);

    $edit_result =
        mysqli_stmt_get_result($edit_query);

    $edit_product =
        mysqli_fetch_assoc($edit_result);

    mysqli_stmt_close($edit_query);
}


// =====================================================
// UPDATE PRODUCT
// =====================================================

if (isset($_POST['update'])) {

    $id = (int) ($_POST['id'] ?? 0);

    $name =
        trim($_POST['name'] ?? '');

    $price =
        (float) ($_POST['price'] ?? 0);

    $stock =
        (int) ($_POST['stock'] ?? 0);

    $category =
        trim($_POST['category'] ?? '');

    $description =
        trim($_POST['description'] ?? '');


    // Existing images
    $image1 =
        $_POST['old_image1'] ?? '';

    $image2 =
        $_POST['old_image2'] ?? '';

    $image3 =
        $_POST['old_image3'] ?? '';

    $image4 =
        $_POST['old_image4'] ?? '';


    $uploadFolder = "images/";


    if (!is_dir($uploadFolder)) {

        mkdir(
            $uploadFolder,
            0777,
            true
        );
    }


    // =================================================
    // IMAGE 1
    // =================================================

    if (
        isset($_FILES['image'])
        &&
        $_FILES['image']['error'] === 0
    ) {

        $image1 =
            time() . "_1_" .
            basename(
                $_FILES['image']['name']
            );

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $uploadFolder . $image1
        );
    }


    // =================================================
    // IMAGE 2
    // =================================================

    if (
        isset($_FILES['image2'])
        &&
        $_FILES['image2']['error'] === 0
    ) {

        $image2 =
            time() . "_2_" .
            basename(
                $_FILES['image2']['name']
            );

        move_uploaded_file(
            $_FILES['image2']['tmp_name'],
            $uploadFolder . $image2
        );
    }


    // =================================================
    // IMAGE 3
    // =================================================

    if (
        isset($_FILES['image3'])
        &&
        $_FILES['image3']['error'] === 0
    ) {

        $image3 =
            time() . "_3_" .
            basename(
                $_FILES['image3']['name']
            );

        move_uploaded_file(
            $_FILES['image3']['tmp_name'],
            $uploadFolder . $image3
        );
    }


    // =================================================
    // IMAGE 4
    // =================================================

    if (
        isset($_FILES['image4'])
        &&
        $_FILES['image4']['error'] === 0
    ) {

        $image4 =
            time() . "_4_" .
            basename(
                $_FILES['image4']['name']
            );

        move_uploaded_file(
            $_FILES['image4']['tmp_name'],
            $uploadFolder . $image4
        );
    }


    // =================================================
    // UPDATE
    // =================================================

    $update = mysqli_prepare(
        $conn,

        "UPDATE products SET

            name = ?,
            price = ?,
            stock = ?,
            category = ?,
            description = ?,
            image = ?,
            image2 = ?,
            image3 = ?,
            image4 = ?

         WHERE id = ?"
    );


    mysqli_stmt_bind_param(
        $update,
        "sdissssssi",
        $name,
        $price,
        $stock,
        $category,
        $description,
        $image1,
        $image2,
        $image3,
        $image4,
        $id
    );


    if (mysqli_stmt_execute($update)) {

        mysqli_stmt_close($update);

        header(
            "Location: manage-products.php"
        );

        exit();

    } else {

        echo
            "Update Error: " .
            mysqli_error($conn);
    }

}


// =====================================================
// ADD PRODUCT
// =====================================================

if (isset($_POST['add'])) {

    $name =
        trim($_POST['name'] ?? '');

    $price =
        (float) ($_POST['price'] ?? 0);

    $stock =
        (int) ($_POST['stock'] ?? 0);

    $category =
        trim($_POST['category'] ?? '');

    $description =
        trim($_POST['description'] ?? '');


    $uploadFolder = "images/";


    if (!is_dir($uploadFolder)) {

        mkdir(
            $uploadFolder,
            0777,
            true
        );
    }


    // =================================================
    // IMAGE UPLOAD FUNCTION
    // =================================================

    function uploadProductImage(
        $field,
        $number,
        $required = false
    ) {

        if (
            isset($_FILES[$field])
            &&
            $_FILES[$field]['error'] === 0
        ) {

            $extension =
                pathinfo(
                    $_FILES[$field]['name'],
                    PATHINFO_EXTENSION
                );


            $fileName =
                time() .
                "_" .
                $number .
                "_" .
                uniqid() .
                "." .
                $extension;


            move_uploaded_file(
                $_FILES[$field]['tmp_name'],
                "images/" . $fileName
            );


            return $fileName;
        }


        return "";
    }


    // =================================================
    // FOUR IMAGES
    // =================================================

    $image1 =
        uploadProductImage(
            "image",
            1,
            true
        );


    $image2 =
        uploadProductImage(
            "image2",
            2
        );


    $image3 =
        uploadProductImage(
            "image3",
            3
        );


    $image4 =
        uploadProductImage(
            "image4",
            4
        );


    // =================================================
    // INSERT PRODUCT
    // =================================================

    $insert = mysqli_prepare(
        $conn,

        "INSERT INTO products
        (
            name,
            price,
            stock,
            image,
            image2,
            image3,
            image4,
            description,
            category
        )

        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?
        )"
    );


    mysqli_stmt_bind_param(
        $insert,
        "sdissssss",
        $name,
        $price,
        $stock,
        $image1,
        $image2,
        $image3,
        $image4,
        $description,
        $category
    );


    if (mysqli_stmt_execute($insert)) {

        mysqli_stmt_close($insert);

        header(
            "Location: manage-products.php"
        );

        exit();

    } else {

        echo
            "Insert Error: " .
            mysqli_error($conn);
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
Manage Products - Indian Saree Shop
</title>


<link
    rel="stylesheet"
    href="include/header.css"
>


<link
    rel="stylesheet"
    href="CSS/manage-products.css?v=30"
>


</head>


<body>


<?php include "include/header.php"; ?>


<main class="page-wrapper">


<div class="container">


<!-- =====================================================
     TITLE
===================================================== -->

<div class="page-title">

<h1>
Manage Products
</h1>

<p>
Add, edit and delete saree products
</p>

</div>


<!-- =====================================================
     PRODUCT FORM
===================================================== -->

<div class="product-form-card">


<h2>

<?php

echo $edit_product
    ? "Edit Product"
    : "Add New Product";

?>

</h2>


<form
    method="POST"
    enctype="multipart/form-data"
>


<?php if ($edit_product) { ?>

<input
    type="hidden"
    name="id"
    value="<?php
    echo (int)$edit_product['id'];
    ?>"
>


<input
    type="hidden"
    name="old_image1"
    value="<?php
    echo htmlspecialchars(
        $edit_product['image'] ?? ''
    );
    ?>"
>


<input
    type="hidden"
    name="old_image2"
    value="<?php
    echo htmlspecialchars(
        $edit_product['image2'] ?? ''
    );
    ?>"
>


<input
    type="hidden"
    name="old_image3"
    value="<?php
    echo htmlspecialchars(
        $edit_product['image3'] ?? ''
    );
    ?>"
>


<input
    type="hidden"
    name="old_image4"
    value="<?php
    echo htmlspecialchars(
        $edit_product['image4'] ?? ''
    );
    ?>"
>

<?php } ?>


<!-- NAME -->

<div class="form-group">

<label>
Product Name
</label>

<input
    type="text"
    name="name"
    placeholder="Enter Product Name"
    value="<?php

    echo htmlspecialchars(
        $edit_product['name'] ?? ''
    );

    ?>"
    required
>

</div>


<!-- PRICE -->

<div class="form-group">

<label>
Price
</label>

<input
    type="number"
    name="price"
    min="0"
    step="0.01"
    placeholder="Enter Price"
    value="<?php

    echo htmlspecialchars(
        $edit_product['price'] ?? ''
    );

    ?>"
    required
>

</div>


<!-- STOCK -->

<div class="form-group">

<label>
Stock
</label>

<input
    type="number"
    name="stock"
    min="0"
    placeholder="Enter Stock"
    value="<?php

    echo htmlspecialchars(
        $edit_product['stock'] ?? ''
    );

    ?>"
    required
>

</div>


<!-- CATEGORY -->

<!-- CATEGORY -->

<div class="form-group">

<label>
Category
</label>

<select
    name="category"
    required
>

<option value="">
Select Category
</option>


<option
    value="Paithani Saree"
    <?php
    echo (
        ($edit_product['category'] ?? '')
        === 'Paithani Saree'
    )
    ? 'selected'
    : '';
    ?>
>
Paithani Saree
</option>


<option
    value="Wedding Saree"
    <?php
    echo (
        ($edit_product['category'] ?? '')
        === 'Wedding Saree'
    )
    ? 'selected'
    : '';
    ?>
>
Wedding Saree
</option>


<option
    value="Cotton Saree"
    <?php
    echo (
        ($edit_product['category'] ?? '')
        === 'Cotton Saree'
    )
    ? 'selected'
    : '';
    ?>
>
Cotton Saree
</option>


<option
    value="Net Saree"
    <?php
    echo (
        ($edit_product['category'] ?? '')
        === 'Net Saree'
    )
    ? 'selected'
    : '';
    ?>
>
Net Saree
</option>


<option
    value="Bollywood Saree"
    <?php
    echo (
        ($edit_product['category'] ?? '')
        === 'Bollywood Saree'
    )
    ? 'selected'
    : '';
    ?>
>
Bollywood Saree
</option>


<option
    value="Silk Saree"
    <?php
    echo (
        ($edit_product['category'] ?? '')
        === 'Silk Saree'
    )
    ? 'selected'
    : '';
    ?>
>
Silk Saree
</option>


</select>

</div>


<!-- =====================================================
     IMAGE 1
===================================================== -->

<div class="form-group">

<label>
Product Image 1
</label>

<input
    type="file"
    name="image"
    accept="image/*"
    <?php
    echo $edit_product
        ? ''
        : 'required';
    ?>
>


<?php

if (
    $edit_product &&
    !empty($edit_product['image'])
) {

?>

<img
    class="preview-image"
    src="images/<?php
    echo htmlspecialchars(
        $edit_product['image']
    );
    ?>"
>

<?php } ?>

</div>


<!-- IMAGE 2 -->

<div class="form-group">

<label>
Product Image 2
</label>

<input
    type="file"
    name="image2"
    accept="image/*"
>


<?php

if (
    $edit_product &&
    !empty($edit_product['image2'])
) {

?>

<img
    class="preview-image"
    src="images/<?php
    echo htmlspecialchars(
        $edit_product['image2']
    );
    ?>"
>

<?php } ?>

</div>


<!-- IMAGE 3 -->

<div class="form-group">

<label>
Product Image 3
</label>

<input
    type="file"
    name="image3"
    accept="image/*"
>


<?php

if (
    $edit_product &&
    !empty($edit_product['image3'])
) {

?>

<img
    class="preview-image"
    src="images/<?php
    echo htmlspecialchars(
        $edit_product['image3']
    );
    ?>"
>

<?php } ?>

</div>


<!-- IMAGE 4 -->

<div class="form-group">

<label>
Product Image 4
</label>

<input
    type="file"
    name="image4"
    accept="image/*"
>


<?php

if (
    $edit_product &&
    !empty($edit_product['image4'])
) {

?>

<img
    class="preview-image"
    src="images/<?php
    echo htmlspecialchars(
        $edit_product['image4']
    );
    ?>"
>

<?php } ?>

</div>


<!-- BUTTONS -->

<div class="form-buttons">


<?php if ($edit_product) { ?>

<button
    type="submit"
    name="update"
    class="update-btn"
>
Update Product
</button>


<a
    href="manage-products.php"
    class="cancel-btn"
>
Cancel
</a>


<?php } else { ?>

<button
    type="submit"
    name="add"
    class="add-btn"
>
Add Product
</button>

<?php } ?>


</div>


</form>

</div>


<!-- =====================================================
     PRODUCTS TABLE
===================================================== -->

<div class="products-card">


<div class="products-heading">

<h2>
All Products
</h2>

</div>


<div class="table-wrapper">

<table>

<thead>

<tr>

<th>ID</th>

<th>Name</th>

<th>Images</th>

<th>Price</th>

<th>Stock</th>

<th>Category</th>

<th>Description</th>

<th>Action</th>

</tr>

</thead>


<tbody>


<?php

$result = mysqli_query(
    $conn,
    "SELECT *
     FROM products
     ORDER BY id DESC"
);


if (
    $result &&
    mysqli_num_rows($result) > 0
) {

while (
    $row =
    mysqli_fetch_assoc($result)
) {

?>


<tr>


<td>
<?php
echo (int)$row['id'];
?>
</td>


<td>

<strong>

<?php

echo htmlspecialchars(
    $row['name']
);

?>

</strong>

</td>


<!-- =================================================
     ALL 4 IMAGES
================================================= -->

<td>

<div class="table-images">


<?php

$images = [

    $row['image'] ?? '',
    $row['image2'] ?? '',
    $row['image3'] ?? '',
    $row['image4'] ?? ''

];


foreach ($images as $img) {

if (!empty($img)) {

?>

<img
    src="images/<?php
    echo htmlspecialchars($img);
    ?>"
    class="table-product-image"
>

<?php

}

}

?>

</div>

</td>


<td class="price">

₹<?php

echo number_format(
    (float)$row['price'],
    2
);

?>

</td>


<td>

<span class="stock-badge">

<?php

echo (int)$row['stock'];

?>

</span>

</td>


<td>

<span class="category-badge">

<?php

echo htmlspecialchars(
    $row['category']
);

?>

</span>

</td>


<td class="description">

<?php

echo nl2br(
    htmlspecialchars(
        $row['description'] ?? ''
    )
);

?>

</td>


<td>

<div class="action-buttons">


<a
    href="manage-products.php?edit=<?php
    echo (int)$row['id'];
    ?>"
    class="edit-btn"
>
Edit
</a>


<a
    href="manage-products.php?delete=<?php
    echo (int)$row['id'];
    ?>"
    class="delete-btn"

    onclick="
    return confirm(
        'Are you sure you want to delete this product?'
    );
    "
>
Delete
</a>


</div>

</td>


</tr>


<?php

}

} else {

?>


<tr>

<td
    colspan="8"
    class="no-products"
>
No products found.
</td>

</tr>


<?php

}

?>


</tbody>

</table>

</div>

</div>


</div>

</main>


<footer class="site-footer">

<p>
© 2026 Indian Saree Shop | All Rights Reserved.
</p>

</footer>


</body>

</html>