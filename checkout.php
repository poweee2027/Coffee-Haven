<?php
session_start();
include('database/connection.php');

// Check if the user is logged in and has the role of 'client'
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'client') {
    header("Location: login.php");
    exit;
}

// Check if the cart is empty
if (empty($_SESSION['cart'])) {
    header("Location: home.php"); // Redirect if the cart is empty
    exit;
}

// Handle cart actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $coffee_id = $_GET['id'];

    if ($_GET['action'] === 'add') {
        if (isset($_SESSION['cart'][$coffee_id])) {
            $_SESSION['cart'][$coffee_id]['quantity']++;
        } else {

            $query = "SELECT coffee, price FROM coffees WHERE coffee_id = '$coffee_id'";
            $result = mysqli_query($conn, $query);
            if ($row = mysqli_fetch_assoc($result)) {
                $_SESSION['cart'][$coffee_id] = [
                    'product_name' => $row['coffee'],
                    'product_price' => $row['price'],
                    'quantity' => 1,
                ];
            }
        }
    } elseif ($_GET['action'] === 'subtract' && isset($_SESSION['cart'][$coffee_id])) {
        $_SESSION['cart'][$coffee_id]['quantity']--;
        if ($_SESSION['cart'][$coffee_id]['quantity'] <= 0) {
            unset($_SESSION['cart'][$coffee_id]);
        }
    } elseif ($_GET['action'] === 'remove' && isset($_SESSION['cart'][$coffee_id])) {
        unset($_SESSION['cart'][$coffee_id]);
    }

    header("Location: checkout.php");
    exit;
}


// Handle placing the order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $username = $_SESSION['username'];
    $cart = $_SESSION['cart'];

    $order_list = [];
    $total_price = 0;

    foreach ($cart as $id => $item) {
        $order_list[] = $item['quantity'] . "x " . $item['product_name'];
        $total_price += $item['quantity'] * $item['product_price'];
    }

    $order_list_str = implode(", ", $order_list);
    $total_quantity = array_sum(array_column($cart, 'quantity'));
    $order_date = date('Y-m-d H:i:s');

    $order_query = "INSERT INTO orders (username, order_list, quantity, total_price, order_date, status)
                    VALUES ('$username', '" . mysqli_real_escape_string($conn, $order_list_str) . "',
                    '$total_quantity', '$total_price', '$order_date', 'pending')";

    // Check if the query was successful
    if (mysqli_query($conn, $order_query)) {
        // Retrieve the order_id of the last inserted order
        $order_id = mysqli_insert_id($conn);

        // Set order details in the session, including the order_id
        $_SESSION['order_details'] = [
            'order_id' => $order_id,
            'total_price' => $total_price,
            'total_quantity' => $total_quantity,
            'items' => $cart,
        ];

        echo "<pre>";
        print_r($_SESSION['order_details']);
        echo "</pre>";

        // Update the stock of each coffee in the database
        foreach ($cart as $coffee_id => $item) {
            $quantity_ordered = $item['quantity'];

            // Update stock based on the quantity ordered
            $update_stock_query = "UPDATE coffees SET quantity = quantity - $quantity_ordered WHERE coffee_id = '$coffee_id'";

            if (mysqli_query($conn, $update_stock_query)) {
                // Stock updated successfully
                echo "Stock updated for coffee ID $coffee_id.<br>";
            } else {
                // Error handling if stock update fails
                echo "Error updating stock for coffee ID $coffee_id: " . mysqli_error($conn) . "<br>";
            }
        }
        // Clear the cart
        $_SESSION['cart'] = [];

        // Redirect to payment page
        header("Location: payment.php");
        exit;
    } else {
        // Error handling for query failure
        echo "Error: " . mysqli_error($conn);
    }
}

$coffee_id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['coffee_id']) ? $_POST['coffee_id'] : null);

if ($coffee_id !== null) {
    $check_stock_query = "SELECT quantity FROM coffees WHERE coffee_id = '$coffee_id'";
    $check_result = mysqli_query($conn, $check_stock_query);

    if ($check_row = mysqli_fetch_assoc($check_result)) {
        if ($check_row['quantity'] >= $quantity_ordered) {
            $update_stock_query = "UPDATE coffees SET quantity = quantity - $quantity_ordered WHERE coffee_id = '$coffee_id'";
            mysqli_query($conn, $update_stock_query);
        } else {
            echo "Not enough stock for coffee ID $coffee_id.<br>";
        }
    }
}

if (isset($_POST['add_more'])) {
    header("Location: home.php");
    exit;
}
if (isset($_POST['return'])) {
    header("Location: home.php");
    exit;
}

if (isset($_SESSION['error_message'])): ?>
    <div class="error-message">
        <?php
            echo htmlspecialchars($_SESSION['error_message']);
            unset($_SESSION['error_message']);
        ?>
    </div>
<?php endif;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/checkout.css?v=<?php echo time(); ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="css/images/lastnalang.png">
    <title>Checkout - Coffee Haven</title>
</head>
<body>
<header class="header">
    <div class="header-left">
        <a href="">
            <img alt="Coffee Shop Logo" src="css/images/lastnalang.png" class="logo" />
        </a>
        <h3 class="tixt">COFFEE HAVEN</h3>
    </div>
</header>

<section>
    <h1>Your Order</h1>
    <div class="order-summary">
        <?php
        $total_price = 0;
        $total_quantity = 0;

        foreach ($_SESSION['cart'] as $id => $item) {
            echo "<p>
                    " . htmlspecialchars($item['product_name']) . "
                    <a href='?action=subtract&id=$id' class='btn'>-</a>
                    {$item['quantity']} x
                    <a href='?action=add&id=$id' class='btn'>+</a>
                    <a href='?action=remove&id=$id' class='btn'>Remove</a>
                </p>";
            $total_price += $item['quantity'] * $item['product_price'];
            $total_quantity += $item['quantity'];
        }
        ?>
        <hr>
        <h2>Total Quantity: <?php echo $total_quantity; ?></h2>
        <h2>Total Price: ₱<?php echo number_format($total_price, 2); ?></h2>
        <form method="post">
            <button type="submit" name="place_order" class="place-order-button">Place Order</button>
            <button type="submit" name="return" class="cancel-order-button">Return</button>
        </form>
    </div>
</section>

</body>
</html>

