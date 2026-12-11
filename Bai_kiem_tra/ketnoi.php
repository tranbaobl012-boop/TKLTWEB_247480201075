<?php
session_start();

$servername = "localhost";
$database   = "quanlykhachsan";   // sửa thành tên database của bạn
$username   = "root";
$password   = "";

// Để lỗi SQL trả về false như trong bài giảng (PHP bản mới mặc định báo Fatal error)
mysqli_report(MYSQLI_REPORT_OFF);

//Create connection
$conn = mysqli_connect($servername, $username, $password, $database);
//Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, "SET NAMES UTF8");
?>