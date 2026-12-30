<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <div>مرحباً يا مدير: <strong><?php echo htmlspecialchars($_SESSION["username"]); ?></strong></div>
            <a href="process_auth.php?logout=1" class="btn btn-danger">تسجيل خروج</a>
        </div>

        <div class="box">
            <h2>لوحة التحكم</h2>
            <p>اختر العملية المطلوبة:</p>
            <a href="add_product.php" class="btn btn-success">انقر لإضافة منتج</a>
            <a href="products.php" class="btn btn-info">انقر لعرض وإدارة المنتجات</a>
            <a href="users.php" class="btn btn-primary">انقر لإدارة المستخدمين</a>
        </div>
    </div>
</body>
</html>
