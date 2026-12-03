<?php
// db.php - اتصال مشترک به دیتابیس
$serverName = "localhost";
$connectionOptions = array(
    "Database" => "TileQC_DB",
    "CharacterSet" => "UTF-8"
);
$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}
?>