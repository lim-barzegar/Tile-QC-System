<?php
$serverName = "localhost"; 
$connectionOptions = array(
    "Database" => "TileQC_DB",
    "CharacterSet" => "UTF-8"
);
$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'];
    $shift = $_POST['shift'];
    $mill_no = $_POST['mill_no'];
    $inspector = $_POST['inspector'];
    $delivery_time = $_POST['delivery_time'];
    $code = $_POST['code'];
    $rotation = $_POST['rotation'];
    $density = $_POST['density'];
    $viscosity = $_POST['viscosity'];
    $residue = $_POST['residue'];
    $recit = $_POST['recit'];
    $result = $_POST['result']; // این همون اعلام نتیجه است
    $extra_water = $_POST['extra_water'];
    $extra_lubricant = $_POST['extra_lubricant'];
    $extra_rotation = $_POST['extra_rotation'];
    $storage_tank = $_POST['storage_tank'];
    $notes = $_POST['notes'];

    $sql = "INSERT INTO BallMill (ReportDate, Shift, MillNumber, Inspector, SampleDeliveryTime, Code, RotationDuration, SlipDensity, SlipViscosity, Residue, Recit, ResultAnnouncement, ExtraWater, ExtraLubricant, ExtraRotation, StorageTank, NotesAndSignature) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
    $params = array($date, $shift, $mill_no, $inspector, $delivery_time, $code, $rotation, $density, $viscosity, $residue, $recit, $result, $extra_water, $extra_lubricant, $extra_rotation, $storage_tank, $notes);
    
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt) {
        echo "<p style='color:green; text-align:center; font-weight:bold;'>اطلاعات بالمیل با موفقیت ذخیره شد!</p>";
    } else {
        echo "<p style='color:red; text-align:center;'>خطا در ذخیره سازی!</p>";
        die(print_r(sqlsrv_errors(), true)); 
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>شرایط بالمیل بدنه</title>
    <style>
        body { font-family: 'B Ferdosi', 'Tahoma'; font-size: 25px; background: #f4f4f4; padding: 20px; }
        .form-box { background: white; padding: 20px; border-radius: 8px; max-width: 800px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, select, textarea { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; font-family: 'B Ferdosi', 'Tahoma'; font-size: 25px; }
        button { background: #ff9800; color: white; padding: 12px; border: none; width: 100%; cursor: pointer; border-radius: 4px; font-family: 'B Ferdosi', 'Tahoma'; font-size: 25px; margin-top: 10px;}
        button:hover { background: #e68a00; }
        .link { text-align: center; display: block; margin-top: 15px; text-decoration: none; color: #555;}
        .row { display: flex; gap: 10px; }
        .col { flex: 1; }
    </style>
</head>
<body>

<div class="form-box">
    <h2 style="text-align:center; color:#333;">شرایط بالمیل بدنه (QC-F0100)</h2>
    <form method="POST" action="">
        
        <div class="row">
            <div class="col">
                <label>تاریخ:</label>
                <input type="text" name="date" required placeholder="مثلا 1404/05/01">
            </div>
            <div class="col">
                <label>شیفت:</label>
                <select name="shift">
                    <option value="صبح">صبح</option>
                    <option value="عصر">عصر</option>
                    <option value="شب">شب</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>بازرس:</label>
                <input type="text" name="inspector">
            </div>
            <div class="col">
                <label>ساعت تحویل نمونه:</label>
                <input type="text" name="delivery_time">
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>شماره بالمیل:</label>
                <input type="text" name="mill_no" required>
            </div>
            <div class="col">
                <label>کد فرمول:</label>
                <input type="text" name="code">
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>مدت چرخش:</label>
                <input type="text" name="rotation">
            </div>
            <div class="col">
                <label>دانسیته:</label>
                <input type="text" name="density">
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>ویسکوزیته:</label>
                <input type="text" name="viscosity">
            </div>
            <div class="col">
                <label>مانده روی الک:</label>
                <input type="text" name="residue">
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>رسیت:</label>
                <input type="text" name="recit">
            </div>
            <div class="col">
                <label>اعلام نتیجه:</label>
                <select name="result">
                    <option value="تخلیه">تخلیه</option>
                    <option value="قرنطینه">قرنطینه</option>
                    <option value="چرخش">چرخش</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>آب اضافی:</label>
                <input type="text" name="extra_water">
            </div>
            <div class="col">
                <label>روانساز اضافی:</label>
                <input type="text" name="extra_lubricant">
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>چرخش اضافی:</label>
                <input type="text" name="extra_rotation">
            </div>
            <div class="col">
                <label>مخزن تخلیه:</label>
                <input type="text" name="storage_tank">
            </div>
        </div>

        <label>توضیحات و امضاء:</label>
        <textarea name="notes" rows="3"></textarea>

        <button type="submit">ذخیره شرایط بالمیل بدنه</button>
    </form>
    
    <a href="dashboard.php" class="link">بازگشت به داشبورد</a>
</div>

</body>
</html>