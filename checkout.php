<?php
// CREATE: save a new order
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
$sql = "SELECT * FROM users WHERE id = ?";
$query = $db->prepare($sql);
$query->execute([$_SESSION["user_id"]]);
$user = $query->fetch();

$name = $user["name"];
$phone = $user["phone"];
$address = "";
$notes = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // 1. Read the form
  $name = trim($_POST["name"]);
  $phone = trim($_POST["phone"]);
  $address = trim($_POST["address"]);
  $notes = trim($_POST["notes"]);

  // 2. Check the form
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
    // 3. Save in the database: everything together, or nothing if there is a problem
    $db->beginTransaction();

    // Save the order
    $sql = "INSERT INTO orders (user_id, name, phone, address, notes, total, status, order_date) VALUES (?, ?, ?, ?, ?, ?, 'Pending', CURDATE())";
    $query = $db->prepare($sql);
    $query->execute([$_SESSION["user_id"], $name, $phone, $address, $notes, $total]);
    $order_id = $db->lastInsertId();

    foreach ($items as $item) {
      // Save every product in the order
      $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
      $query = $db->prepare($sql);
      $query->execute([$order_id, $item["id"], $item["quantity"], $item["price"]]);

      // Make the stock smaller
      $sql = "UPDATE products SET stock = stock - ? WHERE id = ?";
      $query = $db->prepare($sql);
      $query->execute([$item["quantity"], $item["id"]]);
    }

    $db->commit();

    // 4. Empty the cart and show the order number
    $_SESSION["cart"] = [];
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
