<?php
include "includes/db.php";

$error = "";
$name = "";
$email = "";
$message = "";

// This part works only after clicking the Send message button
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = trim($_POST["name"]);
  $email = trim($_POST["email"]);
  $message = trim($_POST["message"]);

  if ($name == "" || $email == "" || $message == "") {
    $error = "Please fill in all the fields.";
  } else {
    $query = $db->prepare("INSERT INTO messages (name, email, message, message_date) VALUES (?, ?, ?, CURDATE())");
    $query->execute([$name, $email, $message]);

    header("Location: contact.php?sent=1");
    exit;
  }
}

$title = "Contact Us";
include "includes/header.php";
?>

    <h1>Contact us</h1>
    <p class="error"><?php echo $error; ?></p>

    <?php if (isset($_GET["sent"])) { ?>
      <p>Thank you! Your message was sent.</p>
    <?php } ?>

    <form action="contact.php" method="post">
      <label for="name">Full name</label>
      <input type="text" id="name" name="name" maxlength="100" value="<?php echo htmlspecialchars($name); ?>">

      <label for="email">Email</label>
      <input type="email" id="email" name="email" maxlength="100" value="<?php echo htmlspecialchars($email); ?>">

      <label for="message">Message</label>
      <textarea id="message" name="message" rows="4" maxlength="500"><?php echo htmlspecialchars($message); ?></textarea>

      <br>
      <button class="button" type="submit">Send message</button>
    </form>

    <h2>Visit the bakery</h2>
    <p>Main Street, Amman, Jordan</p>
    <p>Phone: 0700000000</p>

<?php include "includes/footer.php"; ?>
