<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <link rel="stylesheet" href="css/confirmation.css?v=<?php echo time(); ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="css/images/lastnalang.png">
    </head>
<body>
    <div class="container">
        <div class="content">
            <img alt="Coffee Shop Logo" src="css/images/lastnalang.png" class="logo"/>
            <h1>Thank you for your order!</h1><br>
            <a class="back" href="home.php">Back to Menu</a>
        </div>
    </div>
</body>
</html>
