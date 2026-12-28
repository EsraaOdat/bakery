MiniShop - Sanabel Bakery
Static pages (HTML5 and CSS3) and the database file

TEAM MEMBERS (fill this in)
1. Name:              ID:
2. Name:              ID:
3. Name:              ID:

HOW TO RUN ON XAMPP
1. Copy the project folder into C:\xampp\htdocs and name it "minishop".
2. Open XAMPP and start Apache.
3. Open http://localhost/minishop/ in the browser.

HOW TO IMPORT THE DATABASE
1. Start MySQL in XAMPP.
2. Open http://localhost/phpmyadmin
3. Click "Import", choose database.sql, then click the import button.
4. To import it again, delete the "minishop" database first.

LOGIN FOR TESTING (will work after PHP is added)
Admin:    admin@sanabel.example / admin123
Customer: sara@example.com / customer123

ADMIN PAGES
Open the "Admin area" link in the footer. There is no login yet.

FILES
*.html          storefront pages
admin/          admin pages: products, orders, messages
css/style.css   all the styles (one file)
database.sql    database tables and sample data
images/         photos (sources are in images/credits.txt)

NOTES
- The products, cart, orders and messages are examples written in the HTML.
- There is no JavaScript, form validation or PHP yet.
- The pages are not connected to the database yet. This needs PHP.
- The inputs need a "name" attribute when PHP is added.
- AI help: the first version of the pages and database.sql was written with Claude Code.
