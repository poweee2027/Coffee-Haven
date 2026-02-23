<?php
include('../database/connection.php');

if(isset($_POST['add_prod'])){
  $prod_name = $_POST['prod_name'];
  $cat_name = $_POST['cat_name'];
  $price = $_POST['price'];

  // Accessing the coffee image file
  $coffee_image = $_FILES['coffee_image'];

  // Corrected file reference
  $temp_image = $coffee_image['tmp_name'];
  $image_name = $coffee_image['name'];

  $select_query = "SELECT * FROM `coffees` WHERE coffee = '$prod_name'";
  $result_select = mysqli_query($conn, $select_query);
  $number = mysqli_num_rows($result_select);

  if ($number > 0) {
    echo "<script>alert('Product already exists.');</script>";
  } else {
    // Move uploaded file to the desired directory
    $upload_dir = "../css/images/";
    $target_path = $upload_dir . basename($image_name);
    if (move_uploaded_file($temp_image, $target_path)) {
        $insert_query = "INSERT INTO `coffees` (coffee, category, price , coffee_image)
                         VALUES ('$prod_name', '$cat_name', '$price' , '$image_name')";
        $result = mysqli_query($conn, $insert_query);

        if ($result) {
            echo "<script>alert('Product has been inserted successfully.');</script>";
        } else {
            echo "<script>alert('Error inserting product.');</script>";
        }
    } else {
        echo "<script>alert('Error uploading image.');</script>";
    }
  }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Product</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background-color: #f3f4f6;
      color: #333;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      max-width: 500px;
      padding: 20px;
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    h1 {
      text-align: center;
      color: #283618;
      margin-bottom: 20px;
      font-size: 24px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    form input[type="text"],
    form input[type="number"],
    form input[type="file"] {
      width: 100%;
      padding: 12px;
      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-sizing: border-box;
      transition: border-color 0.3s;
    }

    form input[type="text"]:focus,
    form input[type="number"]:focus,
    form input[type="file"]:focus {
      border-color: #4caf50;
      outline: none;
    }

    form input[type="submit"] {
      padding: 12px;
      font-size: 18px;
      font-weight: bold;
      color: #fff;
      background-color: #283618;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      margin: 0 auto;
      display: block;
      text-align: center;
    }

    form input[type="submit"]:hover {
      background-color: #45a049;
    }

    .form-group {
      position: relative;
    }

    .form-group i {
      position: absolute;
      left: 10px;
      top: 50%;
      transform: translateY(-50%);
      color: #888;
    }

    .form-group input {
      padding-left: 40px;
    }

    @media (max-width: 768px) {
      .container {
        margin: 15px;
        padding: 15px;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <h1>Add New Product</h1>
  <form action="" method="post" enctype="multipart/form-data">
    <div class="form-group">
      <i class="fa fa-coffee"></i>
      <input type="text" name="prod_name" placeholder="Product Name" required>
    </div>

    <div class="form-group">
      <i class="fa fa-tags"></i>
      <input type="text" name="cat_name" placeholder="Category" required>
    </div>

    <div class="form-group">
      <i class="fa fa-dollar-sign"></i>
      <input type="number" name="price" placeholder="Price" required>
    </div>

    <div class="form-group">
      <i class="fa fa-image"></i>
      <input type="file" name="coffee_image" required>
    </div>

    <input type="submit" name="add_prod" value="Add Product">
  </form>
</div>

</body>
</html>