MiniShop - Sanabel Bakery
HTML5, CSS3, PHP and MySQL

TEAM MEMBERS (fill this in)
1. Name:              ID:
2. Name:              ID:
3. Name:              ID:

HOW TO RUN ON XAMPP
1. Copy the project folder into C:\xampp\htdocs and name it "minishop".
2. Open XAMPP and start Apache and MySQL.
3. Import the database (see below).
4. Open http://localhost/minishop/ in the browser.

HOW TO IMPORT THE DATABASE
1. Open http://localhost/phpmyadmin
2. Click "Import", choose database.sql, then click the import button.
3. To import it again, delete the "minishop" database first.

LOGIN FOR TESTING
Admin:    admin@sanabel.example / admin123
Customer: sara@example.com / customer123

ADMIN PAGES
Login with the admin account. Other users cannot open these pages.

FILES
*.php           storefront pages
includes/       shared parts: header, footer, product card, database connection,
                admin check, cart items,
                admin header and footer
admin/          admin pages: products, orders, messages, and the add/edit product form
css/style.css   all the styles (one file)
database.sql    database tables and sample data
images/         photos (sources are in images/credits.txt)

NOTES
- Working with PHP: Home, Products (search and category), Product Details,
  Register, Login, Logout, Cart, Checkout, My Orders,
  Contact Us and the admin pages.
- Not added yet: JavaScript, jQuery and Bootstrap.
- The pages need Apache. They do not work by double-clicking the file.
- AI help: the first version of the pages, PHP and database.sql was written with Claude Code.
