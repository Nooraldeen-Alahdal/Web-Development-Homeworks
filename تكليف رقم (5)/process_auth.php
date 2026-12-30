<?php
session_start();
include "db.php";

// تسجيل الخروج
if (isset($_GET["logout"])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action_type = $_POST["action_type"];

    // تسجيل الدخول
    if ($action_type == "login") {
        $username = trim($_POST["username"]);
        $password = trim($_POST["password"]);

        $stmt = $pdo->query("SELECT user_id, username, role FROM users WHERE username = '$username' AND password = '$password'");
        $userRow = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($userRow) {
            $_SESSION["user_id"] = $userRow["user_id"];
            $_SESSION["username"] = $userRow["username"];
            $_SESSION["role"] = $userRow["role"];

            if ($userRow["role"] == "admin") {
                header("Location: dashboard.php");
                exit();
            } else {
                header("Location: shop.php");
                exit();
            }
        } else {
            header("Location: index.php?msg=" . urlencode("اسم المستخدم أو كلمة السر غير صحيحة"));
            exit();
        }
    }

    // إضافة مستخدم جديد من لوحة التحكم (Admin فقط)
    if ($action_type == "add_user") {
        if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
            header("Location: index.php");
            exit();
        }

        $username = trim($_POST["username"]);
        $password = trim($_POST["password"]);
        $role = $_POST["role"]; // admin أو enduser

        $check = $pdo->query("SELECT user_id FROM users WHERE username = '$username'");
        if ($check->fetch(PDO::FETCH_ASSOC)) {
            header("Location: users.php?err=" . urlencode("اسم المستخدم موجود مسبقاً"));
            exit();
        }

        $pdo->exec("INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')");
        header("Location: users.php?ok=" . urlencode("تم إضافة المستخدم بنجاح"));
        exit();
    }
}
?>
