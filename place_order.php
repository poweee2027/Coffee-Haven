<?php
session_start();
include('database/connection.php');

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'client') {
    header("Location: login.php");
    exit();
}

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $username = $_SESSION['username'];
    $order_date = date("Y-m-d H:i:s");

    $stmt = $conn->prepare("SELECT ID FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $user_id = $user['ID'];

    foreach ($_SESSION['cart'] as $item) {
        $stmt = $conn->prepare("INSERT INTO orders (user_id, product_name, quantity, total_price, order_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isids", $user_id, $item['product_name'], $item['quantity'], $item['total_price'], $order_date);
        $stmt->execute();
    }

    $stmt->close();
    $conn->close();

    unset($_SESSION['cart']);

    echo "<p>Order placed successfully!</p>";
    echo "<a href='home.php'>Back to Menu</a>";
} else {
    echo "<p>Your cart is empty!</p>";
}
?>