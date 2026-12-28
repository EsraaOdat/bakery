// shop.js
// Home, Products and Product Details pages.

// ---------- Add to cart ----------

function addToCart(id, quantity) {
  const product = findProduct(id);
  const cart = readList("cart");
  let item = cart.find(function (cartItem) {
    return cartItem.id === product.id;
  });

  // If the product is not in the cart, add it with quantity 0
  if (!item) {
    item = { id: product.id, quantity: 0 };
    cart.push(item);
  }

  // Do not add more than we have
  if (item.quantity + quantity > product.stock) {
    showMessage("Sorry, we only have " + product.stock + " of this product.");
    return;
  }

  item.quantity += quantity;
  saveList("cart", cart);
  updateCartCount();
  showMessage(product.name + " was added to your cart.");
}

$(".add-to-cart").on("click", function () {
  addToCart($(this).data("id"), 1);
});

// ---------- Search and filter (products.html) ----------

function filterProducts() {
  const searchText = $("#search").val().trim().toLowerCase();
  const category = $("#category").val();
  let found = 0;

  $("#product-list .card").each(function () {
    const name = $(this).find("h3").text().toLowerCase();
    const sameName = name.includes(searchText);
    const sameCategory = category === "all" || $(this).data("category") === category;
    const show = sameName && sameCategory;

    $(this).toggle(show);
    if (show) {
      found++;
    }
  });

  $("#no-results").toggle(found === 0);
}

$("#search").on("input", filterProducts);
$("#category").on("change", filterProducts);

// ---------- Product details (product.html) ----------

function showProduct() {
  // product.html?id=5  ->  id is 5
  const id = new URLSearchParams(window.location.search).get("id") || 1;
  const product = findProduct(id);

  if (!product) {
    $("#product-details").html('<p>Product not found. <a href="products.html">Back to products</a></p>');
    return;
  }

  $("#product-image").attr({ src: product.image, alt: product.name });
  $("#product-name").text(product.name);
  $("#product-price").text(formatPrice(product.price));
  $("#product-description").text(product.description);
  $("#quantity").attr("max", product.stock);

  if (product.stock > 0) {
    $("#product-stock").text("In stock (" + product.stock + " available)");
  } else {
    $("#product-stock").text("Out of stock").attr("class", "out-of-stock");
    $("#quantity, #add-button").prop("disabled", true);
  }

  $("#add-button").on("click", function () {
    const quantity = Number($("#quantity").val());

    if (!Number.isInteger(quantity) || quantity < 1) {
      showMessage("Quantity must be 1 or more.");
      return;
    }
    addToCart(product.id, quantity);
  });
}

if ($("#product-details").length > 0) {
  showProduct();
}
