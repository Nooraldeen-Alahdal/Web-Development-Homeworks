<?php
session_start();
include "db.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->query("SELECT user_id, username, role FROM users ORDER BY user_id ASC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$ok = isset($_GET["ok"]) ? $_GET["ok"] : "";
$err = isset($_GET["err"]) ? $_GET["err"] : "";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المستخدمين</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <div><strong>إدارة المستخدمين</strong></div>
            <div>
                <a href="dashboard.php" class="btn btn-primary">لوحة التحكم</a>
                <a href="process_auth.php?logout=1" class="btn btn-danger">تسجيل خروج</a>
            </div>
        </div>

        <div class="box">
            <h3>إنشاء حساب جديد</h3>
            <form method="POST" action="process_auth.php">
                <input type="hidden" name="action_type" value="add_user">
                <div class="form-group">
                    <label>اسم المستخدم</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>كلمة السر</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>نوع الحساب</label>
                    <select name="role" size="2" required>
                        <option value="admin">admin</option>
                        <option value="enduser" selected>enduser</option>
                    </select>
                </div>
                <button type="submit" class="btn-success">حفظ</button>
            </form>

            <?php if ($err != "") { ?><div class="msg"><?php echo htmlspecialchars($err); ?></div><?php } ?>
            <?php if ($ok != "") { ?><div class="msg-success"><?php echo htmlspecialchars($ok); ?></div><?php } ?>
        </div>

        <table>
            <thead>
                <tr>
                    <th>الرقم</th>
                    <th>اسم المستخدم</th>
                    <th>نوع الحساب</th>
                </tr>
            </thead>
            <tbody>
                <?php for ($i = 0; $i < count($users); $i++) { ?>
                    <tr>
                        <td><?php echo $users[$i]["user_id"]; ?></td>
                        <td><?php echo htmlspecialchars($users[$i]["username"]); ?></td>
                        <td><?php echo htmlspecialchars($users[$i]["role"]); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
