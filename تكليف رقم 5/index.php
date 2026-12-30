<?php
session_start();

// التحقق المباشر من الجلسة وتوجيه المستخدم حسب نوع حسابه
if (isset($_SESSION["role"])) {
    if ($_SESSION["role"] == "admin") {
        header("Location: dashboard.php");
        exit();
    } elseif ($_SESSION["role"] == "enduser") {
        header("Location: shop.php");
        exit();
    }
}

$msg = isset($_GET["msg"]) ? $_GET["msg"] : "";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="box">
        <h2>تسجيل الدخول</h2>
        <form method="POST" action="process_auth.php">
            <div class="form-group">
                <label>اسم المستخدم</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>كلمة السر</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" name="action_type" value="login" class="btn-primary">دخول</button>
        </form>

        <?php if ($msg != "") { ?>
            <div class="msg"><?php echo htmlspecialchars($msg); ?></div>
        <?php } ?>
    </div>
</body>
</html>
