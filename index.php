<?php
// READ: show 4 products on the home page
include "includes/db.php";

// Get 4 products to show on the home page
$sql = "SELECT * FROM products LIMIT 4";
$query = $db->prepare($sql);
$query->execute();
$products = $query->fetchAll();

$title = "Home";
include "includes/header.php";
?>

    <section class="row">
      <div>
        <h1>Fresh from our oven every morning</h1>
        <p>We are a small local bakery. We make bread, cakes and pastries by hand, and you can order them here.</p>
        <a class="button" href="products.php">Shop all products</a>
      </div>
      <img src="images/hero.jpg" alt="Different kinds of fresh bread">
    </section>

    <section>
      <h2>Featured products</h2>
      <div class="cards">
        <?php
        foreach ($products as $product) {
          include "includes/product-card.php";
        }
        ?>
      </div>
    </section>

<?php include "includes/footer.php"; ?>
