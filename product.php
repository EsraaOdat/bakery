<?php
include "includes/db.php";

// Read the product id from the URL. Example: product.php?id=5
$id = $_GET["id"] ?? 0;

$query = $db->prepare("SELECT * FROM products WHERE id = ?");
$query->execute([$id]);
$product = $query->fetch(); // false if there is no product with this id

$title = "Product Details";
include "includes/header.php";
?>

    <?php if (!$product) { ?>
      <h1>Product not found</h1>
    <?php } else { ?>

      <article class="row">
        <img src="images/<?php echo htmlspecialchars($product["image"]); ?>" alt="<?php echo htmlspecialchars($product["name"]); ?>">
        <div>
          <h1><?php echo htmlspecialchars($product["name"]); ?></h1>
          <p class="price"><?php echo $product["price"]; ?> JOD</p>
          <p><?php echo htmlspecialchars($product["description"]); ?></p>

          <?php if ($product["stock"] > 0) { ?>
            <p>In stock: <?php echo $product["stock"]; ?></p>
            <form action="cart.php" method="post">
              <input type="hidden" name="action" value="add">
              <input type="hidden" name="id" value="<?php echo $product["id"]; ?>">
              <label for="quantity">Quantity</label>
              <input type="number" id="quantity" name="quantity" value="1">
              <br>
              <button class="button" type="submit">Add to Cart</button>
            </form>
          <?php } else { ?>
            <p>Out of stock</p>
          <?php } ?>
        </div>
      </article>

    <?php } ?>

    <p><a href="products.php">Back to products</a></p>

<?php include "includes/footer.php"; ?>
