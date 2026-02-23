<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ./login.php");
    exit;
}

include('../database/connection.php');

// Check if coffee_id is set
if (!isset($_GET['ID']) || empty($_GET['ID'])) {
    echo "Invalid coffee ID.";
    exit;
}

$coffee_id = $_GET['ID'];

// get the product details
$sql = "SELECT coffee, category, quantity, price, coffee_image FROM coffees WHERE coffee_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $coffee_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Product not found.";
    exit;
}

$product = $result->fetch_assoc();

// Initialize error messages
$error_message = "";

// Update the product details if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $coffee = $_POST['coffee'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    // Handle file upload
    $coffee_image = $product['coffee_image'];
    if (isset($_FILES['coffee_image']) && $_FILES['coffee_image']['error'] == UPLOAD_ERR_OK) {
        $target_dir = "../css/images/";
        $target_file = $target_dir . basename($_FILES['coffee_image']['name']);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check the file type
        $allowed_types = ["jpg", "jpeg", "png", "gif"];
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES['coffee_image']['tmp_name'], $target_file)) {
                $coffee_image = basename($_FILES['coffee_image']['name']);
            } else {
                $error_message = "Error uploading the image.";
            }
        } else {
            $error_message = "Invalid file type. Only JPG, JPEG, PNG, and GIF files are allowed.";
        }
    }

    // Check for duplicate coffee name
    $check_name_sql = "SELECT coffee_id FROM coffees WHERE coffee = ? AND coffee_id != ?";
    $check_name_stmt = $conn->prepare($check_name_sql);
    $check_name_stmt->bind_param("si", $coffee, $coffee_id);
    $check_name_stmt->execute();
    $check_name_result = $check_name_stmt->get_result();
    if ($check_name_result->num_rows > 0) {
        $error_message = "The coffee name already exists. Please choose a different name.";
    }

    // Check for duplicate image
    $check_image_sql = "SELECT coffee_id FROM coffees WHERE coffee_image = ? AND coffee_id != ?";
    $check_image_stmt = $conn->prepare($check_image_sql);
    $check_image_stmt->bind_param("si", $coffee_image, $coffee_id);
    $check_image_stmt->execute();
    $check_image_result = $check_image_stmt->get_result();
    if ($check_image_result->num_rows > 0) {
        $error_message = "The coffee image filename already exists. Please rename your image file.";
    }

    // Proceed with the update if no errors
    if (empty($error_message)) {
        $update_sql = "UPDATE coffees SET coffee = ?, category = ?, quantity = ?, price = ?, coffee_image = ? WHERE coffee_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ssidsi", $coffee, $category, $quantity, $price, $coffee_image, $coffee_id);

        if ($update_stmt->execute()) {
            echo "<script>alert('Product updated successfully!'); window.location.href='index.php?view_products=1';</script>";
        } else {
            $error_message = "Error updating product: " . $update_stmt->error;
        }
    }
}

$stmt->close();
$conn->close();
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product</title>
    <style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #f4f4f4;
    background-image: url(../images/bg2.jpg);
    background-size: cover;

}

.bakgrawn {
    background-image: url(../images/bg3.jpg);
    border-radius: 30px;
    box-shadow: 10px 10px 15px 5px rgba(0, 0, 0, 0.3);
    padding: 80px;
  }

.form-container {
    max-width: 400px;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 10px;
    background-color: white;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.form-container input[type="text"],
.form-container input[type="number"],
.form-container input[type="file"] {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 5px;

}

.form-container input[type="submit"] {
    padding: 10px 20px;
    background-color: #283618;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    text-align: center;
}

.form-container input[type="submit"]:hover {
    background-color: #45a049;
}

.error {
    color: red;
    font-size: 0.9em;
    margin-bottom: 10px;
}

h2{
    text-align: center;
}
    </style>
</head>
<body>

    <div class="bakgrawn">
    <div class="form-container">
        <h2>Update Product</h2>
        <?php if (!empty($error_message)): ?>
            <p class="error"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <label for="coffee">Coffee Name:</label>
            <input type="text" id="coffee" name="coffee" value="<?php echo htmlspecialchars($product['coffee']); ?>" required>

            <label for="category">Category:</label>
            <input type="text" id="category" name="category" value="<?php echo htmlspecialchars($product['category']); ?>" required>

            <label for="price">Price:</label>
            <input type="number" id="price" name="price" step="0.01" value="<?php echo htmlspecialchars($product['price']); ?>" required>

            <label for="coffee_image">Coffee Image:</label>
            <input type="file" id="coffee_image" name="coffee_image" >
            <input class="update" type="submit" value="Update Product">
        </form>
    </div>
    </div>
</body>
</html>
