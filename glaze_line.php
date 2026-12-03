<?php
$serverName = "localhost"; 
$connectionOptions = array("Database" => "TileQC_DB", "CharacterSet" => "UTF-8");
$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) { die(print_r(sqlsrv_errors(), true)); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'];
    $shift = $_POST['shift'];
    $doc_code = $_POST['doc_code'];
    $controller = $_POST['controller'];
    $op1 = $_POST['operator1'];
    $op2 = $_POST['operator2'];
    $design = $_POST['design'];
    
    // انگوب
    $normal = $_POST['normal'];
    $engobe_hours = $_POST['engobe_hours'];
    $engobe_d = $_POST['engobe_d'];
    $engobe_v = $_POST['engobe_v'];
    $engobe_w = $_POST['engobe_w'];
    
    // لعاب
    $glaze_hours = $_POST['glaze_hours'];
    $glaze_d = $_POST['glaze_d'];
    $glaze_v = $_POST['glaze_v'];
    $glaze_w = $_POST['glaze_w'];
    
    // وزن آب
    $water = $_POST['water'];
    
    // انگوب زیر
    $sub_d = $_POST['sub_d'];
    $sub_v = $_POST['sub_v'];

    $sql = "INSERT INTO GlazeLine (ReportDate, Shift, DocumentCode, ControllerName, Operator1, Operator2, DesignName, NormalSlipWeight, EngobeHours, EngobeDensity, EngobeViscosity, EngobeWeight, GlazeHours, GlazeDensity, GlazeViscosity, GlazeWeight, WaterWeight, SubEngobeDensity, SubEngobeViscosity) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
    $params = array($date, $shift, $doc_code, $controller, $op1, $op2, $design, $normal, $engobe_hours, $engobe_d, $engobe_v, $engobe_w, $glaze_hours, $glaze_d, $glaze_v, $glaze_w, $water, $sub_d, $sub_v);
    
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt) { echo "<p style='color:green; text-align:center; font-weight:bold;'>اطلاعات خط لعاب ذخیره شد!</p>"; } 
    else { echo "<p style='color:red; text-align:center;'>خطا!</p>"; die(print_r(sqlsrv_errors(), true)); }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>کنترل خط لعاب</title>
    <style>
        body { font-family: 'B Ferdosi', Tahoma; font-size: 25px; background: #f4f4f4; padding: 20px; }
        .form-box { background: white; padding: 20px; border-radius: 8px; max-width: 900px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, select, textarea { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; font-family: 'B Ferdosi', Tahoma; font-size: 20px; }
        button { background: #9c27b0; color: white; padding: 12px; border: none; width: 100%; cursor: pointer; border-radius: 4px; font-family: 'B Ferdosi', Tahoma; font-size: 25px; margin-top: 10px;}
        button:hover { background: #7b1fa2; }
        .link { text-align: center; display: block; margin-top: 15px; text-decoration: none; color: #555;}
        .row { display: flex; gap: 10px; }
        .col { flex: 1; }
        h3 { color: #9c27b0; border-bottom: 1px solid #ccc; padding-bottom: 5px; margin-top: 20px; }
    </style>
</head>
<body>
<div class="form-box">
    <h2 style="text-align:center; color:#333;">گزارش کنترل خط لعاب (QC-F0700)</h2>
    <form method="POST" action="">
        
        <div class="row">
            <div class="col"><label>تاریخ:</label> <input type="text" name="date" required></div>
            <div class="col">
                <label>شیفت:</label> 
                <select name="shift"><option value="1">1</option><option value="2">2</option><option value="3">3</option></select>
            </div>
            <div class="col"><label>کد سند:</label> <input type="text" name="doc_code"></div>
        </div>

        <div class="row">
            <div class="col"><label>کنترل‌کننده:</label> <input type="text" name="controller" required></div>
            <div class="col"><label>اپراتور ولا:</label> <input type="text" name="operator1"></div>
            <div class="col"><label>اپراتور چاپ:</label> <input type="text" name="operator2"></div>
        </div>

        <div class="row">
            <div class="col"><label>طرح:</label> <input type="text" name="design"></div>
        </div>

        <h3>مشخصات انگوب</h3>
        <div class="row">
            <div class="col"><label>نرمال:</label> <input type="text" name="normal"></div>
            <div class="col" style="flex: 3;">
                <label>ساعت‌ها (با کاما جدا کنید):</label> 
                <input type="text" name="engobe_hours" placeholder="مثلا 8:00, 10:00, 12:00, 14:00, 16:00, 18:00, 20:00, 22:00">
            </div>
        </div>
        <div class="row">
            <div class="col"><label>دانسیته:</label> <input type="text" name="engobe_d"></div>
            <div class="col"><label>ویسکوزیته:</label> <input type="text" name="engobe_v"></div>
            <div class="col"><label>وزن:</label> <input type="text" name="engobe_w"></div>
        </div>

        <h3>مشخصات لعاب</h3>
        <div class="row">
            <div class="col" style="flex: 3;">
                <label>ساعت‌ها (با کاما جدا کنید):</label> 
                <input type="text" name="glaze_hours" placeholder="مثلا 8:00, 10:00, 12:00 ...">
            </div>
        </div>
        <div class="row">
            <div class="col"><label>دانسیته:</label> <input type="text" name="glaze_d"></div>
            <div class="col"><label>ویسکوزیته:</label> <input type="text" name="glaze_v"></div>
            <div class="col"><label>وزن:</label> <input type="text" name="glaze_w"></div>
        </div>

        <div class="row" style="margin-top: 15px; background: #fafafa; padding: 10px; border-radius: 5px; border: 1px solid #eee;">
            <div class="col"><label style="font-weight: bold; color: #9c27b0;">وزن آب:</label> <input type="text" name="water"></div>
        </div>

        <h3>مشخصات انگوب زیر</h3>
        <div class="row">
            <div class="col"><label>دانسیته:</label> <input type="text" name="sub_d"></div>
            <div class="col"><label>ویسکوزیته:</label> <input type="text" name="sub_v"></div>
        </div>

        <button type="submit">ذخیره گزارش کنترل خط لعاب</button>
    </form>
    <a href="dashboard.php" class="link">بازگشت به داشبورد</a>
</div>
</body>
</html>