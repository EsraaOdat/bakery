// cart.js
// Cart page: show items, change quantity, remove item, calculate total.

function showCart() {
  const cart = readList("cart");
  let total = 0;
  $("#cart-rows").empty();

  cart.forEach(function (item) {
    const product = findProduct(item.id);
    const subtotal = product.price * item.quantity;
    total += subtotal;

    $("#cart-rows").append(`
      <tr data-id="${product.id}">
        <td>${product.name}</td>
        <td>${formatPrice(product.price)}</td>
        <td>
          <input type="number" class="cart-quantity" value="${item.quantity}"
                 min="1" max="${product.stock}" aria-label="Quantity of ${product.name}">
        </td>
        <td>${formatPrice(subtotal)}</td>
        <td><button class="button light remove-item" type="button">Remove</button></td>
      </tr>
    `);
  });

  $("#cart-total").text(formatPrice(total));
  $("#cart-section").toggle(cart.length > 0);
  $("#empty-cart").toggle(cart.length === 0);
  updateCartCount();
}

// The rows are added by JavaScript, so we listen on the table body

// Change quantity
$("#cart-rows").on("change", ".cart-quantity", function () {
  const id = $(this).closest("tr").data("id");
  const quantity = Number($(this).val());
  const stock = findProduct(id).stock;
  const cart = readList("cart");

  if (Number.isInteger(quantity) && quantity >= 1 && quantity <= stock) {
    cart.find(function (item) {
      return item.id === id;
    }).quantity = quantity;
    saveList("cart", cart);
  } else {
    showMessage("Quantity must be from 1 to " + stock + ".");
  }
  showCart();
});

// Remove item
$("#cart-rows").on("click", ".remove-item", function () {
  const row = $(this).closest("tr");
  const id = row.data("id");

  if (!confirm("Remove this item from your cart?")) {
    return;
  }

  const newCart = readList("cart").filter(function (item) {
    return item.id !== id;
  });
  saveList("cart", newCart);
  row.fadeOut(300, showCart);
});

showCart();
