// admin.js
// Admin pages: products, orders and messages.
// We use .text() to print user data, so HTML code inside it cannot run.

// Only the admin can stay here.
// This is only for the demo. The real check must be in PHP with sessions.
if (!currentUser || currentUser.role !== "admin") {
  window.location.href = "../login.html";
}

// ---------- Products ----------

let editId = null; // null = add a new product, number = edit this product

function showAdminProducts() {
  $("#admin-products").empty();

  products.forEach(function (product) {
    // Product images are in the main folder. New uploads start with "blob:".
    const isUpload = product.image.startsWith("blob:");
    const imagePath = isUpload ? product.image : "../" + product.image;

    const row = $("<tr>").attr("data-id", product.id);
    row.append($("<td>").append($("<img>").attr({ src: imagePath, alt: "", width: 64 })));
    row.append($("<td>").text(product.name));
    row.append($("<td>").text(product.category));
    row.append($("<td>").text(formatPrice(product.price)));
    row.append($("<td>").text(product.stock));
    row.append(`
      <td>
        <button class="button light edit-product" type="button">Edit</button>
        <button class="button light delete-product" type="button">Delete</button>
      </td>
    `);
    $("#admin-products").append(row);
  });
}

// Open the form. If there is a product, fill the form with it.
function openProductForm(product) {
  $("#product-form")[0].reset();
  $("#product-form .error").text("");
  $("#product-form .wrong").removeClass("wrong");
  $("#product-image").prop("required", !product); // a new product needs an image

  if (product) {
    editId = product.id;
    $("#form-title").text("Edit product");
    $("#product-name").val(product.name);
    $("#product-category").val(product.category);
    $("#product-price").val(product.price);
    $("#product-stock").val(product.stock);
  } else {
    editId = null;
    $("#form-title").text("Add a product");
  }

  $("#product-form").slideDown(200);
  $("#product-name").trigger("focus");
}

// Check the image type and size
function imageIsValid(file) {
  const types = ["image/jpeg", "image/png"];
  const maxSize = 2 * 1024 * 1024; // 2 MB
  return types.includes(file.type) && file.size <= maxSize;
}

$("#new-product").on("click", function () {
  openProductForm(null);
});

$("#cancel-product").on("click", function () {
  $("#product-form").slideUp(200);
});

$("#admin-products").on("click", ".edit-product", function () {
  const id = $(this).closest("tr").data("id");
  openProductForm(findProduct(id));
});

$("#admin-products").on("click", ".delete-product", function () {
  const id = $(this).closest("tr").data("id");
  const product = findProduct(id);

  if (confirm("Delete " + product.name + "?")) {
    products.splice(products.indexOf(product), 1);
    $("#product-form").slideUp(200);
    showAdminProducts();
  }
});

$("#product-form").on("submit", function (event) {
  event.preventDefault();
  const imageField = $("#product-image")[0];
  const file = imageField.files[0];

  if (!checkForm(this)) {
    return;
  }
  if (file && !imageIsValid(file)) {
    showError(imageField, imageField.dataset.error);
    return;
  }

  let product = findProduct(editId);

  if (editId === null) {
    product = { id: Date.now(), description: "" }; // the time is a simple unique id
    products.push(product);
  }

  product.name = $("#product-name").val().trim();
  product.category = $("#product-category").val();
  product.price = Number($("#product-price").val());
  product.stock = Number($("#product-stock").val());
  if (file) {
    product.image = URL.createObjectURL(file);
  }

  $("#product-form").slideUp(200);
  showAdminProducts();
  showMessage("Product saved.");
});

// ---------- Orders ----------

function showAdminOrders() {
  const orders = readList("orders");
  const statuses = ["Pending", "Confirmed", "Delivered", "Cancelled"];

  orders.forEach(function (order) {
    const select = $("<select>").addClass("order-status");
    select.attr({ "data-number": order.number, "aria-label": "Status of order " + order.number });
    statuses.forEach(function (status) {
      select.append($("<option>").text(status));
    });
    select.val(order.status);

    const row = $("<tr>");
    row.append($("<td>").text(order.number));
    row.append($("<td>").text(order.name));
    row.append($("<td>").text(order.phone));
    row.append($("<td>").text(order.address));
    row.append($("<td>").text(order.date));
    row.append($("<td>").text(formatPrice(order.total)));
    row.append($("<td>").append(select));
    $("#admin-orders").append(row);
  });

  $("#no-admin-orders").toggle(orders.length === 0);
}

$("#admin-orders").on("change", ".order-status", function () {
  const number = $(this).data("number");
  const orders = readList("orders");

  orders.find(function (order) {
    return order.number === number;
  }).status = $(this).val();
  saveList("orders", orders);
  showMessage("Order " + number + " is now " + $(this).val() + ".");
});

// ---------- Messages ----------

function showAdminMessages() {
  const messages = readList("messages");

  messages.forEach(function (message) {
    const row = $("<tr>");
    row.append($("<td>").text(message.name));
    row.append($("<td>").text(message.email));
    row.append($("<td>").text(message.text));
    row.append($("<td>").text(message.date));
    $("#admin-messages").append(row);
  });

  $("#no-admin-messages").toggle(messages.length === 0);
}

// Each function fills its own table. If the table is not on this page, nothing happens.
showAdminProducts();
showAdminOrders();
showAdminMessages();
