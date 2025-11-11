<?php
$host = "localhost";
$user = "root"; // hoặc user khác nếu có
$pass = "";
$db   = "shopquanao";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["error" => "Kết nối thất bại: " . $conn->connect_error]));
}

$conn->set_charset("utf8");
?>
