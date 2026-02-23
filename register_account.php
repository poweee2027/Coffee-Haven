<?php
session_start();
include('database/connection.php');

// Initialize error variables
$usernameError = $emailError = "";

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate username
    if (empty($_POST['username'])) {
        $usernameError = "Username is required.";
    } else {
        $username = $_POST['username'];
        // Check if the username already exists
        $sql = "SELECT * FROM users WHERE username = '$username'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $usernameError = "Username already taken.";
        }
    }

    // Validate email
    if (empty($_POST['email'])) {
        $emailError = "Email is required.";
    } else {
        $email = $_POST['email'];
        // Check if the email already exists
        $sql = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $emailError = "Email already exists.";
        }
    }

    // If there are no errors, proceed with registration
    if (empty($usernameError) && empty($emailError)) {
        $password = $_POST['password'];
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        // Insert new user into the database
        $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')";
        if (mysqli_query($conn, $sql)) {
            header("Location: login.php")
            ;
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>
