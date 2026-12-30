<?php
session_start();
include "db.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: index.php");
    exit();
}

// حذف منتج
if (isset($_GET["delete_id"])) {
    $del_id = (int)$_GET["delete_id"];
    $pdo->exec("DELETE FROM products WHERE product_id = $del_id");
    header("Location: products.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action_type = $_POST["action_type"];
    $name = trim($_POST["product_name"]);
    $price = (float)$_POST["product_price"];
    $coupon = (float)$_POST["discount_coupon"];

    if ($_POST["remaining_amount"] !== "") {
        $remaining = (float)$_POST["remaining_amount"];
    } else {
        $remaining = $price - $coupon;
    }

    // إضافة منتج جديد
    if ($action_type == "add") {
        $image_path = "";
        if (isset($_FILES["product_image"]) && $_FILES["product_image"]["error"] == 0) {
            $ext = pathinfo($_FILES["product_image"]["name"], PATHINFO_EXTENSION);
            $new_name = time() . "_" . rand(100, 999) . "." . $ext;
            $target = "uploads/" . $new_name;
            if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target)) {
                $image_path = $target;
            }
        }

        $sql = "INSERT INTO products (product_name, product_price, discount_coupon, remaining_amount, product_image)
                VALUES ('$name', $price, $coupon, $remaining, '$image_path')";
        $pdo->exec($sql);
        header("Location: products.php");
        exit();
    }

    // تحديث منتج موجود
    if ($action_type == "update") {
        $id = (int)$_POST["product_id"];
        $image_path = $_POST["old_image"];

        if (isset($_FILES["product_image"]) && $_FILES["product_image"]["error"] == 0) {
            $ext = pathinfo($_FILES["product_image"]["name"], PATHINFO_EXTENSION);
            $new_name = time() . "_" . rand(100, 999) . "." . $ext;
            $target = "uploads/" . $new_name;
            if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target)) {
                $image_path = $target;
            }
        }

        $sql = "UPDATE products
                SET product_name = '$name',
                    product_price = $price,
                    discount_coupon = $coupon,
                    remaining_amount = $remaining,
                    product_image = '$image_path'
                WHERE product_id = $id";
        $pdo->exec($sql);
        header("Location: products.php");
        exit();
    }
}
?>
