<?php
$serverName = "localhost"; 
$connectionOptions = array("Database" => "TileQC_DB", "CharacterSet" => "UTF-8");
$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) { die(print_r(sqlsrv_errors(), true)); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'];
    $shift = $_POST['shift'];
    $spray_no = $_POST['spray_no'];
    $basin = $_POST['basin'];
    $controller = $_POST['controller'];
    
    // مشخصات دوغاب
    $formula = $_POST['formula'];
    $v = $_POST['v'];
    $d = $_POST['d'];
    $recit = $_POST['recit'];
    $residue = $_POST['residue'];
    
    // شرایط اسپری
    $temp_in = $_POST['temp_in'];
    $temp_out = $_POST['temp_out'];
    $pressure = $_POST['pressure'];
    $nozzle_d = $_POST['nozzle_d'];
    $active_nozzles = $_POST['active_nozzles'];
    
    // مشخصات گرانول
    $dist_30 = $_POST['dist_30'];
    $dist_40 = $_POST['dist_40'];
    $dist_50 = $_POST['dist_50'];
    $dist_60 = $_POST['dist_60'];
    $dist_80 = $_POST['dist_80'];
    $dist_120 = $_POST['dist_120'];
    $dist_pan = $_POST['dist_pan'];
    $moisture = $_POST['moisture'];
    $density = $_POST['density'];
    
    // سایر
    $silo = $_POST['silo'];
    $sampling_time = $_POST['sampling_time'];
    $notes = $_POST['notes'];

   $sql = "INSERT INTO SprayDryer (ReportDate, Shift, SprayNumber, BasinNumber, ControllerName, BodyFormula, V, D, Recit, BodyResidue, TempIn, TempOut, PumpPressure, NozzleDiameter, ActiveNozzles, Distribution30, Distribution40, Distribution50, Distribution60, Distribution80, Distribution120, DistributionPAN, GranuleMoisture, GranuleDensity, SiloTarget, SamplingTime, ShiftNotes) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
    $params = array($date, $shift, $spray_no, $basin, $controller, $formula, $v, $d, $recit, $residue, $temp_in, $temp_out, $pressure, $nozzle_d, $active_nozzles, $dist_30, $dist_40, $dist_50, $dist_60, $dist_80, $dist_120, $dist_pan, $moisture, $density, $silo, $sampling_time, $notes);
    
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt) { echo "<p style='color:green; text-align:center; font-weight:bold;'>اطلاعات اسپری ذخیره شد!</p>"; } 
    else { echo "<p style='color:red; text-align:center;'>خطا!</p>"; die(print_r(sqlsrv_errors(), true)); }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>عملکرد اسپری</title>
    <style>
        body { font-family: 'B Ferdosi', Tahoma; font-size: 25px; background: #f4f4f4; padding: 20px; }
        .form-box { background: white; padding: 20px; border-radius: 8px; max-width: 900px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, select, textarea { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; font-family: 'B Ferdosi', Tahoma; font-size: 20px;}
        button { background: #009688; color: white; padding: 12px; border: none; width: 100%; cursor: pointer; border-radius: 4px; font-family: 'B Ferdosi', Tahoma; font-size: 25px; margin-top: 10px;}
        button:hover { background: #00796b; }
        .link { text-align: center; display: block; margin-top: 15px; text-decoration: none; color: #555;}
        .row { display: flex; gap: 10px; }
        .col { flex: 1; }
        h3 { color: #009688; margin-top: 20px; border-bottom: 1px solid #ccc; padding-bottom:5px; }
    </style>
</head>
<body>
<div class="form-box">
    <h2 style="text-align:center; color:#333;">گزارش عملکرد اسپری (QC-F0800)</h2>
    <form method="POST" action="">
        
        <div class="row">
            <div class="col"><label>تاریخ:</label> <input type="text" name="date" required></div>
            <div class="col">
                <label>شیفت:</label> 
                <select name="shift">
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                </select>
            </div>
            <div class="col"><label>شماره اسپری:</label> <input type="text" name="spray_no" required></div>
            <div class="col"><label>حوضچه:</label> <input type="text" name="basin"></div>
            <div class="col"><label>نام کنترل‌کننده:</label> <input type="text" name="controller"></div>
        </div>

        <h3>مشخصات دوغاب</h3>
        <div class="row">
            <div class="col"><label>فرمول بدنه:</label> <input type="text" name="formula"></div>
            <div class="col"><label>V:</label> <input type="text" name="v"></div>
            <div class="col"><label>D:</label> <input type="text" name="d"></div>
            <div class="col"><label>رسیت:</label> <input type="text" name="recit"></div>
            <div class="col"><label>مانده روی الک:</label> <input type="text" name="residue"></div>
        </div>

        <h3>شرایط اسپری</h3>
        <div class="row">
            <div class="col"><label>دمای ورودی:</label> <input type="text" name="temp_in"></div>
            <div class="col"><label>دمای خروجی:</label> <input type="text" name="temp_out"></div>
            <div class="col"><label>فشار پمپ:</label> <input type="text" name="pressure"></div>
            <div class="col"><label>قطر نازلها:</label> <input type="text" name="nozzle_d"></div>
            <div class="col"><label>تعداد نازل در حال کار:</label> <input type="text" name="active_nozzles"></div>
        </div>

        <h3>مشخصات گرانول</h3>
        <label style="font-weight:bold; margin-bottom:5px; display:block;">توزیع دانه‌بندی:</label>
        <div class="row">
            <div class="col"><label>30:</label> <input type="text" name="dist_30"></div>
            <div class="col"><label>40:</label> <input type="text" name="dist_40"></div>
            <div class="col"><label>50:</label> <input type="text" name="dist_50"></div>
            <div class="col"><label>60:</label> <input type="text" name="dist_60"></div>
            <div class="col"><label>80:</label> <input type="text" name="dist_80"></div>
            <div class="col"><label>120:</label> <input type="text" name="dist_120"></div>
            <div class="col"><label>PAN:</label> <input type="text" name="dist_pan"></div>
        </div>

        <div class="row" style="margin-top: 15px;">
            <div class="col"><label>درصد رطوبت:</label> <input type="text" name="moisture"></div>
            <div class="col"><label>دانسیته پودر:</label> <input type="text" name="density"></div>
            <div class="col"><label>سیلو مقصد:</label> <input type="text" name="silo"></div>
            <div class="col"><label>ساعت نمونه‌گیری:</label> <input type="text" name="sampling_time"></div>
        </div>

        <h3>توضیحات و امضاء</h3>
        <textarea name="notes" rows="4"></textarea>

        <button type="submit">ذخیره گزارش عملکرد اسپری</button>
    </form>
    <a href="dashboard.php" class="link">بازگشت به داشبورد</a>
</div>
</body>
</html>