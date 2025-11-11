<?php
include "db.php";
$action = $_GET['action'] ?? '';

switch ($action) {
    case "get":
        $result = $conn->query("SELECT * FROM MauSac");
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        break;

    case "add":
        $TenMau = $_POST['TenMau'];
        $sql = "INSERT INTO MauSac (TenMau) VALUES ('$TenMau')";
        echo $conn->query($sql) ? "Thêm màu thành công" : "Lỗi: " . $conn->error;
        break;

    case "update":
        $MaMau = $_POST['MaMau'];
        $TenMau = $_POST['TenMau'];
        $sql = "UPDATE MauSac SET TenMau='$TenMau' WHERE MaMau=$MaMau";
        echo $conn->query($sql) ? "Cập nhật thành công" : "Lỗi: " . $conn->error;
        break;

    case "delete":
        $MaMau = $_POST['MaMau'];
        $sql = "DELETE FROM MauSac WHERE MaMau=$MaMau";
        echo $conn->query($sql) ? "Xóa thành công" : "Lỗi: " . $conn->error;
        break;

    default:
        echo "Thiếu tham số action";
}
?>
