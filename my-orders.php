<?php
// READ: show the customer's orders
include "includes/db.php";

// The customer must login first
if (!isset($_SESSION["user_id"])) {
  header("Location: login.php");
  exit;
}

// Get only the orders of this customer, newest first
$sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC";
$query = $db->prepare($sql);
$query->execute([$_SESSION["user_id"]]);
$orders = $query->fetchAll();

$title = "My Orders";
include "includes/header.php";
?>

    <h1>My orders</h1>

    <?php if (isset($_GET["new"])) { ?>
      <p>Thank you! Your order number is <strong><?php echo (int) $_GET["new"]; ?></strong>.</p>
    <?php } ?>

    <?php if (count($orders) == 0) { ?>
      <p>You have no orders yet.</p>
    <?php } else { ?>

      <div class="table-box">
        <table>
          <tr>
            <th>Order number</th>
            <th>Date</th>
            <th>Total</th>
            <th>Status</th>
          </tr>
          <?php foreach ($orders as $order) { ?>
            <tr>
              <td><?php echo $order["id"]; ?></td>
              <td><?php echo $order["order_date"]; ?></td>
              <td><?php echo $order["total"]; ?> JOD</td>
              <td><?php echo htmlspecialchars($order["status"]); ?></td>
            </tr>
          <?php } ?>
        </table>
      </div>

    <?php } ?>

<?php include "includes/footer.php"; ?>
