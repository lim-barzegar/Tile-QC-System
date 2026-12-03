<?php
$serverName = "localhost"; 
$connectionOptions = array("Database" => "TileQC_DB", "CharacterSet" => "UTF-8");
$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) { die(print_r(sqlsrv_errors(), true)); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'];
    $shift = $_POST['shift'];
    $time = $_POST['time'];
    $controller = $_POST['controller'];
    $design = $_POST['design'];
    $size = $_POST['size'];
    $thickness = $_POST['thickness'];
    
    // 3 چرخه
    $cycle1 = $_POST['cycle1'];
    $high1 = $_POST['high1'];
    $low1 = $_POST['low1'];
    
    $cycle2 = $_POST['cycle2'];
    $high2 = $_POST['high2'];
    $low2 = $_POST['low2'];
    
    $cycle3 = $_POST['cycle3'];
    $high3 = $_POST['high3'];
    $low3 = $_POST['low3'];
    
    // آزمون نمونه
    $s_no = $_POST['s_no'];
    $s_p = $_POST['s_p'];
    $s_a = $_POST['s_a'];
    $s_b = $_POST['s_b'];
    $s_c = $_POST['s_c'];
    $s_d = $_POST['s_d'];
    $force = $_POST['force'];
    $resistance = $_POST['resistance'];
    $diff = $_POST['diff'];
    $thick_mm = $_POST['thick_mm'];
    $w1 = $_POST['w1'];
    $w2 = $_POST['w2'];
    $water_abs = $_POST['water_abs'];
    $shrinkage = $_POST['shrinkage'];
    
    $notes = $_POST['notes'];

    $sql = "INSERT INTO Kiln_Reports (ReportDate, Shift, Time, ControllerName, Cycle1, High1, Low1, Cycle2, High2, Low2, Cycle3, High3, Low3, DesignName, TileSize, TileThickness, SampleNO, SampleP, SampleA, SampleB, SampleC, SampleD, BreakingForce, Resistance, CornerDifference, ThicknessMM, PrimaryWeight, SecondaryWeight, WaterAbsorption, Shrinkage, Notes) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
    $params = array($date, $shift, $time, $controller, $cycle1, $high1, $low1, $cycle2, $high2, $low2, $cycle3, $high3, $low3, $design, $size, $thickness, $s_no, $s_p, $s_a, $s_b, $s_c, $s_d, $force, $resistance, $diff, $thick_mm, $w1, $w2, $water_abs, $shrinkage, $notes);
    
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt) { echo "<p style='color:green; text-align:center; font-weight:bold;'>اطلاعات کوره ذخیره شد!</p>"; } 
    else { echo "<p style='color:red; text-align:center;'>خطا!</p>"; die(print_r(sqlsrv_errors(), true)); }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>فرم کوره</title>
    <style>
        body { font-family: 'B Ferdosi', Tahoma; font-size: 25px; background: #f4f4f4; padding: 20px; }
        .form-box { background: white; padding: 20px; border-radius: 8px; max-width: 1000px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, select, textarea { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; font-family: 'B Ferdosi', Tahoma; font-size: 20px;}
        button { background: #28a745; color: white; padding: 12px; border: none; width: 100%; cursor: pointer; border-radius: 4px; font-family: 'B Ferdosi', Tahoma; font-size: 25px; margin-top: 10px;}
        button:hover { background: #218838; }
        .link { text-align: center; display: block; margin-top: 15px; text-decoration: none; color: #555;}
        .row { display: flex; gap: 10px; }
        .col { flex: 1; }
        h3 { color: #28a745; margin-top: 20px; border-bottom: 1px solid #ccc; padding-bottom:5px; }
        h2 { color: #28a745; margin-top: 20px; border-bottom: 1px solid #ccc; padding-bottom:5px;font-size : 25px; }
        .table-mini { display: flex; flex-wrap: wrap; gap: 5px; }
        .table-mini .col { min-width: 80px; }
    </style>
</head>
<body>
<div class="form-box">
    <h2 style="text-align:center; color:#333;">گزارش کاشی تولیدی کوره (QC-F0300)</h2>
    <form method="POST" action="">
        
        <div class="row">
            <div class="col"><label>تاریخ:</label> <input type="text" name="date" required></div>
            <div class="col">
                <label>شیفت:</label> 
                <select name="shift">
                    <option value="صبح">صبح</option>
                    <option value="عصر">عصر</option>
                    <option value="شب">شب</option>
                </select>
            </div>
            <div class="col"><label>ساعت:</label> <input type="text" name="time"></div>
            <div class="col"><label>نام کنترل‌کننده:</label> <input type="text" name="controller"></div>
        </div>

        <h3>دمای کوره در هر چرخه</h3>
        <div class="row">
            <div class="col"><label>چرخه 1 (CYCLE):</label> <input type="text" name="cycle1"></div>
            <div class="col"><label>چرخه 1 (HIGH TEMP):</label> <input type="text" name="high1"></div>
            <div class="col"><label>چرخه 1 (LOW TEMP):</label> <input type="text" name="low1"></div>
        </div>
        <div class="row">
            <div class="col"><label>چرخه 2 (CYCLE):</label> <input type="text" name="cycle2"></div>
            <div class="col"><label>چرخه 2 (HIGH TEMP):</label> <input type="text" name="high2"></div>
            <div class="col"><label>چرخه 2 (LOW TEMP):</label> <input type="text" name="low2"></div>
        </div>
        <div class="row">
            <div class="col"><label>چرخه 3 (CYCLE):</label> <input type="text" name="cycle3"></div>
            <div class="col"><label>چرخه 3 (HIGH TEMP):</label> <input type="text" name="high3"></div>
            <div class="col"><label>چرخه 3 (LOW TEMP):</label> <input type="text" name="low3"></div>
        </div>

        <h3>مشخصات کاشی تولیدی</h3>
        <div class="row">
            <div class="col"><label>نام طرح:</label> <input type="text" name="design" required></div>
            <div class="col"><label>سایز:</label> <input type="text" name="size"></div>
            <div class="col"><label>ضخامت:</label> <input type="text" name="thickness"></div>
        </div>

        <h3>مشخصات و نتایج آزمون نمونه</h3>
        
            <div class="row">
                <h2>abcd</h2>
                <div class="col"><label>NO:</label> <input type="text" name="s_no"></div>
                <div class="col"><label>P:</label> <input type="text" name="s_p"></div>
                <div class="col"><label>A:</label> <input type="text" name="s_a"></div>
                <div class="col"><label>B:</label> <input type="text" name="s_b"></div>
                <div class="col"><label>C:</label> <input type="text" name="s_c"></div>
            </div>

            <div class="row">
                <h2>L</h2>
                <div class="col"><label>D:</label> <input type="text" name="s_d"></div>
                <div class="col"><label>نیروی شکست N:</label> <input type="text" name="force"></div>
                <div class="col"><label>مقاومت N/mm2:</label> <input type="text" name="resistance"></div>
            </div>

            <div class="row"> 
                <h2>C</h2>
                <div class="col"><label>اختلاف سایز:</label> <input type="text" name="diff"></div>
                <div class="col"><label>ضخامت mm:</label> <input type="text" name="thick_mm"></div>
                <div class="col"><label>وزن اولیه:</label> <input type="text" name="w1"></div>
            </div>

            <div class="row"> 
                <h2>R</h2>
                <div class="col"><label>وزن ثانویه:</label> <input type="text" name="w2"></div>
                <div class="col"><label>جذب آب:</label> <input type="text" name="water_abs"></div>
                <div class="col"><label>درصد انقباض:</label> <input type="text" name="shrinkage"></div> 
            </div> 

        

        <h3>توضیحات و امضاء</h3>
        <textarea name="notes" rows="3"></textarea>

        <button type="submit">ذخیره گزارش کاشی تولیدی کوره</button>
    </form>
    <a href="dashboard.php" class="link">بازگشت به داشبورد</a>
</div>
</body>
</html>