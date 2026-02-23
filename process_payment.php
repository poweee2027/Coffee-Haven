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

    // Update the user's delivery address in the database
    $username = $_SESSION['username'];
    $query = "UPDATE orders SET delivery_address = '$delivery_address' WHERE username = '$username'";

    if (mysqli_query($conn, $query)) {
        header("Location: confirmation.php");
        exit;
    } else {
        // Handle error
        echo "Error updating delivery address: " . mysqli_error($connection);
    }
}
?>
