// orders.js
// My Orders page: show the orders of the logged-in customer.

function showMyOrders(user) {
  const myOrders = readList("orders").filter(function (order) {
    return order.email === user.email;
  });

  myOrders.forEach(function (order) {
    const itemNames = order.items.map(function (item) {
      return findProduct(item.id).name + " x " + item.quantity;
    });

    const row = $("<tr>");
    row.append($("<td>").text(order.number));
    row.append($("<td>").text(order.date));
    row.append($("<td>").text(itemNames.join(", ")));
    row.append($("<td>").text(formatPrice(order.total)));
    row.append($("<td>").text(order.status));
    $("#order-rows").append(row);
  });

  $("#orders-box").toggle(myOrders.length > 0);
  $("#no-orders").toggle(myOrders.length === 0);
}

if (currentUser) {
  showMyOrders(currentUser);
} else {
  window.location.href = "login.html"; // must login first
}
