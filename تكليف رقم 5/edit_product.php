<?php
session_start();
include "db.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: index.php");
    exit();
}

if (!isset($_GET["id"])) {
    header("Location: products.php");
    exit();
}

$id = (int)$_GET["id"];
$stmt = $pdo->query("SELECT * FROM products WHERE product_id = $id");
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: products.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>واجهة تعديل المنتجات</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <div><strong>تعديل المنتج</strong></div>
            <div>
                <a href="products.php" class="btn btn-info">العودة للمنتجات</a>
                <a href="dashboard.php" class="btn btn-primary">لوحة التحكم</a>
            </div>
        </div>

        <div class="box">
            <h2>واجهة تعديل المنتجات</h2>
            <form method="POST" action="process_product.php" enctype="multipart/form-data">
                <input type="hidden" name="action_type" value="update">
                <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                <input type="hidden" name="old_image" value="<?php echo htmlspecialchars($product['product_image']); ?>">

                <div class="form-group">
                    <label>اسم المنتج</label>
                    <input type="text" name="product_name" value="<?php echo htmlspecialchars($product['product_name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>سعر المنتج</label>
                    <input type="number" step="0.01" name="product_price" value="<?php echo $product['product_price']; ?>" required>
                </div>
                <div class="form-group">
                    <label>كوبون الخصم</label>
                    <input type="number" step="0.01" name="discount_coupon" value="<?php echo $product['discount_coupon']; ?>" required>
                </div>
                <div class="form-group">
                    <label>المبلغ المتبقي</label>
                    <input type="number" step="0.01" name="remaining_amount" value="<?php echo $product['remaining_amount']; ?>" required>
                </div>
                <div class="form-group">
                    <label>صورة المنتج (اختياري عند التعديل)</label>
                    <input type="file" name="product_image" accept="image/*">
                </div>
                <button type="submit" class="btn-success">تحديث</button>
            </form>
        </div>
    </div>
</body>
</html>
