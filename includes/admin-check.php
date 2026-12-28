<?php
// Only the admin can open the admin pages
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
  header("Location: ../login.php");
  exit;
}
