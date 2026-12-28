<?php
// One form for two jobs:
// product-form.php       adds a new product
// product-form.php?id=5  edits product number 5

include "../includes/db.php";
include "../includes/admin-check.php";

$error = "";
$id = (int) ($_GET["id"] ?? 0); // 0 means a new product

// Empty values for a new product
$product = ["name" => "", "description" => "", "price" => "", "stock" => "", "image" => "", "category_id" => ""];

// Edit: get the product from the database
if ($id > 0) {
  $query = $db->prepare("SELECT * FROM products WHERE id = ?");
  $query->execute([$id]);
  $product = $query->fetch();

  if (!$product) {
    header("Location: products.php");
    exit;
  }
}

// Get the categories for the select list
$query = $db->prepare("SELECT * FROM categories");
$query->execute();
$categories = $query->fetchAll();

// This part works only after clicking the Save button
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $product["name"] = trim($_POST["name"]);
  $product["description"] = trim($_POST["description"]);
  $product["price"] = $_POST["price"];
  $product["stock"] = $_POST["stock"];
  $product["category_id"] = $_POST["category_id"];
  $file = $_FILES["image"];
  $extension = "";

  if ($product["name"] == "") {
    $error = "Please enter the product name.";
  } elseif (!is_numeric($product["price"]) || $product["price"] <= 0) {
    $error = "The price must be more than 0.";
  } elseif (!is_numeric($product["stock"]) || $product["stock"] < 0) {
    $error = "The stock must be 0 or more.";
  } elseif ($file["name"] == "" && $product["image"] == "") {
    $error = "Please choose an image.";
  }

  // Did the admin choose a new image? Check its size and type
  if ($error == "" && $file["name"] != "") {
    $max_size = 2 * 1024 * 1024; // 2 MB

    if ($file["error"] != 0 || $file["size"] > $max_size) {
      $error = "The image must be 2 MB or less.";
    } else {
      // getimagesize reads the file itself, so the file name cannot trick us
      $info = getimagesize($file["tmp_name"]);
      $type = $info ? $info["mime"] : "";

      if ($type == "image/jpeg") {
        $extension = ".jpg";
      } elseif ($type == "image/png") {
        $extension = ".png";
      } else {
        $error = "The image must be JPG or PNG.";
      }
    }
  }

  if ($error == "") {
    // Save the new image in the images folder with a new name
    if ($extension != "") {
      $product["image"] = uniqid() . $extension;
      move_uploaded_file($file["tmp_name"], "../images/" . $product["image"]);
    }

    $values = [
      $product["name"],
      $product["description"],
      $product["price"],
      (int) $product["stock"],
      $product["image"],
      $product["category_id"]
    ];

    if ($id > 0) {
      $values[] = $id;
      $query = $db->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ?, image = ?, category_id = ? WHERE id = ?");
    } else {
      $query = $db->prepare("INSERT INTO products (name, description, price, stock, image, category_id) VALUES (?, ?, ?, ?, ?, ?)");
    }
    $query->execute($values);

    header("Location: products.php");
    exit;
  }
}

$title = $id > 0 ? "Edit Product" : "Add Product";
include "../includes/admin-header.php";
?>

    <h1><?php echo $title; ?></h1>
    <p class="error"><?php echo $error; ?></p>

    <!-- enctype is needed to upload a file -->
    <form action="product-form.php?id=<?php echo $id; ?>" method="post" enctype="multipart/form-data">
      <label for="name">Name</label>
      <input type="text" id="name" name="name" maxlength="100" value="<?php echo htmlspecialchars($product["name"]); ?>">

      <label for="description">Description</label>
      <textarea id="description" name="description" rows="4" maxlength="255"><?php echo htmlspecialchars($product["description"]); ?></textarea>

      <label for="category_id">Category</label>
      <select id="category_id" name="category_id">
        <?php foreach ($categories as $category) { ?>
          <option value="<?php echo $category["id"]; ?>" <?php if ($category["id"] == $product["category_id"]) { echo "selected"; } ?>>
            <?php echo htmlspecialchars($category["name"]); ?>
          </option>
        <?php } ?>
      </select>

      <label for="price">Price (JOD)</label>
      <input type="number" id="price" name="price" step="0.01" value="<?php echo htmlspecialchars($product["price"]); ?>">

      <label for="stock">Stock</label>
      <input type="number" id="stock" name="stock" value="<?php echo htmlspecialchars($product["stock"]); ?>">

      <label for="image">Image (JPG or PNG, up to 2 MB)</label>
      <?php if ($product["image"] != "") { ?>
        <p><img src="../images/<?php echo htmlspecialchars($product["image"]); ?>" alt="Current image" width="150"></p>
      <?php } ?>
      <input type="file" id="image" name="image">

      <br>
      <button class="button" type="submit">Save</button>
      <a href="products.php">Cancel</a>
    </form>

<?php include "../includes/admin-footer.php"; ?>
