// data.js
// The products list and small functions used by the other files.
// Later, the products will come from the MySQL database.

const products = [
  {
    id: 1,
    name: "Braided Bread",
    category: "bread",
    price: 1.75,
    stock: 12,
    image: "images/braided-bread.jpg",
    description: "Soft white bread, braided by hand and baked until golden."
  },
  {
    id: 2,
    name: "Seeded Rolls",
    category: "bread",
    price: 1.50,
    stock: 20,
    image: "images/seeded-rolls.jpg",
    description: "A tray of soft rolls topped with sesame and sunflower seeds."
  },
  {
    id: 3,
    name: "Sesame Bagel",
    category: "bread",
    price: 0.60,
    stock: 30,
    image: "images/sesame-bagel.jpg",
    description: "A chewy bagel with a crisp crust and plenty of sesame."
  },
  {
    id: 4,
    name: "Soft Pretzel",
    category: "bread",
    price: 0.75,
    stock: 18,
    image: "images/soft-pretzel.jpg",
    description: "A twisted pretzel, crisp outside and soft inside."
  },
  {
    id: 5,
    name: "Strawberry Cream Cake",
    category: "cakes",
    price: 12.00,
    stock: 5,
    image: "images/strawberry-cake.jpg",
    description: "Light sponge cake with whipped cream and fresh strawberries."
  },
  {
    id: 6,
    name: "Red Velvet Cupcake",
    category: "cakes",
    price: 1.25,
    stock: 24,
    image: "images/red-velvet-cupcake.jpg",
    description: "Red velvet cupcake with a smooth cream cheese topping."
  },
  {
    id: 7,
    name: "Blueberry Muffin",
    category: "cakes",
    price: 1.00,
    stock: 16,
    image: "images/blueberry-muffin.jpg",
    description: "A soft muffin full of blueberries with a sugar crust."
  },
  {
    id: 8,
    name: "Pecan Pie",
    category: "cakes",
    price: 8.50,
    stock: 0,
    image: "images/pecan-pie.jpg",
    description: "A crisp pie filled with caramel and toasted pecans."
  },
  {
    id: 9,
    name: "Butter Croissant",
    category: "pastries",
    price: 0.90,
    stock: 25,
    image: "images/butter-croissant.jpg",
    description: "Flaky layers made with real butter, baked every morning."
  },
  {
    id: 10,
    name: "Raspberry Tart",
    category: "pastries",
    price: 2.25,
    stock: 10,
    image: "images/raspberry-tart.jpg",
    description: "A small tart with vanilla cream and fresh raspberries."
  },
  {
    id: 11,
    name: "Chocolate Crinkle Cookie",
    category: "pastries",
    price: 0.50,
    stock: 40,
    image: "images/crinkle-cookie.jpg",
    description: "A soft chocolate cookie rolled in powdered sugar."
  },
  {
    id: 12,
    name: "Chocolate Chip Cookie",
    category: "pastries",
    price: 0.50,
    stock: 40,
    image: "images/chocolate-chip-cookie.jpg",
    description: "A classic cookie with big chocolate chips."
  }
];

// Find one product by its id
function findProduct(id) {
  return products.find(function (product) {
    return product.id === Number(id);
  });
}

// 1.5 becomes "1.50 JOD"
function formatPrice(price) {
  return price.toFixed(2) + " JOD";
}

// Read a list (cart, orders, users, messages) from the browser
function readList(name) {
  const text = localStorage.getItem(name);
  return text ? JSON.parse(text) : [];
}

// Save a list in the browser
function saveList(name, list) {
  localStorage.setItem(name, JSON.stringify(list));
}

// The logged-in user, or null if nobody is logged in
function getUser() {
  return JSON.parse(localStorage.getItem("user"));
}
