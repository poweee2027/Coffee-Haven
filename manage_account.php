<?php
session_start();
include('database/connection.php');

// Check if the user is logged in and has the role of 'client'
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'client') {
    header("Location: login.php");
    exit();
}

// get user data from the database
$username = $_SESSION['username'];
$sql = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $user_data = mysqli_fetch_assoc($result);
    $email = $user_data['email'];
    $password = $user_data['password'];
} else {
    echo "User not found.";
    exit();
}

// Update account information
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update'])) {
        $new_username = !empty($_POST['username']) ? $_POST['username'] : $username;
        $new_email = !empty($_POST['email']) ? $_POST['email'] : $email;
        $new_password = !empty($_POST['password']) ? $_POST['password'] : $password;

        // Check if the username already exists (if it's being changed)
        if ($new_username != $username) {
            $check_sql = "SELECT * FROM users WHERE username = '$new_username' AND username != '$username'";
            $check_result = mysqli_query($conn, $check_sql);

            if (mysqli_num_rows($check_result) > 0) {
                echo "<script>alert('Username already taken. Please choose another one.');</script>";
            } else {
                // Update the user data in the database
                $update_sql = "UPDATE users SET username = '$new_username', email = '$new_email', password = '$new_password' WHERE username = '$username'";
                if (mysqli_query($conn, $update_sql)) {
                    $_SESSION['username'] = $new_username;
                    echo "<script>alert('Account updated successfully!');</script>";
                } else {
                    echo "Error updating account: " . mysqli_error($conn);
                }
            }
        }
    }

    // Handle account deletion
    if (isset($_POST['delete'])) {
        $delete_sql = "DELETE FROM users WHERE username = '$username'";
        if (mysqli_query($conn, $delete_sql)) {
            session_destroy();
            echo "<script>alert('Account deleted successfully!'); window.location.href = 'login.php';</script>";
            exit();
        } else {
            echo "Error deleting account: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/manage_account.css?v=<?php echo time(); ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="css/images/lastnalang.png">
    <title>Update Account</title>
</head>
<body>

<div class="container-wrapper">
    <div class="container">
        <h2>Update User Account</h2>
        <form action="" method="post">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" placeholder="Enter New Username">

            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="Enter New Email">

            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Enter New Password">

            <input type="submit" value="Update Account" name="update">
            <input type="submit" value="Delete Account" name="delete" onclick="return confirm('Are you sure you want to delete your account? This action cannot be undone.');">
        </form>
        <div class="back">
            <a href="home.php" class="button">Back to Menu</a>
        </div>
    </div>
</div>

<div class="addeddesign">
    <a href="home.php">
    <img alt="Coffee Shop Logo" src="css/images/lastnalang.png" class="logo"/></a>
    <h2>COFFEE HAVEN </h2>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        <?php if (isset($_SESSION[''])): ?>
            Swal.fire({
                icon: 'success',
                title: 'Username Updated Successfully',
                text: 'Your username has been updated!',
                confirmButtonText: 'OK'
            });
            <?php unset($_SESSION['']);?>
        <?php endif; ?>
    });
</script>
</body>
</html>
