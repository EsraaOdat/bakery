<?php
include "includes/db.php";

$title = "Contact Us";
include "includes/header.php";
?>

    <h1>Contact us</h1>
    <form action="contact.php">
      <label for="name">Full name</label>
      <input type="text" id="name">

      <label for="email">Email</label>
      <input type="email" id="email">

      <label for="message">Message</label>
      <textarea id="message" rows="4"></textarea>

      <br>
      <button class="button" type="submit">Send message</button>
    </form>

    <h2>Visit the bakery</h2>
    <p>Main Street, Amman, Jordan</p>
    <p>Phone: 0700000000</p>

<?php include "includes/footer.php"; ?>
