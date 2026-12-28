<?php
// UPDATE: change the status of an order. Example: order-edit.php?id=1003
include "../includes/db.php";
include "../includes/admin-check.php";

$error = "";
// No id in the URL: go back to the list
if (!isset($_GET["id"])) {
  header("Location: orders.php");
  exit;
}
$id = $_GET["id"];
$statuses = ["Pending", "Confirmed", "Delivered", "Cancelled"];

// Get the order, to show it in the form
$sql = "SELECT * FROM orders WHERE id = ?";
$query = $db->prepare($sql);
$query->execute([$id]);
$order = $query->fetch();

if (!$order) {
  header("Location: orders.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // 1. Read the form
  $status = $_POST["status"];

  // 2. Check the form
  if (!in_array($status, $statuses)) {
    $error = "Please choose a status from the list.";
  }

  // 3. Save in the database
  if ($error == "") {
    $sql = "UPDATE orders SET status = ? WHERE id = ?";
    $query = $db->prepare($sql);
    $query->execute([$status, $id]);

    // 4. Go back to the list
    header("Location: orders.php");
    exit;
  }
}

$title = "Edit Order";
include "../includes/admin-header.php";
?>

    <h1>Edit order <?php echo $order["id"]; ?></h1>
    <p class="error"><?php echo $error; ?></p>

    <form action="order-edit.php?id=<?php echo $order["id"]; ?>" method="post">
      <label for="status">Status</label>
      <select id="status" name="status">
        <?php foreach ($statuses as $status) { ?>
          <option <?php if ($status == $order["status"]) { echo "selected"; } ?>><?php echo $status; ?></option>
        <?php } ?>
      </select>

      <br>
      <button class="button" type="submit">Save</button>
      <a href="orders.php">Cancel</a>
    </form>

<?php include "../includes/admin-footer.php"; ?>
