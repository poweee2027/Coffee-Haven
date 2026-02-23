<?php
  session_start();
  if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin')
  {
    header("Location: ./login.php");
  }

  if (!isset($_GET['coffee_id']) || empty($_GET['coffee_id'])) {
    echo "Invalid coffee ID.";
    exit;
}

  include('../database/connection.php');


  if (isset($_GET['coffee_id'])) {
    $coffee_ID = $_GET['coffee_id'];
    $stmt = $conn->prepare("DELETE FROM coffees WHERE coffee_id = ?");
    $stmt->bind_param("i", $coffee_ID);
    if ($stmt->execute()) {
        header("Location: index.php?view_products");
    } else {
        echo "Error Deleting Coffee: " . $stmt->error;
    }
    $stmt->close();
} else {
    header("Location: index.php?view_products");
}
?>