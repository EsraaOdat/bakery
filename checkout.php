<?php
include "includes/db.php";

$title = "Checkout";
include "includes/header.php";
?>

    <h1>Checkout</h1>
    <p>Order total: <strong>19.10 JOD</strong></p>
    <form action="my-orders.php">
      <label for="name">Full name</label>
      <input type="text" id="name">

      <label for="phone">Phone</label>
      <input type="tel" id="phone" placeholder="07XXXXXXXX">

      <label for="address">Address</label>
      <input type="text" id="address">

      <label for="notes">Notes (optional)</label>
      <textarea id="notes" rows="4"></textarea>

      <br>
      <button class="button" type="submit">Place order</button>
    </form>

<?php include "includes/footer.php"; ?>
