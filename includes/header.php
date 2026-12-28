<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $title; ?> | Sanabel Bakery</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- Header -->
  <header id="site-header">
    <img src="images/logo.svg" alt="Logo" width="50">
    <span class="logo">Sanabel Bakery</span>
    <nav>
      <a href="index.php">Home</a>
      <a href="products.php">Products</a>
      <a href="contact.php">Contact Us</a>
      <a href="my-orders.php">My Orders</a>
      <a href="cart.php">Cart (<?php echo array_sum($_SESSION["cart"] ?? []); ?>)</a>
      <?php if (isset($_SESSION["user_id"])) { ?>
        <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION["name"]); ?>)</a>
      <?php } else { ?>
        <a href="login.php">Login</a>
      <?php } ?>
    </nav>
  </header>

  <!-- Page content -->
  <main>
