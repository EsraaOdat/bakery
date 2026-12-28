<?php
// READ: show the cart
include "includes/db.php";

include "includes/cart-items.php";

$title = "Cart";
include "includes/header.php";
?>

    <h1>Your cart</h1>

    <?php if (count($items) == 0) { ?>
      <p>Your cart is empty.</p>
      <a class="button" href="products.php">Shop products</a>
    <?php } else { ?>

      <div class="table-box">
        <table>
          <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th>Delete</th>
          </tr>
          <?php foreach ($items as $item) { ?>
            <tr>
              <td><?php echo htmlspecialchars($item["name"]); ?></td>
              <td><?php echo $item["price"]; ?> JOD</td>
              <td>
                <form action="cart-edit.php" method="post">
                  <input type="hidden" name="id" value="<?php echo $item["id"]; ?>">
                  <input type="number" name="quantity" min="1" value="<?php echo $item["quantity"]; ?>">
                  <button class="button" type="submit">Save</button>
                </form>
              </td>
              <td><?php echo number_format($item["subtotal"], 2); ?> JOD</td>
              <td>
                <form action="cart-delete.php" method="post">
                  <input type="hidden" name="id" value="<?php echo $item["id"]; ?>">
                  <button class="button" type="submit">Delete</button>
                </form>
              </td>
            </tr>
          <?php } ?>
        </table>
      </div>

      <p>Total: <strong><?php echo number_format($total, 2); ?> JOD</strong></p>
      <a class="button" href="checkout.php">Go to checkout</a>

    <?php } ?>

<?php include "includes/footer.php"; ?>
