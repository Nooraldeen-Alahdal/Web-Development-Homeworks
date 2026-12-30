<?php
session_start();
include "db.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->query("SELECT * FROM products ORDER BY product_id ASC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = count($products);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>واجهة المنتجات</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <div><strong>واجهة المنتجات (الإدارة)</strong></div>
            <div>
                <a href="add_product.php" class="btn btn-success">إضافة منتج</a>
                <a href="dashboard.php" class="btn btn-primary">لوحة التحكم</a>
                <a href="process_auth.php?logout=1" class="btn btn-danger">تسجيل خروج</a>
            </div>
        </div>

        <div class="cards-grid">
            <?php if ($count > 0) {
                for ($i = 0; $i < $count; $i++) {
                    $p = $products[$i]; ?>
                    <div class="product-card">
                        <?php if ($p["product_image"] != "") { ?>
                            <img src="<?php echo htmlspecialchars($p["product_image"]); ?>" alt="صورة المنتج">
                        <?php } else { ?>
                            <div style="height:170px;line-height:170px;background:#eee;border-radius:6px;margin-bottom:10px;">لا توجد صورة</div>
                        <?php } ?>
                        <div class="info-row"><strong>اسم المنتج:</strong> <?php echo htmlspecialchars($p["product_name"]); ?></div>
                        <div class="info-row"><strong>سعر المنتج:</strong> <?php echo $p["product_price"]; ?></div>
                        <div class="info-row"><strong>كوبون الخصم:</strong> <?php echo $p["discount_coupon"]; ?></div>
                        <div class="info-row"><strong>المبلغ المتبقي:</strong> <?php echo $p["remaining_amount"]; ?></div>
                        <div style="margin-top:10px;">
                            <a href="edit_product.php?id=<?php echo $p["product_id"]; ?>" class="btn btn-warning">تعديل</a>
                            <a href="process_product.php?delete_id=<?php echo $p["product_id"]; ?>" class="btn btn-danger">حذف</a>
                        </div>
                    </div>
            <?php }
            } else { ?>
                <div class="box">لا توجد منتجات مضافة حالياً.</div>
            <?php } ?>
        </div>
    </div>
</body>
</html>
