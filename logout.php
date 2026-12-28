<?php
include "includes/db.php";

// Forget the user, then go to the home page
session_destroy();
header("Location: index.php");
exit;
