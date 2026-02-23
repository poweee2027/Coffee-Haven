<?php
session_start();
include('database/connection.php');

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'client') {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// get purchase history from the database
$query = "SELECT * FROM orders WHERE username = '$username' ORDER BY order_date DESC";
$result = mysqli_query($conn, $query);

// get total amount spent by the user
$total_spent_query = "SELECT SUM(total_price) AS total_spent FROM orders WHERE username = '$username'";
$total_spent_result = mysqli_query($conn, $total_spent_query);
$total_spent_row = mysqli_fetch_assoc($total_spent_result);
$total_spent = $total_spent_row['total_spent'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase History</title>
    <link rel="stylesheet" href="css/purchase_history.css?v=<?php echo time(); ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="css/images/lastnalang.png">
</head>
<body>
<header class="header">
    <div class="header-left">
        <a href="home.php">
            <img alt="Coffee Shop Logo" src="css/images/lastnalang.png" class="logo"/>
        </a>
        <h3 class="tixt">COFFEE HAVEN</h3>
    </div>
</header>

<main>
    <h1 class="title">Purchase History</h1>

    <!-- Display the total amount spent -->
    <div class="total-spent">
        <p><strong>Total Amount Spent: ₱<?php echo number_format($total_spent, 2); ?></strong></p>
    </div>

    <div class="purchase-history">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Order Date</th>
                        <th>Order List</th>
                        <th>Quantity</th>
                        <th>Total Price</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['order_date']); ?></td>
                            <td><?php echo htmlspecialchars($row['order_list']); ?></td>
                            <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                            <td>₱<?php echo htmlspecialchars($row['total_price']); ?></td>
                            <td><?php echo htmlspecialchars(ucfirst($row['status'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-orders">You have no purchase history yet.</p>
        <?php endif; ?>
    </div>
</main>
<div class="back">
    <a href="home.php" class="button">Back to Menu</a>
</div>
</body>
</html>
