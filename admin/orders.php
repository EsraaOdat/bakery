<?php
// READ: show all orders
include "../includes/db.php";
include "../includes/admin-check.php";

// Get all orders, newest first
$sql = "SELECT * FROM orders ORDER BY id DESC";
$query = $db->prepare($sql);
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
          <th>Edit</th>
        </tr>
        <?php foreach ($orders as $order) { ?>
          <?php
          // Get the products inside this order
          $sql = "SELECT products.name, order_items.quantity
                                 FROM order_items
                                 JOIN products ON order_items.product_id = products.id
                                 WHERE order_items.order_id = ?";
          $query = $db->prepare($sql);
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
            <td><?php echo htmlspecialchars($order["status"]); ?></td>
            <td><a class="button" href="order-edit.php?id=<?php echo $order["id"]; ?>">Edit</a></td>
          </tr>
        <?php } ?>
      </table>
    </div>

<?php include "../includes/admin-footer.php"; ?>
