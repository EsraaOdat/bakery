<?php
include "../includes/db.php";
include "../includes/admin-check.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Orders | Sanabel Bakery</title>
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
    <h1>Orders</h1>

    <div class="table-box">
      <table>
        <tr>
          <th>Order</th>
          <th>Customer</th>
          <th>Phone</th>
          <th>Date</th>
          <th>Total</th>
          <th>Status</th>
        </tr>
        <tr>
          <td>1003</td>
          <td>Sara Ali</td>
          <td>0790000001</td>
          <td>28/12/2026</td>
          <td>19.10 JOD</td>
          <td><select><option selected>Pending</option><option>Confirmed</option><option>Delivered</option><option>Cancelled</option></select></td>
        </tr>
        <tr>
          <td>1002</td>
          <td>Omar Hasan</td>
          <td>0790000002</td>
          <td>15/12/2026</td>
          <td>8.50 JOD</td>
          <td><select><option>Pending</option><option selected>Confirmed</option><option>Delivered</option><option>Cancelled</option></select></td>
        </tr>
        <tr>
          <td>1001</td>
          <td>Lina Saleh</td>
          <td>0790000003</td>
          <td>02/12/2026</td>
          <td>5.25 JOD</td>
          <td><select><option>Pending</option><option>Confirmed</option><option selected>Delivered</option><option>Cancelled</option></select></td>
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
