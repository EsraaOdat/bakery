<?php
include "includes/db.php";

$title = "Cart";
include "includes/header.php";
?>

    <h1>Your cart</h1>

    <div class="table-box">
      <table>
        <tr>
          <th>Product</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Subtotal</th>
          <th>Remove</th>
        </tr>
        <tr>
          <td>Strawberry Cream Cake</td>
          <td>12.00 JOD</td>
          <td><input type="number" value="1"></td>
          <td>12.00 JOD</td>
          <td><a href="cart.php">Remove</a></td>
        </tr>
        <tr>
          <td>Butter Croissant</td>
          <td>0.90 JOD</td>
          <td><input type="number" value="4"></td>
          <td>3.60 JOD</td>
          <td><a href="cart.php">Remove</a></td>
        </tr>
        <tr>
          <td>Braided Bread</td>
          <td>1.75 JOD</td>
          <td><input type="number" value="2"></td>
          <td>3.50 JOD</td>
          <td><a href="cart.php">Remove</a></td>
        </tr>
      </table>
    </div>

    <p>Total: <strong>19.10 JOD</strong></p>
    <a class="button" href="checkout.php">Go to checkout</a>

<?php include "includes/footer.php"; ?>
