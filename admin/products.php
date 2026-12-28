<?php
include "../includes/db.php";
include "../includes/admin-check.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Products | Sanabel Bakery</title>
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
    <h1>Products</h1>

    <div class="table-box">
      <table>
        <tr>
          <th>Image</th>
          <th>Name</th>
          <th>Category</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Actions</th>
        </tr>
        <tr>
          <td><img src="../images/braided-bread.jpg" alt="" width="64"></td>
          <td>Braided Bread</td>
          <td>Bread</td>
          <td>1.75 JOD</td>
          <td>12</td>
          <td><a href="#product-form">Edit</a> <a href="products.php">Delete</a></td>
        </tr>
        <tr>
          <td><img src="../images/seeded-rolls.jpg" alt="" width="64"></td>
          <td>Seeded Rolls</td>
          <td>Bread</td>
          <td>1.50 JOD</td>
          <td>20</td>
          <td><a href="#product-form">Edit</a> <a href="products.php">Delete</a></td>
        </tr>
        <tr>
          <td><img src="../images/sesame-bagel.jpg" alt="" width="64"></td>
          <td>Sesame Bagel</td>
          <td>Bread</td>
          <td>0.60 JOD</td>
          <td>30</td>
          <td><a href="#product-form">Edit</a> <a href="products.php">Delete</a></td>
        </tr>
        <tr>
          <td><img src="../images/soft-pretzel.jpg" alt="" width="64"></td>
          <td>Soft Pretzel</td>
          <td>Bread</td>
          <td>0.75 JOD</td>
          <td>18</td>
          <td><a href="#product-form">Edit</a> <a href="products.php">Delete</a></td>
        </tr>
        <tr>
          <td><img src="../images/strawberry-cake.jpg" alt="" width="64"></td>
          <td>Strawberry Cream Cake</td>
          <td>Cakes</td>
          <td>12.00 JOD</td>
          <td>5</td>
          <td><a href="#product-form">Edit</a> <a href="products.php">Delete</a></td>
        </tr>
        <tr>
          <td><img src="../images/red-velvet-cupcake.jpg" alt="" width="64"></td>
          <td>Red Velvet Cupcake</td>
          <td>Cakes</td>
          <td>1.25 JOD</td>
          <td>24</td>
          <td><a href="#product-form">Edit</a> <a href="products.php">Delete</a></td>
        </tr>
        <tr>
          <td><img src="../images/blueberry-muffin.jpg" alt="" width="64"></td>
          <td>Blueberry Muffin</td>
          <td>Cakes</td>
          <td>1.00 JOD</td>
          <td>16</td>
          <td><a href="#product-form">Edit</a> <a href="products.php">Delete</a></td>
        </tr>
        <tr>
          <td><img src="../images/pecan-pie.jpg" alt="" width="64"></td>
          <td>Pecan Pie</td>
          <td>Cakes</td>
          <td>8.50 JOD</td>
          <td>0</td>
          <td><a href="#product-form">Edit</a> <a href="products.php">Delete</a></td>
        </tr>
        <tr>
          <td><img src="../images/butter-croissant.jpg" alt="" width="64"></td>
          <td>Butter Croissant</td>
          <td>Pastries &amp; Cookies</td>
          <td>0.90 JOD</td>
          <td>25</td>
          <td><a href="#product-form">Edit</a> <a href="products.php">Delete</a></td>
        </tr>
        <tr>
          <td><img src="../images/raspberry-tart.jpg" alt="" width="64"></td>
          <td>Raspberry Tart</td>
          <td>Pastries &amp; Cookies</td>
          <td>2.25 JOD</td>
          <td>10</td>
          <td><a href="#product-form">Edit</a> <a href="products.php">Delete</a></td>
        </tr>
        <tr>
          <td><img src="../images/crinkle-cookie.jpg" alt="" width="64"></td>
          <td>Chocolate Crinkle Cookie</td>
          <td>Pastries &amp; Cookies</td>
          <td>0.50 JOD</td>
          <td>40</td>
          <td><a href="#product-form">Edit</a> <a href="products.php">Delete</a></td>
        </tr>
        <tr>
          <td><img src="../images/chocolate-chip-cookie.jpg" alt="" width="64"></td>
          <td>Chocolate Chip Cookie</td>
          <td>Pastries &amp; Cookies</td>
          <td>0.50 JOD</td>
          <td>40</td>
          <td><a href="#product-form">Edit</a> <a href="products.php">Delete</a></td>
        </tr>
      </table>
    </div>

    <h2>Add or edit a product</h2>
    <form id="product-form" action="products.php">
      <label for="name">Name</label>
      <input type="text" id="name">

      <label for="category">Category</label>
      <select id="category">
        <option>Bread</option>
        <option>Cakes</option>
        <option>Pastries &amp; Cookies</option>
      </select>

      <label for="price">Price (JOD)</label>
      <input type="number" id="price">

      <label for="stock">Stock</label>
      <input type="number" id="stock">

      <label for="image">Image</label>
      <input type="file" id="image">

      <br>
      <button class="button" type="submit">Save</button>
    </form>
  </main>

  <!-- Footer -->
  <footer id="site-footer">
    <p>Sanabel Bakery - Admin area</p>
  </footer>

</body>
</html>
