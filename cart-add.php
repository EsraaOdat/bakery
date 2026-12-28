<?php
// CREATE: add a product to the cart
include "includes/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // 1. Read the form
  $id = (int) $_POST["id"];
  $quantity = (int) $_POST["quantity"];

  // 2. Get the product, to know its stock
  $sql = "SELECT * FROM products WHERE id = ?";
  $query = $db->prepare($sql);
  $query->execute([$id]);
  $product = $query->fetch();

  // 3. If it is already in the cart, add the old quantity
  if (isset($_SESSION["cart"][$id])) {
    $quantity = $quantity + $_SESSION["cart"][$id];
  }

  // 4. Save it in the cart, but not more than the stock
  if ($product && $quantity > $product["stock"]) {
    $quantity = $product["stock"];
  }
  if ($product && $quantity > 0) {
    $_SESSION["cart"][$id] = $quantity;
  }
}

// 5. Go to the cart
header("Location: cart.php");
exit;
