<?php
$title = "Register";
include "includes/header.php";
?>

    <h1>Create an account</h1>
    <form action="login.php">
      <label for="name">Full name</label>
      <input type="text" id="name">

      <label for="email">Email</label>
      <input type="email" id="email">

      <label for="phone">Phone</label>
      <input type="tel" id="phone" placeholder="07XXXXXXXX">

      <label for="password">Password</label>
      <input type="password" id="password">

      <label for="confirm-password">Confirm password</label>
      <input type="password" id="confirm-password">

      <br>
      <button class="button" type="submit">Register</button>
      <p>Already have an account? <a href="login.php">Login</a></p>
    </form>

<?php include "includes/footer.php"; ?>
