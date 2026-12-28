<?php
// Get the cart products from the database and calculate the total
// The cart is saved in the session like this: product id => quantity
// Example: [5 => 1, 9 => 4]

$cart = $_SESSION["cart"] ?? [];
$items = [];
$total = 0;

foreach ($cart as $id => $quantity) {
  $query = $db->prepare("SELECT * FROM products WHERE id = ?");
  $query->execute([$id]);
  $product = $query->fetch();

  if ($product) {
    $product["quantity"] = $quantity;
    $product["subtotal"] = $product["price"] * $quantity;
    $total = $total + $product["subtotal"];
    $items[] = $product;
  }
}
