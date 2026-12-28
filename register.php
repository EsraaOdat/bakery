<?php
include "includes/db.php";

$error = "";
$name = "";
$email = "";
$phone = "";

// This part works only after clicking the Register button
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = trim($_POST["name"]);
  $email = trim($_POST["email"]);
  $phone = trim($_POST["phone"]);
  $password = $_POST["password"];
  $confirm = $_POST["confirm"];

  // Is this email already in the users table?
  $query = $db->prepare("SELECT * FROM users WHERE email = ?");
  $query->execute([$email]);
  $user = $query->fetch();

  if ($name == "" || $email == "" || $phone == "" || $password == "") {
    $error = "Please fill in all the fields.";
  } elseif ($password != $confirm) {
    $error = "The two passwords are not the same.";
  } elseif ($user) {
    $error = "This email already has an account.";
  } else {
    // Hash the password, then save the new user
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $query = $db->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, 'customer')");
    $query->execute([$name, $email, $phone, $hash]);

    header("Location: login.php");
    exit;
  }
}

$title = "Register";
include "includes/header.php";
?>

    <h1>Create an account</h1>
    <p class="error"><?php echo $error; ?></p>

    <form action="register.php" method="post">
      <label for="name">Full name</label>
      <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>">

      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">

      <label for="phone">Phone</label>
      <input type="tel" id="phone" name="phone" placeholder="07XXXXXXXX" value="<?php echo htmlspecialchars($phone); ?>">

      <label for="password">Password</label>
      <input type="password" id="password" name="password">

      <label for="confirm">Confirm password</label>
      <input type="password" id="confirm" name="confirm">

      <br>
      <button class="button" type="submit">Register</button>
      <p>Already have an account? <a href="login.php">Login</a></p>
    </form>

<?php include "includes/footer.php"; ?>
