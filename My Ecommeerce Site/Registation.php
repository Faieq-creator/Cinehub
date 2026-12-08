<?php include "control/registration_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manager Registration</title>
  <link rel="stylesheet" href="css/Manager.css">
</head>
<body>
  <header id="header">
    <div class="logo">My Ecomerce Site</div>
    <p class="tagline">Phones, Headphones &amp; Accessories</p>
  </header>
  <nav class="navbar"><ul><li><a href="index.html">Home</a></li><li><a href="admin.html">Login</a></li><li><a href="Customer.html">Customer</a></li><li><a href="Seller_Registration.html">Seller</a></li><li><a href="Manager.php" class="active">Manager</a></li><li><a href="adminregistration.html">Admin</a></li></ul></nav>
  <main class="form-container" id="manager-box">
    <h1>Manager Registration</h1>

    <?php if ($done) echo "<p style='color:green'>Registration successful!</p>"; ?>
    <?php if ($error) echo "<p style='color:red'>" . htmlspecialchars($error) . "</p>"; ?>

    <form action="Registation.php" method="post">
      <div class="form-group">
        <label for="fullname">Full Name:</label>
        <input type="text" id="fullname" name="fullname">
      </div>
      <div class="form-group">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username">
      </div>
      <div class="form-group">
        <label for="email">Email:</label>
        <input type="text" id="email" name="email">
      </div>
      <div class="form-group">
        <label for="companyname">Company Name:</label>
        <input type="text" id="companyname" name="companyname">
      </div>
      <div class="form-group">
        <label for="phone">Phone Number:</label>
        <input type="text" id="phone" name="phone">
      </div>
      <div class="form-group">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password">
      </div>
      <div class="form-group">
        <label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password">
      </div>
      <div class="btn-row">
        <button type="submit" class="btn btn-primary">Register</button>
        <button type="reset" class="btn btn-secondary">Clear</button>
      </div>
    </form>
  </main>
  <footer id="footer">&copy; 2026 My Ecommerce Site. All rights reserved.</footer>
  <a href="#header" class="back-top">&uarr;</a>
  <script src="js/manager.js"></script>
</body>
</html>
