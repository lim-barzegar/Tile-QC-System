<?php
$serverName = "localhost"; 
$connectionOptions = array("Database" => "TileQC_DB", "CharacterSet" => "UTF-8");
$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) { die(print_r(sqlsrv_errors(), true)); }

$sql = "SELECT * FROM Kiln_Reports ORDER BY ID DESC";
$stmt = sqlsrv_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مشاهده گزارش‌های کوره</title>
    <style>
        body { font-family: 'B Ferdosi', Tahoma; font-size: 20px; background: #f4f4f4; padding: 20px; }
        .table-box { background: white; padding: 20px; border-radius: 8px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; white-space: nowrap; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #28a745; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
<div class="table-box">
    <a href="dashboard.php" class="btn">بازگشت به داشبورد</a>
    <h2 style="text-align:center;">لیست گزارش‌های کاشی تولیدی کوره</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>تاریخ</th>
                <th>شیفت</th>
                <th>ساعت</th>
                <th>کنترل‌کننده</th>
                <th>طرح</th>
                <th>سایز</th>
                <th>ضخامت</th>
                <th>چرخه 1 (C-H-L)</th>
                <th>چرخه 2 (C-H-L)</th>
                <th>چرخه 3 (C-H-L)</th>
                <th>NO</th>
                <th>P</th>
                <th>A</th>
                <th>B</th>
                <th>C</th>
                <th>D</th>
                <th>نیروی شکست</th>
                <th>مقاومت</th>
                <th>اختلاف سایز</th>
                <th>ضخامت mm</th>
                <th>وزن اولیه</th>
                <th>وزن ثانویه</th>
                <th>جذب آب</th>
                <th>درصد انقباض</th>
                <th>توضیحات</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td>" . $row['ID'] . "</td>";
                echo "<td>" . $row['ReportDate'] . "</td>";
                echo "<td>" . $row['Shift'] . "</td>";
                echo "<td>" . $row['Time'] . "</td>";
                echo "<td>" . $row['ControllerName'] . "</td>";
                echo "<td>" . $row['DesignName'] . "</td>";
                echo "<td>" . $row['TileSize'] . "</td>";
                echo "<td>" . $row['TileThickness'] . "</td>";
                
                // نمایش 3 چرخه در یک ستون
                echo "<td>" . $row['Cycle1'] . " - " . $row['High1'] . " - " . $row['Low1'] . "</td>";
                echo "<td>" . $row['Cycle2'] . " - " . $row['High2'] . " - " . $row['Low2'] . "</td>";
                echo "<td>" . $row['Cycle3'] . " - " . $row['High3'] . " - " . $row['Low3'] . "</td>";
                
                echo "<td>" . $row['SampleNO'] . "</td>";
                echo "<td>" . $row['SampleP'] . "</td>";
                echo "<td>" . $row['SampleA'] . "</td>";
                echo "<td>" . $row['SampleB'] . "</td>";
                echo "<td>" . $row['SampleC'] . "</td>";
                echo "<td>" . $row['SampleD'] . "</td>";
                echo "<td>" . $row['BreakingForce'] . "</td>";
                echo "<td>" . $row['Resistance'] . "</td>";
                echo "<td>" . $row['CornerDifference'] . "</td>";
                echo "<td>" . $row['ThicknessMM'] . "</td>";
                echo "<td>" . $row['PrimaryWeight'] . "</td>";
                echo "<td>" . $row['SecondaryWeight'] . "</td>";
                echo "<td>" . $row['WaterAbsorption'] . "</td>";
                echo "<td>" . $row['Shrinkage'] . "</td>";
                echo "<td>" . $row['Notes'] . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>