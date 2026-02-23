<?php
session_start();
include('database/connection.php');

// Ensure the user is logged in
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'client') {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Pagination setup
$records_per_page = 1;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $records_per_page;

// get pending orders for the logged-in user with limit and offset
$query = "SELECT * FROM orders WHERE username = '$username' AND status = 'pending' LIMIT $records_per_page OFFSET $offset";
$result = mysqli_query($conn, $query);

// Get the total number of pending orders for the user
$total_orders_query = "SELECT COUNT(*) AS total FROM orders WHERE username = '$username' AND status = 'pending'";
$total_orders_result = mysqli_query($conn, $total_orders_query);
$total_orders_row = mysqli_fetch_assoc($total_orders_result);
$total_orders = $total_orders_row['total'];

// Calculate total pages
$total_pages = ceil($total_orders / $records_per_page);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order'])) {
    $order_id = $_POST['order_id'];

    // Update the order status to 'cancelled'
    $cancel_query = "UPDATE orders SET status = 'cancelled' WHERE order_id = '$order_id' AND status = 'pending'";
    if (mysqli_query($conn, $cancel_query)) {
        echo "<script>alert('Order canceled successfully.');</script>";
        header("Location: home.php?page=$page");
        exit();
    } else {
        echo "<script>alert('Error canceling order.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/cancel_order.css?v=<?php echo time(); ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="css/images/lastnalang.png">
    <title>Cancel Order</title>
    <script>
        // Confirm before submitting the cancel order form
        function confirmCancel(event) {
            if (!confirm("Are you sure you want to cancel this order?")) {
                event.preventDefault();
            }
        }
    </script>
</head>
<body>

    <div class="bakgrawn">
    <section>
        <h1>Your Pending Orders</h1>
        <?php
        // Check if user has any pending orders
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $order_id = $row['order_id'];
                $order_list = $row['order_list'];
                $status = $row['status'];

                echo "<div class='order-item'>";
                echo "<p><strong>Order List: </strong>$order_list</p>";
                echo "<p><strong>Status: </strong>$status</p>";

                // Show cancel button for pending orders
                if ($status == 'pending') {
                    echo "
                        <form method='post' action='' onsubmit='confirmCancel(event)'>
                            <input type='hidden' name='order_id' value='$order_id'>
                            <div class='cancel-button-container'>
                                <button type='submit' name='cancel_order' class='cancel-button'>Cancel Order</button>
                            </div>
                        </form>
                    ";
                }
                echo "</div>";
            }
        } else {
            echo "<p>You have no pending orders.</p>";
        }
        ?>
        <div class="pagination">

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?page=<?php echo $i; ?>" class="<?php echo $i == $page ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php if ($i < $total_pages): ?>
                |
        <?php endif; ?>
        <?php endfor; ?>


        </div>
        <div class="return-button-container">
            <a href="home.php" class="return-button">Return</a>
        </div>
    </section>
    </div>
</body>
</html>