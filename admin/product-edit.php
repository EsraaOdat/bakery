<?php
// UPDATE: edit a product. Example: product-edit.php?id=5
include "../includes/db.php";
include "../includes/admin-check.php";

$error = "";
// No id in the URL: go back to the list
if (!isset($_GET["id"])) {
  header("Location: products.php");
  exit;
}
$id = $_GET["id"];

// Get the product, to show it in the form
$sql = "SELECT * FROM products WHERE id = ?";
$query = $db->prepare($sql);
$query->execute([$id]);
$product = $query->fetch();

if (!$product) {
  header("Location: products.php");
  exit;
}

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
  $image = $product["image"]; // keep the old image

  // 2. Check the form
  if ($name == "" || $price == "" || $stock == "") {
    $error = "Please fill in the name, price and stock.";
  } elseif ($_FILES["image"]["name"] != "") {
    include "../includes/upload-image.php"; // a new image was chosen
  }

  // 3. Save in the database
  if ($error == "") {
    $sql = "UPDATE products SET name = ?, description = ?, price = ?, stock = ?, image = ?, category_id = ? WHERE id = ?";
    $query = $db->prepare($sql);
    $query->execute([$name, $description, $price, $stock, $image, $category_id, $id]);

    // 4. Go back to the list
    header("Location: products.php");
    exit;
  }
}

$title = "Edit Product";
include "../includes/admin-header.php";
?>

    <h1>Edit product</h1>
    <p class="error"><?php echo $error; ?></p>

    <!-- enctype is needed to upload a file -->
    <form action="product-edit.php?id=<?php echo $product["id"]; ?>" method="post" enctype="multipart/form-data">
      <label for="name">Name</label>
      <input type="text" id="name" name="name" maxlength="100" value="<?php echo htmlspecialchars($product["name"]); ?>">

      <label for="description">Description</label>
      <textarea id="description" name="description" rows="4" maxlength="255"><?php echo htmlspecialchars($product["description"]); ?></textarea>

      <label for="category_id">Category</label>
      <select id="category_id" name="category_id">
        <?php foreach ($categories as $category) { ?>
          <option value="<?php echo $category["id"]; ?>" <?php if ($category["id"] == $product["category_id"]) { echo "selected"; } ?>><?php echo htmlspecialchars($category["name"]); ?></option>
        <?php } ?>
      </select>

      <label for="price">Price (JOD)</label>
      <input type="number" id="price" name="price" min="0" step="0.01" value="<?php echo $product["price"]; ?>">

      <label for="stock">Stock</label>
      <input type="number" id="stock" name="stock" min="0" value="<?php echo $product["stock"]; ?>">

      <label for="image">New image (JPG or PNG, up to 2 MB)</label>
      <input type="file" id="image" name="image">

      <br>
      <button class="button" type="submit">Save</button>
      <a href="products.php">Cancel</a>
    </form>

<?php include "../includes/admin-footer.php"; ?>
