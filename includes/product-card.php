<!-- One product card. It needs the variable $product -->
<article class="card">
  <a href="product.php?id=<?php echo $product["id"]; ?>">
    <img src="images/<?php echo htmlspecialchars($product["image"]); ?>" alt="<?php echo htmlspecialchars($product["name"]); ?>">
  </a>
  <h3><?php echo htmlspecialchars($product["name"]); ?></h3>
  <p class="price"><?php echo $product["price"]; ?> JOD</p>

  <?php if ($product["stock"] > 0) { ?>
    <form action="cart.php" method="post">
      <input type="hidden" name="action" value="add">
      <input type="hidden" name="id" value="<?php echo $product["id"]; ?>">
      <input type="hidden" name="quantity" value="1">
      <button class="button" type="submit">Add to Cart</button>
    </form>
  <?php } else { ?>
    <p>Out of stock</p>
  <?php } ?>
</article>
