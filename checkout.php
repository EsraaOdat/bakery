<?php
include "includes/db.php";

// The customer must login first
if (!isset($_SESSION["user_id"])) {
  header("Location: login.php");
  exit;
}

include "includes/cart-items.php";

// Nothing to buy
if (count($items) == 0) {
  header("Location: cart.php");
  exit;
}

$error = "";

// Get the customer's name and phone, to fill the form
$query = $db->prepare("SELECT * FROM users WHERE id = ?");
$query->execute([$_SESSION["user_id"]]);
$user = $query->fetch();

$name = $user["name"];
$phone = $user["phone"];
$address = "";
$notes = "";

// This part works only after clicking the Place order button
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = trim($_POST["name"]);
  $phone = trim($_POST["phone"]);
  $address = trim($_POST["address"]);
  $notes = trim($_POST["notes"]);

  if ($name == "" || $phone == "" || $address == "") {
    $error = "Please fill in your name, phone and address.";
  }

  // Do we still have enough of every product?
  foreach ($items as $item) {
    if ($item["quantity"] > $item["stock"]) {
      $error = "Sorry, we only have " . $item["stock"] . " of " . $item["name"] . ".";
    }
  }

  if ($error == "") {
    // Save everything together, or nothing if there is a problem
    $db->beginTransaction();

    // 1. Save the order
    $query = $db->prepare("INSERT INTO orders (user_id, name, phone, address, notes, total, status, order_date) VALUES (?, ?, ?, ?, ?, ?, 'Pending', CURDATE())");
    $query->execute([$_SESSION["user_id"], $name, $phone, $address, $notes, $total]);
    $order_id = $db->lastInsertId();

    foreach ($items as $item) {
      // 2. Save every product in the order
      $query = $db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
      $query->execute([$order_id, $item["id"], $item["quantity"], $item["price"]]);

      // 3. Make the stock smaller
      $query = $db->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
      $query->execute([$item["quantity"], $item["id"]]);
    }

    $db->commit();

    // 4. Empty the cart and show the order number
    unset($_SESSION["cart"]);
    header("Location: my-orders.php?new=" . $order_id);
    exit;
  }
}

$title = "Checkout";
include "includes/header.php";
?>

    <h1>Checkout</h1>
    <p>Order total: <strong><?php echo number_format($total, 2); ?> JOD</strong></p>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>

    <form action="checkout.php" method="post">
      <label for="name">Full name</label>
      <input type="text" id="name" name="name" maxlength="100" value="<?php echo htmlspecialchars($name); ?>">

      <label for="phone">Phone</label>
      <input type="tel" id="phone" name="phone" maxlength="20" value="<?php echo htmlspecialchars($phone); ?>">

      <label for="address">Address</label>
      <input type="text" id="address" name="address" maxlength="255" value="<?php echo htmlspecialchars($address); ?>">

      <label for="notes">Notes (optional)</label>
      <textarea id="notes" name="notes" rows="4" maxlength="255"><?php echo htmlspecialchars($notes); ?></textarea>

      <br>
      <button class="button" type="submit">Place order</button>
    </form>

<?php include "includes/footer.php"; ?>
