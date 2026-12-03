<?php
session_start();
require 'db.php';

if (!isset($_SESSION['pending_user_id'])) {
    header('Location: register_step1.php'); exit;
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pass1 = $_POST['pass1'];
    $pass2 = $_POST['pass2'];

    if (strlen($pass1) != 8) {
        $error = 'رمز باید دقیقاً ۸ کاراکتر باشد.';
    } elseif (!preg_match('/[A-Za-z]/', $pass1) || !preg_match('/[0-9]/', $pass1)) {
        $error = 'رمز باید ترکیبی از حروف و عدد باشد.';
    } elseif ($pass1 !== $pass2) {
        $error = 'رمز و تایید آن یکسان نیستند.';
    } else {
        $hash = password_hash($pass1, PASSWORD_DEFAULT);
        sqlsrv_query($conn, "UPDATE Users SET PasswordHash=?, IsRegistered=1 WHERE ID=?", array($hash, $_SESSION['pending_user_id']));

        $_SESSION['user_id'] = $_SESSION['pending_user_id'];
        unset($_SESSION['pending_user_id'], $_SESSION['pending_personnel']);
        header('Location: dashboard.php'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعیین رمز - مرحله ۳</title>
    <style>
        body { font-family:B Ferdosi;font-size:25px; background:#f4f4f4; padding:40px;}
        .box { background:#fff; max-width:450px; margin:auto; padding:25px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,.1);}
        input { width:100%; padding:10px; margin:8px 0; box-sizing:border-box; border:1px solid #ccc; border-radius:4px; font-family:B Ferdosi;font-size:25px;}
        button { background:#6f42c1; color:#fff; padding:12px; border:none; width:100%; border-radius:4px; font-family:B Ferdosi; cursor:pointer;font-size:25px;}
        .err { color:#c00; text-align:center;}
    </style>
</head>
<body>
<div class="box">
    <h2 style="text-align:center;">تعیین رمز عبور (مرحله ۳)</h2>
    <?php if ($error): ?><p class="err"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="POST">
        <label>رمز عبور (۸ کاراکتر، حروف + عدد):</label>
        <input type="password" name="pass1" maxlength="8" required>
        <label>تایید رمز عبور:</label>
        <input type="password" name="pass2" maxlength="8" required>
        <button type="submit">ثبت رمز و ورود</button>
    </form>
</div>
</body>
</html>