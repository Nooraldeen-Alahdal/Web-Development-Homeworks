<?php
session_start();
include "db.php";

if (!isset($_SESSION["role"])) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->query("SELECT * FROM products ORDER BY product_id ASC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = count($products);
$total_remaining = 0;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>واجهة عرض منتجات المحل</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <div>مرحباً: <strong><?php echo htmlspecialchars($_SESSION["username"]); ?></strong> | واجهة عرض منتجات المحل</div>
            <a href="process_auth.php?logout=1" class="btn btn-danger">تسجيل خروج</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>اسم المنتج</th>
                    <th>سعر المنتج</th>
                    <th>كوبون الخصم</th>
                    <th>المبلغ المتبقي</th>
                    <th>صورة المنتج</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($count > 0) {
                    for ($i = 0; $i < $count; $i++) {
                        $p = $products[$i];
                        $total_remaining += (float)$p["remaining_amount"]; ?>
                        <tr>
                            <td><?php echo htmlspecialchars($p["product_name"]); ?></td>
                            <td><?php echo $p["product_price"]; ?></td>
                            <td><?php echo $p["discount_coupon"]; ?></td>
                            <td><?php echo $p["remaining_amount"]; ?></td>
                            <td>
                                <?php if ($p["product_image"] != "") { ?>
                                    <img src="<?php echo htmlspecialchars($p["product_image"]); ?>" alt="صورة المنتج">
                                <?php } else { ?>
                                    بدون صورة
                                <?php } ?>
                            </td>
                        </tr>
                <?php } ?>
                    <tr class="total-row">
                        <td colspan="3">الإجمالي (المبلغ المتبقي)</td>
                        <td colspan="2"><?php echo $total_remaining; ?></td>
                    </tr>
                <?php } else { ?>
                    <tr>
                        <td colspan="5">لا توجد منتجات متاحة حالياً</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
