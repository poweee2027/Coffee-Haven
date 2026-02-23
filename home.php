<?php
session_start();
include('database/connection.php');

// Check if the user is logged in and has the role of 'client'
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'client') {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle individual product addition to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
  $product_name = $_POST['product_name'];
  $product_price = $_POST['product_price'];
  $quantity = isset($_POST['quantity']) && $_POST['quantity'] !== '' ? intval($_POST['quantity']) : 1;

  // Add the product to the session cart
  $_SESSION['cart'][] = [
      'product_name' => $product_name,
      'product_price' => $product_price,
      'quantity' => $quantity,
  ];

  // Redirect to avoid form resubmission on page reload
  header("Location: home.php");
  exit();
}
// Handle cart checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
  $username = $_SESSION['username'];
  $cart = $_SESSION['cart'];

  if (!empty($cart)) {
      $order_list = [];
      $total_price = 0;

      foreach ($cart as $item) {
          $order_list[] = $item['quantity'] . "x " . $item['product_name'];
          $total_price += $item['quantity'] * $item['product_price']; // Calculate total price
      }

      $order_list_str = implode(", ", $order_list);

      // Calculate the total quantity
      $total_quantity = array_sum(array_column($cart, 'quantity'));

      // Insert the order into the database
      $order_query = "INSERT INTO orders (username, order_list, quantity, total_price, status) VALUES
      ('$username', '" . mysqli_real_escape_string($conn, $order_list_str) . "',
      '$total_quantity', '$total_price', 'pending')";
      mysqli_query($conn, $order_query) or die(mysqli_error($conn));

      // Clear the cart session after checkout
      $_SESSION['cart'] = [];

      // Redirect to a confirmation page after placing the order
      header("Location: confirmation.php");
      exit();
  } else {
      echo "<script>alert('Your cart is empty.');</script>";
  }
}

// Search query processing (modified to include both product and category)
$search_query = "";
if (isset($_GET['search'])) {
    $search_term = mysqli_real_escape_string($conn, $_GET['search']);
    if (is_numeric($search_term)) {
        // If the search term is numeric, treat it as a price search
        $search_query = " AND (price = $search_term)";
    } else {
        // Search for product name or category
        $search_query = " AND (coffee LIKE '%$search_term%' OR category LIKE '%$search_term%')";
    }
}
// get categories from the database
$categories_query = "SELECT DISTINCT category FROM coffees";
$categories_result = mysqli_query($conn, $categories_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/home.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="icon" type="image/png" sizes="192x192" href="css/images/lastnalang.png">
    <title>Coffee Shop Menu</title>
</head>
<body>
<header class="header">
    <div class="header-left">
        <a href="">
        <img alt="Coffee Shop Logo" src="css/images/lastnalang.png" class="logo"/></a>
    </div>

    <form method="get" action="home.php">
    <div class="header-center">
            <input type="text" class="search-bar" name="search" placeholder="Search" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <button class="search-button"><i class="fa fa-search"></i></button>
    </div>
    </form>
    <div class="header-right">
    <form method="post" action="checkout.php">
        <button class="cart-button" type="submit">
            <img src="css/images/glow.png" alt="">
            <span class="cart-count">
                <?php
                $total_quantity = 0;
                foreach ($_SESSION['cart'] as $item) {
                    $total_quantity += $item['quantity'];
                }
                echo $total_quantity;
                ?>
            </span>
        </button>
    </form>

    <div class="dropdown">
    <button class="dropbtn">Account <i class="fa fa-caret-down"></i></button>
    <div class="dropdown-content">
        <a href="manage_account.php">Account Settings</a>
        <a href="purchase_history.php">Purchase History</a>
        <a href="cancel_order.php">View Orders</a>
        <a href="logout.php">Log Out</a>
    </div>
</div>
</header>

<section>
<?php
// Loop through each category and display its products
while ($category_row = mysqli_fetch_assoc($categories_result)) {
    $category_name = $category_row['category'];

    // Query to get products under this category
    $products_query = "SELECT * FROM coffees WHERE category = '$category_name' $search_query";
    $products_result = mysqli_query($conn, $products_query);

    // Check if there are any products in this category
    if (mysqli_num_rows($products_result) > 0) {
        echo "<h1 class='section-title'>" . htmlspecialchars($category_name) . "</h1>";
        echo "<div class='char-container' id='" . strtolower(str_replace(' ', '-', $category_name)) . "'>";

        // Display the products under the category
        while ($row = mysqli_fetch_assoc($products_result)) {
            $coffee = htmlspecialchars($row['coffee']);
            $coffee_image = htmlspecialchars($row['coffee_image']);
            $price = htmlspecialchars($row['price']);

            echo "
                <form method='post' class='product-form'>
                    <input type='hidden' name='product_name' value='$coffee'>
                    <input type='hidden' name='product_price' value='$price'>
                    <div class='member'>
                        <img src='./css/images/$coffee_image' alt='$coffee'>
                        <h2>$coffee</h2>
                        <div class='price'>₱$price</div><br>
                        <input list='quantity-options' name='quantity' id='quantity' value='1' placeholder='1' pattern='[1-9][0-9]*' title='Please enter a valid quantity (positive integer)' required>
                        <small id='quantity-error' style='color: red; display: none;'>Invalid quantity. Please enter a positive integer.</small>
                        <br><br>
                        <button type='submit' name='add_to_cart' class='order'>Place Order</button>
                    </div>
                </form>";
        }
        echo "</div>";
    }
}
?>
</section>

<script>
    // Real-time validation for the quantity input
    document.getElementById('quantity').addEventListener('input', function() {
        var quantity = this.value;
        var errorMessage = document.getElementById('quantity-error');

        // Check if the quantity matches the pattern for positive integers
        if (!/^[1-9][0-9]*$/.test(quantity)) {
            errorMessage.style.display = 'block';  // Show error message
        } else {
            errorMessage.style.display = 'none';   // Hide error message if valid
        }
    });
</script>

</body>
</html>