<?php
$serverName = "localhost"; 
$connectionOptions = array("Database" => "TileQC_DB", "CharacterSet" => "UTF-8");
$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) { die(print_r(sqlsrv_errors(), true)); }

$sql = "SELECT * FROM SprayDryer ORDER BY ID DESC";
$stmt = sqlsrv_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مشاهده گزارش‌های اسپری</title>
    <style>
        body { font-family: 'B Ferdosi', Tahoma; font-size: 20px; background: #f4f4f4; padding: 20px; }
        .table-box { background: white; padding: 20px; border-radius: 8px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; white-space: nowrap; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #009688; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .btn { display: inline-block; padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
<div class="table-box">
    <a href="dashboard.php" class="btn">بازگشت به داشبورد</a>
    <h2 style="text-align:center;">لیست گزارش‌های عملکرد اسپری</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>تاریخ</th>
                <th>شیفت</th>
                <th>شماره اسپری</th>
                <th>حوضچه</th>
                <th>نام کنترل‌کننده</th>
                <th>فرمول بدنه</th>
                <th>V</th>
                <th>D</th>
                <th>رسیت</th>
                <th>مانده روی الک</th>
                <th>دمای ورودی</th>
                <th>دمای خروجی</th>
                <th>فشار پمپ</th>
                <th>قطر نازل</th>
                <th>تعداد نازل</th>
                <th>توزیع 30</th>
                <th>توزیع 40</th>
                <th>توزیع 50</th>
                <th>توزیع 60</th>
                <th>توزیع 80</th>
                <th>توزیع 120</th>
                <th>توزیع PAN</th>
                <th>رطوبت</th>
                <th>دانسیته</th>
                <th>سیلو مقصد</th>
                <th>ساعت نمونه‌گیری</th>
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
                echo "<td>" . $row['SprayNumber'] . "</td>";
                echo "<td>" . $row['BasinNumber'] . "</td>";
                echo "<td>" . $row['ControllerName'] . "</td>";
                echo "<td>" . $row['BodyFormula'] . "</td>";
                echo "<td>" . $row['V'] . "</td>";
                echo "<td>" . $row['D'] . "</td>";
                echo "<td>" . $row['Recit'] . "</td>";
                echo "<td>" . $row['BodyResidue'] . "</td>";
                echo "<td>" . $row['TempIn'] . "</td>";
                echo "<td>" . $row['TempOut'] . "</td>";
                echo "<td>" . $row['PumpPressure'] . "</td>";
                echo "<td>" . $row['NozzleDiameter'] . "</td>";
                echo "<td>" . $row['ActiveNozzles'] . "</td>";
                echo "<td>" . $row['Distribution30'] . "</td>";
                echo "<td>" . $row['Distribution40'] . "</td>";
                echo "<td>" . $row['Distribution50'] . "</td>";
                echo "<td>" . $row['Distribution60'] . "</td>";
                echo "<td>" . $row['Distribution80'] . "</td>";
                echo "<td>" . $row['Distribution120'] . "</td>";
                echo "<td>" . $row['DistributionPAN'] . "</td>";
                echo "<td>" . $row['GranuleMoisture'] . "</td>";
                echo "<td>" . $row['GranuleDensity'] . "</td>";
                echo "<td>" . $row['SiloTarget'] . "</td>";
                echo "<td>" . $row['SamplingTime'] . "</td>";
                echo "<td>" . $row['ShiftNotes'] . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>