<?php
// READ: find the user and check the password
include "includes/db.php";

$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // 1. Read the form
  $email = trim($_POST["email"]);
  $password = $_POST["password"];

  // 2. Find the user by email
  $sql = "SELECT * FROM users WHERE email = ?";
  $query = $db->prepare($sql);
  $query->execute([$email]);
  $user = $query->fetch();

  // 3. Check the password
  if ($user && password_verify($password, $user["password"])) {
    // 4. Correct: save the user in the session
    session_regenerate_id(true); // new session id, for security
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["name"] = $user["name"];
    $_SESSION["role"] = $user["role"];

    if ($user["role"] == "admin") {
      header("Location: admin/products.php");
    } else {
      header("Location: index.php");
    }
    exit;
  } else {
    $error = "Wrong email or password.";
  }
}

$title = "Login";
include "includes/header.php";
?>

    <h1>Login</h1>
    <p class="error"><?php echo $error; ?></p>

    <form action="login.php" method="post">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">

      <label for="password">Password</label>
      <input type="password" id="password" name="password">

      <br>
      <button class="button" type="submit">Login</button>
      <p>New here? <a href="register.php">Create an account</a></p>
    </form>

<?php include "includes/footer.php"; ?>
