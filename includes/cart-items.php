<?php
// Get the cart products from the database and calculate the total
// The cart is saved in the session like this: product id => quantity

$items = [];
$total = 0;

foreach ($_SESSION["cart"] as $id => $quantity) {
  $sql = "SELECT * FROM products WHERE id = ?";
  $query = $db->prepare($sql);
  $query->execute([$id]);
  $product = $query->fetch();

  if ($product) {
    $product["quantity"] = $quantity;
    $product["subtotal"] = $product["price"] * $quantity;
    $total = $total + $product["subtotal"];
    $items[] = $product;
  }
}
