<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/register.css?v=<?php echo time(); ?>">
  <link rel="icon" type="image/png" sizes="192x192" href="css/images/lastnalang.png">
  <title>Register</title>
</head>
<body>
  <div class="bakgrawn">
    <div class="container">
      <div class="left">
        <img alt="Coffee Shop Logo" src="css/images/lastnalang.png" class="logo"/>
        <h1>Coffee Haven</h1>
        <p>Join Coffee Haven and feel the warmth and flavor, brewed to perfection.</p>
      </div>
      <div class="right">
        <form action="register_account.php" method="post" onsubmit="return validatePasswords();">

          <input type="text" name="username" placeholder="Enter Username" required>

          <input type="email" name="email" placeholder="Enter Email" required>

          <div class="password-container">
            <input type="password" id="password" name="password" placeholder="Enter Password" required>
            <label for="show-password">Show</label>
            <input type="checkbox" id="show-password" onclick="togglePasswordVisibility('password');">
          </div>

          <div class="password-container">
            <input type="password" id="confirm-password" name="confirm_password" placeholder="Confirm Password" required>
            <label for="show-confirm-password">Show</label>
            <input type="checkbox" id="show-confirm-password" onclick="togglePasswordVisibility('confirm-password');">
          </div>

          <p id="password-error" class="error" style="display: none;">Passwords don't match.</p>

          <button name="register" class="register-btn">Register</button>
          <button type="button" class="login-btn" onclick="window.location.href='login.php';">Back to Login</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    function validatePasswords() {
      const password = document.getElementById('password').value;
      const confirmPassword = document.getElementById('confirm-password').value;
      const errorElement = document.getElementById('password-error');

      if (password !== confirmPassword) {
        errorElement.style.display = 'block';
        return false;
      } else {
        errorElement.style.display = 'none';
        return true;
      }
    }

    function togglePasswordVisibility(passwordFieldId) {
      const passwordField = document.getElementById(passwordFieldId);
      if (passwordField.type === "password") {
        passwordField.type = "text";
      } else {
        passwordField.type = "password";
      }
    }
  </script>
</body>
</html>
