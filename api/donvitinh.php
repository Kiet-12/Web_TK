<?php
include "db.php";
$action = $_GET['action'] ?? '';

switch ($action) {
    case "get":
        $result = $conn->query("SELECT * FROM DonViTinh");
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        break;

    case "add":
        $TenDV = $_POST['TenDV'];
        $sql = "INSERT INTO DonViTinh (TenDV) VALUES ('$TenDV')";
        echo $conn->query($sql) ? "Thêm thành công" : "Lỗi: " . $conn->error;
        break;

    case "update":
        $MaDV = $_POST['MaDV'];
        $TenDV = $_POST['TenDV'];
        $sql = "UPDATE DonViTinh SET TenDV='$TenDV' WHERE MaDV=$MaDV";
        echo $conn->query($sql) ? "Cập nhật thành công" : "Lỗi: " . $conn->error;
        break;

    case "delete":
        $MaDV = $_POST['MaDV'];
        $sql = "DELETE FROM DonViTinh WHERE MaDV=$MaDV";
        echo $conn->query($sql) ? "Xóa thành công" : "Lỗi: " . $conn->error;
        break;

    default:
        echo "Thiếu tham số action";
}
?>
