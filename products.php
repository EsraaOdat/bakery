<?php
// READ: show the products, with search and category
include "includes/db.php";

// Read the search and the category from the URL
// Example: products.php?search=bread&category=1
$search = "";
$category = "";

if (isset($_GET["search"])) {
  $search = $_GET["search"];
}
if (isset($_GET["category"])) {
  $category = $_GET["category"];
}

// Get the categories for the select list
$sql = "SELECT * FROM categories";
$query = $db->prepare($sql);
$query->execute();
$categories = $query->fetchAll();

// Get the products. The ? is replaced by the value in execute()
if ($category == "") {
  $sql = "SELECT * FROM products WHERE name LIKE ?";
  $query = $db->prepare($sql);
  $query->execute(["%$search%"]);
} else {
  $sql = "SELECT * FROM products WHERE name LIKE ? AND category_id = ?";
  $query = $db->prepare($sql);
  $query->execute(["%$search%", $category]);
}
$products = $query->fetchAll();

$title = "Products";
include "includes/header.php";
?>

    <h1>Our products</h1>

    <form action="products.php" method="get">
      <label for="search">Search by name</label>
      <input type="search" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>">

      <label for="category">Category</label>
      <select id="category" name="category">
        <option value="">All categories</option>
        <?php foreach ($categories as $row) { ?>
          <option value="<?php echo $row["id"]; ?>" <?php if ($row["id"] == $category) { echo "selected"; } ?>>
            <?php echo htmlspecialchars($row["name"]); ?>
          </option>
        <?php } ?>
      </select>

      <br>
      <button class="button" type="submit">Search</button>
    </form>
    <br>

    <div class="cards">
      <?php
      foreach ($products as $product) {
        include "includes/product-card.php";
      }
      ?>
    </div>

    <?php if (count($products) == 0) { ?>
      <p>No products found.</p>
    <?php } ?>

<?php include "includes/footer.php"; ?>
