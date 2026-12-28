<!-- One product card. It needs the variable $product -->
<article class="card">
  <a href="product.php?id=<?php echo $product["id"]; ?>">
    <img src="images/<?php echo htmlspecialchars($product["image"]); ?>" alt="<?php echo htmlspecialchars($product["name"]); ?>">
  </a>
  <h3><?php echo htmlspecialchars($product["name"]); ?></h3>
  <p class="price"><?php echo $product["price"]; ?> JOD</p>

  <?php if ($product["stock"] > 0) { ?>
    <a class="button" href="cart.php">Add to Cart</a>
  <?php } else { ?>
    <p>Out of stock</p>
  <?php } ?>
</article>
