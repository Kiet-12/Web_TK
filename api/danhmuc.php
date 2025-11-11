<?php
include "db.php";
$action = $_GET['action'] ?? '';

switch ($action) {
    case "get":
        $result = $conn->query("SELECT * FROM DanhMuc");
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode($rows);
        break;

    case "add":
        $TenDM = $_POST['TenDM'];
        $sql = "INSERT INTO DanhMuc (TenDM) VALUES ('$TenDM')";
        echo $conn->query($sql) ? "Thêm thành công" : "Lỗi: " . $conn->error;
        break;

    case "update":
        $MaDM = $_POST['MaDM'];
        $TenDM = $_POST['TenDM'];
        $sql = "UPDATE DanhMuc SET TenDM='$TenDM' WHERE MaDM=$MaDM";
        echo $conn->query($sql) ? "Cập nhật thành công" : "Lỗi: " . $conn->error;
        break;

    case "delete":
        $MaDM = $_POST['MaDM'];
        $sql = "DELETE FROM DanhMuc WHERE MaDM=$MaDM";
        echo $conn->query($sql) ? "Xóa thành công" : "Lỗi: " . $conn->error;
        break;

    default:
        echo "Thiếu tham số action (get, add, update, delete)";
}
?>
