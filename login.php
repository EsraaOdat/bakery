<?php
$title = "Login";
include "includes/header.php";
?>

    <h1>Login</h1>
    <form action="index.php">
      <label for="email">Email</label>
      <input type="email" id="email">

      <label for="password">Password</label>
      <input type="password" id="password">

      <br>
      <button class="button" type="submit">Login</button>
      <p>New here? <a href="register.php">Create an account</a></p>
    </form>

<?php include "includes/footer.php"; ?>
