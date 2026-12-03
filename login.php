<?php
session_start();
require 'db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $personnel = trim($_POST['personnel']);
    $password  = $_POST['password'];

    $sql = "SELECT ID, PasswordHash, IsRegistered FROM Users WHERE PersonnelCode = ?";
    $stmt = sqlsrv_query($conn, $sql, array($personnel));
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

    if (!$row) {
        $error = 'کد پرسنلی یا رمز اشتباه است.';
    } elseif ($row['IsRegistered'] != 1) {
        $error = 'ثبت‌نام شما کامل نشده است.';
    } elseif (!password_verify($password, $row['PasswordHash'])) {
        $error = 'کد پرسنلی یا رمز اشتباه است.';
    } else {
        $_SESSION['user_id'] = $row['ID'];
        $_SESSION['personnel'] = $personnel;
        header('Location: dashboard.php'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ورود به سیستم</title>
    <style>
        body { font-family:B Ferdosi;font-size: 25px; background:#e9ecef; padding:40px;}
        .box { background:#fff; max-width:420px; margin:auto; padding:25px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,.1);}
        input { width:100%; padding:10px; margin:8px 0; box-sizing:border-box; border:1px solid #ccc; border-radius:4px; font-family:B Ferdosi;font-size: 25px;}
        button { background:#007bff; color:#fff; padding:12px; border:none; width:100%; border-radius:4px; font-family:B Ferdosi;font-size: 25px; cursor:pointer;}
        .err { color:#c00; text-align:center;}
        a { display:block; text-align:center; margin-top:12px; color:#555; text-decoration:none;}
    </style>
</head>
<body>
<div class="box">
    <h2 style="text-align:center;">ورود به سیستم کنترل کیفیت</h2>
    <?php if ($error): ?><p class="err"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="POST">
        <label>کد پرسنلی:</label>
        <input type="text" name="personnel" required>
        <label>رمز عبور:</label>
        <input type="password" name="password" required>
        <button type="submit">ورود</button>
    </form>
    <a href="register_step1.php">اولین ورود / ثبت‌نام</a>
</div>
</body>
</html>