<?php
// DELETE: delete a product
include "../includes/db.php";
include "../includes/admin-check.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // 1. Read the form
  $id = $_POST["id"];

  // 2. Check: a product inside an order cannot be deleted
  $sql = "SELECT * FROM order_items WHERE product_id = ?";
  $query = $db->prepare($sql);
  $query->execute([$id]);
  $order_item = $query->fetch();

  if ($order_item) {
    header("Location: products.php?error=1");
    exit;
  }

  // 3. Delete from the database
  $sql = "DELETE FROM products WHERE id = ?";
  $query = $db->prepare($sql);
  $query->execute([$id]);
}

// 4. Go back to the list
header("Location: products.php");
exit;
