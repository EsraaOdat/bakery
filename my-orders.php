<?php
include "includes/db.php";

$title = "My Orders";
include "includes/header.php";
?>

    <h1>My orders</h1>

    <div class="table-box">
      <table>
        <tr>
          <th>Order number</th>
          <th>Date</th>
          <th>Total</th>
          <th>Status</th>
        </tr>
        <tr>
          <td>1003</td>
          <td>28/12/2026</td>
          <td>19.10 JOD</td>
          <td>Pending</td>
        </tr>
        <tr>
          <td>1002</td>
          <td>15/12/2026</td>
          <td>8.50 JOD</td>
          <td>Confirmed</td>
        </tr>
        <tr>
          <td>1001</td>
          <td>02/12/2026</td>
          <td>5.25 JOD</td>
          <td>Delivered</td>
        </tr>
      </table>
    </div>

<?php include "includes/footer.php"; ?>
