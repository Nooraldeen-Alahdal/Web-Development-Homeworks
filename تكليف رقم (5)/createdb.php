<?php
include "db.php";

// جدول المستخدمين مع نوع الحساب (admin / enduser)
$sqlUsersTable = "CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'enduser'
)";
$pdo->exec($sqlUsersTable);
echo "<p>تم إنشاء جدول users بنجاح.</p>";

// جدول المنتجات
$sqlProductsTable = "CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(150) NOT NULL,
    product_price DECIMAL(10, 2) NOT NULL,
    discount_coupon DECIMAL(10, 2) NOT NULL DEFAULT 0,
    remaining_amount DECIMAL(10, 2) NOT NULL,
    product_image VARCHAR(255) DEFAULT NULL
)";
$pdo->exec($sqlProductsTable);
echo "<p>تم إنشاء جدول products بنجاح.</p>";

// إضافة حساب المدير الافتراضي
$checkAdmin = $pdo->query("SELECT user_id FROM users WHERE username = 'admin'");
if (!$checkAdmin->fetch(PDO::FETCH_ASSOC)) {
    $pdo->exec("INSERT INTO users (username, password, role) VALUES ('admin', 'admin123', 'admin')");
    echo "<p>تم إضافة حساب المدير الافتراضي: (admin / admin123)</p>";
}

// إضافة حساب مستخدم عادي للتجربة
$checkUser = $pdo->query("SELECT user_id FROM users WHERE username = 'user'");
if (!$checkUser->fetch(PDO::FETCH_ASSOC)) {
    $pdo->exec("INSERT INTO users (username, password, role) VALUES ('user', '1234', 'enduser')");
    echo "<p>تم إضافة حساب المستخدم العادي للتجربة: (user / 1234)</p>";
}

echo '<br><a href="index.php">الانتقال إلى صفحة تسجيل الدخول</a>';
?>
