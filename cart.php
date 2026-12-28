<?php
include "includes/db.php";

// This part works after clicking Add to Cart, Update or Remove
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $action = $_POST["action"];
  $id = (int) $_POST["id"];
  $quantity = (int) ($_POST["quantity"] ?? 0);

  // How many pieces do we have?
  $query = $db->prepare("SELECT stock FROM products WHERE id = ?");
  $query->execute([$id]);
  $product = $query->fetch();
  $stock = $product ? $product["stock"] : 0;

  if ($action == "add") {
    // Add to the quantity that is already in the cart
    $quantity = $quantity + ($_SESSION["cart"][$id] ?? 0);
  }

  // The quantity cannot be more than the stock
  if ($quantity > $stock) {
    $quantity = $stock;
  }

  if ($action == "remove" || $quantity < 1) {
    unset($_SESSION["cart"][$id]);
  } else {
    $_SESSION["cart"][$id] = $quantity;
  }

  // Open the cart again, so refreshing the page does not add twice
  header("Location: cart.php");
  exit;
}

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
            <th>Remove</th>
          </tr>
          <?php foreach ($items as $item) { ?>
            <tr>
              <td><?php echo htmlspecialchars($item["name"]); ?></td>
              <td><?php echo $item["price"]; ?> JOD</td>
              <td>
                <form action="cart.php" method="post">
                  <input type="hidden" name="action" value="update">
                  <input type="hidden" name="id" value="<?php echo $item["id"]; ?>">
                  <input type="number" name="quantity" value="<?php echo $item["quantity"]; ?>">
                  <button class="button" type="submit">Update</button>
                </form>
              </td>
              <td><?php echo number_format($item["subtotal"], 2); ?> JOD</td>
              <td>
                <form action="cart.php" method="post">
                  <input type="hidden" name="action" value="remove">
                  <input type="hidden" name="id" value="<?php echo $item["id"]; ?>">
                  <button class="button" type="submit">Remove</button>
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
