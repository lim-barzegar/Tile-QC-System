<?php
session_start();
require 'db.php';

if (!isset($_SESSION['pending_personnel'])) {
    header('Location: register_step1.php'); exit;
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $otp = trim($_POST['otp']);
    $personnel = $_SESSION['pending_personnel'];

    $sql = "SELECT ID, OtpCode, OtpExpiresAt FROM Users WHERE PersonnelCode = ?";
    $stmt = sqlsrv_query($conn, $sql, array($personnel));
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

    if (!$row) {
        $error = 'کاربر یافت نشد.';
    } elseif ($row['OtpCode'] !== $otp) {
        $error = 'کد تایید اشتباه است.';
    } elseif ($row['OtpExpiresAt'] < new DateTime()) {
        $error = 'کد تایید منقضی شده است.';
    } else {
        sqlsrv_query($conn, "UPDATE Users SET OtpCode=NULL, OtpExpiresAt=NULL WHERE ID=?", array($row['ID']));
        $_SESSION['pending_user_id'] = $row['ID'];
        header('Location: register_step3.php'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تایید کد - مرحله ۲</title>
    <style>
        body { font-family:B Ferdosi;font-size:25px; background:#f4f4f4; padding:40px;}
        .box { background:#fff; max-width:450px; margin:auto; padding:25px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,.1);}
        input { width:100%; padding:10px; margin:8px 0; box-sizing:border-box; border:1px solid #ccc; border-radius:4px; font-family:B Ferdosi;font-size:25px;}
        button { background:#28a745; color:#fff; padding:12px; border:none; width:100%; border-radius:4px; font-family:B Ferdosi; cursor:pointer; font-size:25px;}
        .err { color:#c00; text-align:center;}
    </style>
</head>
<body>
<div class="box">
    <h2 style="text-align:center;">تایید کد (مرحله ۲)</h2>
    <?php if ($error): ?><p class="err"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="POST">
        <label>کد تایید ۴ رقمی:</label>
        <input type="text" name="otp" maxlength="4" required>
        <button type="submit">تایید</button>
    </form>
</div>
</body>
</html>