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
    <title>واجهة إضافة منتج</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <div><strong>إضافة منتج جديد</strong></div>
            <div>
                <a href="dashboard.php" class="btn btn-primary">لوحة التحكم</a>
                <a href="products.php" class="btn btn-info">عرض المنتجات</a>
            </div>
        </div>

        <div class="box">
            <h2>واجهة إضافة منتج</h2>
            <form method="POST" action="process_product.php" enctype="multipart/form-data">
                <input type="hidden" name="action_type" value="add">
                <div class="form-group">
                    <label>اسم المنتج</label>
                    <input type="text" name="product_name" required>
                </div>
                <div class="form-group">
                    <label>سعر المنتج</label>
                    <input type="number" step="0.01" name="product_price" required>
                </div>
                <div class="form-group">
                    <label>كوبون الخصم</label>
                    <input type="number" step="0.01" name="discount_coupon" value="0" required>
                </div>
                <div class="form-group">
                    <label>المبلغ المتبقي (يُحسب تلقائياً إن تُرك فارغاً)</label>
                    <input type="number" step="0.01" name="remaining_amount">
                </div>
                <div class="form-group">
                    <label>صورة المنتج</label>
                    <input type="file" name="product_image" accept="image/*" required>
                </div>
                <button type="submit" class="btn-success">حفظ</button>
            </form>
        </div>
    </div>
</body>
</html>
