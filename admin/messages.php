<?php
// READ: show all messages
include "../includes/db.php";
include "../includes/admin-check.php";

// Get all messages, newest first
$sql = "SELECT * FROM messages ORDER BY id DESC";
$query = $db->prepare($sql);
$query->execute();
$messages = $query->fetchAll();

$title = "Admin Messages";
include "../includes/admin-header.php";
?>

    <h1>Messages</h1>

    <div class="table-box">
      <table>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Message</th>
          <th>Date</th>
        </tr>
        <?php foreach ($messages as $message) { ?>
          <tr>
            <td><?php echo htmlspecialchars($message["name"]); ?></td>
            <td><?php echo htmlspecialchars($message["email"]); ?></td>
            <td><?php echo htmlspecialchars($message["message"]); ?></td>
            <td><?php echo $message["message_date"]; ?></td>
          </tr>
        <?php } ?>
      </table>
    </div>

<?php include "../includes/admin-footer.php"; ?>
