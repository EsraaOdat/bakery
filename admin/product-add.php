<?php
// CREATE: add a new product
include "../includes/db.php";
include "../includes/admin-check.php";

$error = "";

// Get the categories for the select list
$sql = "SELECT * FROM categories";
$query = $db->prepare($sql);
$query->execute();
$categories = $query->fetchAll();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // 1. Read the form
  $name = $_POST["name"];
  $description = $_POST["description"];
  $price = $_POST["price"];
  $stock = $_POST["stock"];
  $category_id = $_POST["category_id"];
  $image = "";

  // 2. Check the form
  if ($name == "" || $price == "" || $stock == "") {
    $error = "Please fill in the name, price and stock.";
  } else {
    include "../includes/upload-image.php";
  }

  // 3. Save in the database
  if ($error == "") {
    $sql = "INSERT INTO products (name, description, price, stock, image, category_id) VALUES (?, ?, ?, ?, ?, ?)";
    $query = $db->prepare($sql);
    $query->execute([$name, $description, $price, $stock, $image, $category_id]);

    // 4. Go back to the list
    header("Location: products.php");
    exit;
  }
}

$title = "Add Product";
include "../includes/admin-header.php";
?>

    <h1>Add a product</h1>
    <p class="error"><?php echo $error; ?></p>

    <!-- enctype is needed to upload a file -->
    <form action="product-add.php" method="post" enctype="multipart/form-data">
      <label for="name">Name</label>
      <input type="text" id="name" name="name" maxlength="100">

      <label for="description">Description</label>
      <textarea id="description" name="description" rows="4" maxlength="255"></textarea>

      <label for="category_id">Category</label>
      <select id="category_id" name="category_id">
        <?php foreach ($categories as $category) { ?>
          <option value="<?php echo $category["id"]; ?>"><?php echo htmlspecialchars($category["name"]); ?></option>
        <?php } ?>
      </select>

      <label for="price">Price (JOD)</label>
      <input type="number" id="price" name="price" min="0" step="0.01">

      <label for="stock">Stock</label>
      <input type="number" id="stock" name="stock" min="0">

      <label for="image">Image (JPG or PNG, up to 2 MB)</label>
      <input type="file" id="image" name="image">

      <br>
      <button class="button" type="submit">Save</button>
      <a href="products.php">Cancel</a>
    </form>

<?php include "../includes/admin-footer.php"; ?>
