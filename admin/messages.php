<?php
include "../includes/db.php";
include "../includes/admin-check.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Messages | Sanabel Bakery</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

  <!-- Header -->
  <header id="site-header">
    <img src="../images/logo.svg" alt="Logo" width="50">
    <span class="logo">Sanabel Admin</span>
    <nav>
      <a href="products.php">Products</a>
      <a href="orders.php">Orders</a>
      <a href="messages.php">Messages</a>
      <a href="../logout.php">Logout</a>
    </nav>
  </header>

  <!-- Page content -->
  <main>
    <h1>Messages</h1>

    <div class="table-box">
      <table>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Message</th>
          <th>Date</th>
        </tr>
        <tr>
          <td>Sara Ali</td>
          <td>sara@example.com</td>
          <td>Can I order a birthday cake for Friday?</td>
          <td>27/12/2026</td>
        </tr>
        <tr>
          <td>Omar Hasan</td>
          <td>omar@example.com</td>
          <td>Do you make bread without sugar?</td>
          <td>20/12/2026</td>
        </tr>
      </table>
    </div>
  </main>

  <!-- Footer -->
  <footer id="site-footer">
    <p>Sanabel Bakery - Admin area</p>
  </footer>

</body>
</html>
