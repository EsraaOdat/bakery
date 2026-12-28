<div dir="rtl">

# MiniShop - Sanabel Bakery

متجر إلكتروني صغير لمخبز. الزبون بيتصفح المنتجات وبيطلب منها، وصاحب المحل بيدير المنتجات والطلبات والرسائل.

**اللغات المستخدمة:** HTML5، CSS3، PHP، MySQL

---

## 1. تشغيل المشروع

**المطلوب:** برنامج [XAMPP](https://www.apachefriends.org)، فيه Apache وPHP وMySQL.

### الخطوة 1: انسخ المشروع

حط مجلد المشروع هون، وسمّيه `minishop`:

</div>

```
C:\xampp\htdocs\minishop
```

<div dir="rtl">

### الخطوة 2: شغّل XAMPP

افتح XAMPP Control Panel، واضغط **Start** جنب **Apache** وجنب **MySQL**.

### الخطوة 3: استورد قاعدة البيانات

1. افتح http://localhost/phpmyadmin
2. اضغط **Import**.
3. اختر ملف `database.sql` من مجلد المشروع.
4. اضغط زر الاستيراد بآخر الصفحة.

بتظهر قاعدة اسمها `minishop` فيها 6 جداول.

### الخطوة 4: افتح الموقع

http://localhost/minishop/

### حسابات للتجربة

| النوع | الإيميل | كلمة السر |
|---|---|---|
| الأدمن | admin@sanabel.example | admin123 |
| زبون | sara@example.com | customer123 |

### إذا صارت مشكلة

| المشكلة | الحل |
|---|---|
| كود PHP ظاهر كنص | افتح الموقع من `http://localhost/minishop/`، مش بالضغط المزدوج على الملف |
| `Connection refused` | شغّل MySQL من XAMPP |
| `Unknown database 'minishop'` | استورد `database.sql` (الخطوة 3) |
| `Access denied for user 'root'` | حط كلمة سر MySQL تبعتك في `includes/db.php` |
| `database exists` وقت الاستيراد | احذف قاعدة `minishop` من phpMyAdmin، واستورد من جديد |

---

## 2. صفحات الموقع

| الصفحة | الملف | مين بيستخدمها | شو بتعمل |
|---|---|---|---|
| الرئيسية | `index.php` | الكل | تعريف بالمخبز و4 منتجات |
| المنتجات | `products.php` | الكل | كل المنتجات، مع بحث وفلتر |
| تفاصيل المنتج | `product.php` | الكل | صورة ووصف وسعر وكمية |
| السلة | `cart.php` | الكل | المنتجات المختارة والمجموع |
| التسجيل | `register.php` | الكل | حساب جديد |
| الدخول | `login.php` | الكل | تسجيل الدخول |
| إتمام الطلب | `checkout.php` | زبون مسجّل دخول | حفظ الطلب |
| طلباتي | `my-orders.php` | زبون مسجّل دخول | طلبات الزبون وحالتها |
| اتصل بنا | `contact.php` | الكل | إرسال رسالة |
| إدارة المنتجات | `admin/products.php` | الأدمن | عرض وإضافة وتعديل وحذف |
| إدارة الطلبات | `admin/orders.php` | الأدمن | عرض الطلبات وتغيير حالتها |
| الرسائل | `admin/messages.php` | الأدمن | قراءة رسائل الزباين |

---

## 3. ترتيب الملفات

</div>

```
minishop/
  *.php              storefront pages
  admin/             admin pages
  includes/          shared parts
    db.php             session and database connection
    header.php         top of every page
    footer.php         bottom of every page
    admin-header.php   top of admin pages
    admin-footer.php   bottom of admin pages
    admin-check.php    only the admin can enter
    product-card.php   one product card
    cart-items.php     cart products and total
    upload-image.php   check and save the image
  css/style.css      all the styles
  images/            photos
  database.sql       tables and sample data
```

<div dir="rtl">

---

## 4. قاعدة البيانات

| الجدول | شو فيه | مربوط بـ |
|---|---|---|
| `users` | الزباين والأدمن | |
| `categories` | الأقسام | |
| `products` | المنتجات | `categories` |
| `orders` | الطلبات | `users` |
| `order_items` | المنتجات جوّا كل طلب | `orders` و`products` |
| `messages` | رسائل اتصل بنا | |

---

## 5. CRUD: كله بنفس الأسلوب

CRUD يعني أربع عمليات، وكل عملية إلها ملف:

| العملية | أمر SQL | المنتجات | السلة | الطلبات |
|---|---|---|---|---|
| عرض (Read) | `SELECT` | `products.php` | `cart.php` | `orders.php` |
| إضافة (Create) | `INSERT` | `product-add.php` | `cart-add.php` | `checkout.php` |
| تعديل (Update) | `UPDATE` | `product-edit.php` | `cart-edit.php` | `order-edit.php` |
| حذف (Delete) | `DELETE` | `product-delete.php` | `cart-delete.php` | |

السلة محفوظة بالـ session مش بقاعدة البيانات، فبتستخدم `$_SESSION["cart"]` بدل أوامر الإضافة والتعديل والحذف.

### الخطوات بصفحات الإضافة والتعديل

1. نقرأ الفورم من `$_POST`.
2. نفحص البيانات.
3. نحفظ بقاعدة البيانات.
4. نرجع للقائمة بـ `header("Location: ...")`.

### كل أمر لقاعدة البيانات 3 أسطر

</div>

```php
$sql = "SELECT * FROM products WHERE id = ?";  // 1. write the SQL
$query = $db->prepare($sql);                   // 2. prepare it
$query->execute([$id]);                        // 3. run it, $id replaces the ?
```

<div dir="rtl">

وبعد `SELECT` بنجيب النتيجة:
- `$query->fetch()` لصف واحد.
- `$query->fetchAll()` لكل الصفوف.

---

## 6. الحماية

| الخطر | الحل بالمشروع |
|---|---|
| سرقة كلمات السر | `password_hash` عند التسجيل، و`password_verify` عند الدخول |
| SQL Injection | `prepare` و`?` بكل أمر |
| كود خبيث داخل النص (XSS) | `htmlspecialchars` عند عرض النصوص |
| دخول صفحات الإدارة | `admin-check.php` بيفحص إنه المستخدم أدمن |
| رفع ملف مش صورة | `upload-image.php` بيفحص النوع والحجم |

---

## 7. لسا مش مضاف

- JavaScript وjQuery وAJAX
- Bootstrap

مصادر الصور ورخصها موجودة في `images/credits.txt`.

</div>
