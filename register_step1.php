<?php
session_start();
require 'db.php';

$error = '';
$otp_shown = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $personnel = trim($_POST['personnel']);
    $phone     = trim($_POST['phone']);

    if ($personnel === '' || $phone === '') {
        $error = 'کد پرسنلی و شماره همراه را وارد کنید.';
    } else {
        $sql = "SELECT ID, IsRegistered FROM Users WHERE PersonnelCode = ?";
        $stmt = sqlsrv_query($conn, $sql, array($personnel));
        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

        if ($row && $row['IsRegistered'] == 1) {
            $error = 'این کد پرسنلی قبلاً ثبت‌نام کرده است. از صفحه ورود استفاده کنید.';
        } else {
            $otp = rand(1000, 9999);
            $expires = date('Y-m-d H:i:s', strtotime('+5 minutes'));

            if ($row) {
                $sql = "UPDATE Users SET PhoneNumber=?, OtpCode=?, OtpExpiresAt=? WHERE ID=?";
                sqlsrv_query($conn, $sql, array($phone, $otp, $expires, $row['ID']));
            } else {
                $sql = "INSERT INTO Users (PersonnelCode, PhoneNumber, OtpCode, OtpExpiresAt) VALUES (?,?,?,?)";
                sqlsrv_query($conn, $sql, array($personnel, $phone, $otp, $expires));
            }

            $_SESSION['pending_personnel'] = $personnel;
            $otp_shown = $otp;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>اولین ورود - مرحله ۱</title>
    <style>
        body { font-family: B Ferdosi;font-size:25px; background:#f4f4f4; padding:40px; }
        .box { background:#fff; max-width:450px; margin:auto; padding:25px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,.1);}
        input { width:100%; padding:10px; margin:8px 0; box-sizing:border-box; border:1px solid #ccc; border-radius:4px; font-family:B Ferdosi;font-size:25px;}
        button { background:#007bff; color:#fff; padding:12px; border:none; width:100%; border-radius:4px; font-family:B Ferdosi; cursor:pointer;font-size:25px;}
        .err { color:#c00; text-align:center;}
        .otp { background:#fff3cd; border:1px solid #ffe08a; padding:10px; border-radius:6px; text-align:center; margin:10px 0;}
        a { display:block; text-align:center; margin-top:12px; color:#555; text-decoration:none;font-size:25px;}
    </style>
</head>
<body>
<div class="box">
    <h2 style="text-align:center;">اولین ورود (مرحله ۱)</h2>
    <?php if ($error): ?><p class="err"><?= htmlspecialchars($error) ?></p><?php endif; ?>

    <?php if ($otp_shown): ?>
        <div class="otp">
            کد تایید (تستی): <b><?= $otp_shown ?></b>
        </div>
        <a href="register_step2.php">ادامه به مرحله تایید کد →</a>
    <?php else: ?>
        <form method="POST">
            <label>کد پرسنلی:</label>
            <input type="text" name="personnel" required>
            <label>شماره همراه:</label>
            <input type="text" name="phone" required placeholder="09xxxxxxxxx">
            <button type="submit">دریافت کد تایید</button>
        </form>
        <a href="login.php">قبلاً ثبت‌نام کرده‌ام (ورود)</a>
    <?php endif; ?>
</div>
</body>
</html>