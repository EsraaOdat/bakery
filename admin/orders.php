<?php
include "../includes/db.php";
include "../includes/admin-check.php";

$statuses = ["Pending", "Confirmed", "Delivered", "Cancelled"];

// This part works only after clicking a Save button
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Accept only a status from our list
  if (in_array($_POST["status"], $statuses)) {
    $query = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $query->execute([$_POST["status"], $_POST["id"]]);
  }
  header("Location: orders.php");
  exit;
}

// Get all orders, newest first
$query = $db->prepare("SELECT * FROM orders ORDER BY id DESC");
$query->execute();
$orders = $query->fetchAll();

$title = "Admin Orders";
include "../includes/admin-header.php";
?>

    <h1>Orders</h1>

    <div class="table-box">
      <table>
        <tr>
          <th>Order</th>
          <th>Customer</th>
          <th>Address and notes</th>
          <th>Products</th>
          <th>Date</th>
          <th>Total</th>
          <th>Status</th>
        </tr>
        <?php foreach ($orders as $order) { ?>
          <?php
          // Get the products inside this order
          $query = $db->prepare("SELECT products.name, order_items.quantity
                                 FROM order_items
                                 JOIN products ON order_items.product_id = products.id
                                 WHERE order_items.order_id = ?");
          $query->execute([$order["id"]]);
          $items = $query->fetchAll();
          ?>
          <tr>
            <td><?php echo $order["id"]; ?></td>
            <td>
              <?php echo htmlspecialchars($order["name"]); ?><br>
              <?php echo htmlspecialchars($order["phone"]); ?>
            </td>
            <td>
              <?php echo htmlspecialchars($order["address"]); ?><br>
              <?php echo htmlspecialchars($order["notes"]); ?>
            </td>
            <td>
              <?php foreach ($items as $item) { ?>
                <?php echo htmlspecialchars($item["name"]); ?> x <?php echo $item["quantity"]; ?><br>
              <?php } ?>
            </td>
            <td><?php echo $order["order_date"]; ?></td>
            <td><?php echo $order["total"]; ?> JOD</td>
            <td>
              <form action="orders.php" method="post">
                <input type="hidden" name="id" value="<?php echo $order["id"]; ?>">
                <select name="status">
                  <?php foreach ($statuses as $status) { ?>
                    <option <?php if ($status == $order["status"]) { echo "selected"; } ?>><?php echo $status; ?></option>
                  <?php } ?>
                </select>
                <button class="button" type="submit">Save</button>
              </form>
            </td>
          </tr>
        <?php } ?>
      </table>
    </div>

<?php include "../includes/admin-footer.php"; ?>
