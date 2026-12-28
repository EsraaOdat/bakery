<?php
// DELETE: remove a product from the cart
include "includes/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // 1. Read the form
  $id = (int) $_POST["id"];

  // 2. Remove it from the cart
  unset($_SESSION["cart"][$id]);
}

// 3. Go to the cart
header("Location: cart.php");
exit;
