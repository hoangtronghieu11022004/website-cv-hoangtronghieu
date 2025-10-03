<?php
$servername = "127.0.0.1";
$username = "root";   // user bạn tạo
$password = "";    // đúng password bạn đã đặt
$dbname = "cv_hieu";     // database CV của bạn
$port = 3307;

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>