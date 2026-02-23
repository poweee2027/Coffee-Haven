<?php
session_start();
include('database/connection.php');

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'client') {
    header("Location: login.php");
    exit;
}

// Check if order details exist
if (!isset($_SESSION['order_details'])) {
    header("Location: checkout.php");
    exit;
}

// Retrieve order details
$order_details = $_SESSION['order_details'];
$total_price = $order_details['total_price'];
$total_quantity = $order_details['total_quantity'];
$items = $order_details['items'];
$order_id = $order_details['order_id'];

// Check if the form is submitted
if (isset($_POST['confirm_payment'])) {
    $delivery_address = $_POST['delivery_address'] ?? '';

    $delivery_address = mysqli_real_escape_string($conn, $delivery_address);

    // Prepare the SQL query to update the delivery address for the specific order_id
    $query = "UPDATE orders SET delivery_address = ? WHERE order_id = ?";

    if ($stmt = mysqli_prepare($conn, $query)) {
        mysqli_stmt_bind_param($stmt, 'si', $delivery_address, $order_id);

        // Execute the query
        if (mysqli_stmt_execute($stmt)) {
            header("Location: confirmation.php");
            exit;
        } else {
            // Handle error
            echo "Error updating delivery address: " . mysqli_error($conn);
        }

        // Close the prepared statement
        mysqli_stmt_close($stmt);
    } else {
        echo "Error preparing statement: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/payment.css?v=<?php echo time(); ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="css/images/lastnalang.png">
    <title>Payment - Coffee Haven</title>
</head>
<body>
<header class="header">
    <div class="header-left">
        <a href="home.php">
            <img alt="Coffee Shop Logo" src="css/images/lastnalang.png" class="logo" />
        </a>
        <h3 class="tixt">COFFEE HAVEN</h3>
    </div>
</header>

<section>
    <h1>Confirm Your Payment</h1>
    <div class="payment-summary">
        <h2>Order Details</h2>
        <ul>
        <?php foreach ($items as $id => $item): ?>
            <li>
                <?php echo htmlspecialchars($item['product_name']); ?> -
                <?php echo $item['quantity']; ?> x ₱<?php echo number_format($item['product_price'], 2); ?>
            </li>
        <?php endforeach; ?>
        </ul>
        <hr>
        <h2>Total Quantity: <?php echo $total_quantity; ?></h2>
        <h2>Total Price: ₱<?php echo number_format($total_price, 2); ?></h2>
    </div>

    <form method="post" action="process_payment.php">
        <label for="delivery_address">Delivery Address:</label>
        <input type="text" id="delivery_address" name="delivery_address" placeholder="Enter Delivery Address" required>

        <button type="submit" name="confirm_payment" class="confirm-payment-button">Confirm Payment</button>
        <br>
        <button type="button" class="cancel-payment-button" onclick="window.location.href='checkout.php';">Return</button>
    </form>
</section>

</body>
</html>
