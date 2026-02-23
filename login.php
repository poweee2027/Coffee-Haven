<?php

session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/index.css?v=<?php echo time(); ?>">
  <link rel="icon" type="image/png" sizes="192x192" href="css/images/lastnalang.png">
  <title>Coffee Haven | Login</title>
</head>
<body>
  <div class="bakgrawn">
  <div class="container">
    <div class="left">
      <img alt="Coffee Shop Logo" src="css/images/lastnalang.png" class="logo"/>
      <h1>Coffee Haven</h1>
      <p>Your daily dose of warmth and flavor, brewed to perfection.</p>
    </div>
    <div class="right">
      <form action="authenticate.php" method="post">
        <input type="text" name="username" placeholder="Enter Username">
        <input type="password" name="password" placeholder="Enter Password" >
        <?php

if (isset($_SESSION['error_message'])) {
            echo '<div class="error-container"><span class="error-message">' . $_SESSION['error_message'] . '</span></div>';
            unset($_SESSION['error_message']);
        }
        ?>
        <button name="login" class="login-btn">Login</button>
        <button type="button" class="create-account-btn" onclick="window.location.href='register.php';">Create account</button>


      </form>
    </div>
  </div>
  </div>
</body>
</html>
