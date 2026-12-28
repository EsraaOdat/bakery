// forms.js
// Validation for all forms, using plain JavaScript.
// The rules (required, pattern, minlength) are written in the HTML.

// ---------- Validation ----------

// Check one field. Show its data-error text if it is wrong.
function checkField(field) {
  const errorBox = field.nextElementSibling;
  const isEmpty = field.required && field.value.trim() === "";
  const isValid = field.checkValidity() && !isEmpty;

  errorBox.textContent = isValid ? "" : field.dataset.error;
  field.classList.toggle("wrong", !isValid);
  return isValid;
}

// Check every field that has data-error
function checkForm(form) {
  let formIsValid = true;

  form.querySelectorAll("[data-error]").forEach(function (field) {
    if (!checkField(field)) {
      formIsValid = false;
    }
  });
  return formIsValid;
}

// Show an error under one field
function showError(field, text) {
  field.nextElementSibling.textContent = text;
  field.classList.add("wrong");
}

document.querySelectorAll("form").forEach(function (form) {
  form.noValidate = true; // use our messages, not the browser's

  // Check a field again when the user changes it
  form.addEventListener("change", function (event) {
    if (event.target.dataset.error) {
      checkField(event.target);
    }
  });
});

// ---------- Register ----------

const registerForm = document.getElementById("register-form");

if (registerForm) {
  registerForm.addEventListener("submit", function (event) {
    event.preventDefault();
    const password = document.getElementById("password");
    const confirmPassword = document.getElementById("confirm-password");
    const email = document.getElementById("email");

    if (!checkForm(registerForm)) {
      return;
    }
    if (password.value !== confirmPassword.value) {
      showError(confirmPassword, confirmPassword.dataset.error);
      return;
    }

    const users = readList("users");
    const newEmail = email.value.trim().toLowerCase();
    const emailExists = users.some(function (user) {
      return user.email === newEmail;
    });

    if (emailExists || newEmail === "admin@sanabel.example") {
      showError(email, "This email already has an account. Please login.");
      return;
    }

    // We do not save the password here. PHP will save it with password_hash.
    users.push({
      name: document.getElementById("name").value.trim(),
      email: newEmail,
      phone: document.getElementById("phone").value,
      role: "customer"
    });
    saveList("users", users);
    window.location.href = "login.html";
  });
}

// ---------- Login ----------

const loginForm = document.getElementById("login-form");

if (loginForm) {
  loginForm.addEventListener("submit", function (event) {
    event.preventDefault();
    if (!checkForm(loginForm)) {
      return;
    }

    const email = document.getElementById("email");
    const typedEmail = email.value.trim().toLowerCase();
    let user = readList("users").find(function (oneUser) {
      return oneUser.email === typedEmail;
    });

    if (typedEmail === "admin@sanabel.example") {
      user = { name: "Admin", email: typedEmail, role: "admin" };
    }

    if (!user) {
      showError(email, "No account with this email. Please register first.");
      return;
    }

    localStorage.setItem("user", JSON.stringify(user));

    if (user.role === "admin") {
      window.location.href = "admin/products.html";
    } else if (readList("cart").length > 0) {
      window.location.href = "cart.html";
    } else {
      window.location.href = "index.html";
    }
  });
}

// ---------- Checkout ----------

const checkoutForm = document.getElementById("checkout-form");

if (checkoutForm) {
  const user = getUser();
  const cart = readList("cart");
  let total = 0;

  cart.forEach(function (item) {
    total += findProduct(item.id).price * item.quantity;
  });

  if (!user) {
    window.location.href = "login.html"; // must login first
  } else if (cart.length === 0) {
    window.location.href = "cart.html"; // nothing to buy
  } else {
    document.getElementById("checkout-total").textContent = formatPrice(total);
    document.getElementById("name").value = user.name;
    document.getElementById("phone").value = user.phone || "";
  }

  checkoutForm.addEventListener("submit", function (event) {
    event.preventDefault();
    if (!checkForm(checkoutForm)) {
      return;
    }

    const orders = readList("orders");
    const order = {
      number: 1001 + orders.length,
      email: user.email,
      name: document.getElementById("name").value.trim(),
      phone: document.getElementById("phone").value,
      address: document.getElementById("address").value.trim(),
      notes: document.getElementById("notes").value.trim(),
      date: new Date().toLocaleDateString("en-GB"),
      items: cart,
      total: total,
      status: "Pending"
    };
    orders.push(order);
    saveList("orders", orders);
    saveList("cart", []); // empty the cart
    updateCartCount();

    document.getElementById("order-number").textContent = order.number;
    checkoutForm.classList.add("hidden");
    document.getElementById("order-done").classList.remove("hidden");
  });
}

// ---------- Contact ----------

const contactForm = document.getElementById("contact-form");

if (contactForm) {
  contactForm.addEventListener("submit", function (event) {
    event.preventDefault();
    if (!checkForm(contactForm)) {
      return;
    }

    const messages = readList("messages");
    messages.push({
      name: document.getElementById("name").value.trim(),
      email: document.getElementById("email").value.trim(),
      text: document.getElementById("text").value.trim(),
      date: new Date().toLocaleDateString("en-GB")
    });
    saveList("messages", messages);
    contactForm.reset();
    showMessage("Thank you! Your message was sent.");
  });
}
