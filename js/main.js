// main.js
// Code used on every page: menu, login link, cart number and messages.

// Show a small message, then hide it
function showMessage(text) {
  $("#message").text(text).stop(true, true).fadeIn(200).delay(2000).fadeOut(400);
}

// Show how many items are in the cart
function updateCartCount() {
  let count = 0;
  readList("cart").forEach(function (item) {
    count += item.quantity;
  });
  $("#cart-count").text(count);
}

// Open and close the menu on mobile
$("#menu-button").on("click", function () {
  $("#main-nav").slideToggle(200);
  const isOpen = $(this).attr("aria-expanded") === "true";
  $(this).attr("aria-expanded", String(!isOpen));
});

// If a user is logged in, change "Login" to "Logout"
const currentUser = getUser();

if (currentUser) {
  $("#login-link").text("Logout (" + currentUser.name + ")").addClass("logout-link");

  if (currentUser.role === "admin") {
    $("#login-link").before('<a href="admin/products.html">Admin</a>');
  }
}

$(".logout-link").on("click", function (event) {
  event.preventDefault();
  localStorage.removeItem("user");

  // Admin pages are inside a folder, so they need "../"
  const isAdminPage = $(this).attr("id") !== "login-link";
  window.location.href = isAdminPage ? "../index.html" : "index.html";
});

updateCartCount();
