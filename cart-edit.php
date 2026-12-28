<?php
// UPDATE: change the quantity of a product in the cart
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

  // 3. Save the new quantity, but not more than the stock
  if ($product && $quantity > $product["stock"]) {
    $quantity = $product["stock"];
  }
  if ($product && $quantity > 0) {
    $_SESSION["cart"][$id] = $quantity;
  }
}

// 4. Go to the cart
header("Location: cart.php");
exit;
