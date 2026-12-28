<?php
// Only the admin can open the admin pages
$role = $_SESSION["role"] ?? "";

if ($role != "admin") {
  header("Location: ../login.php");
  exit;
}
