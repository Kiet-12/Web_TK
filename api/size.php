<?php
include "db.php";
$action = $_GET['action'] ?? '';

switch ($action) {
    case "get":
        $result = $conn->query("SELECT * FROM Size");
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        break;

    case "add":
        $TenSize = $_POST['TenSize'];
        $sql = "INSERT INTO Size (TenSize) VALUES ('$TenSize')";
        echo $conn->query($sql) ? "Thêm size thành công" : "Lỗi: " . $conn->error;
        break;

    case "update":
        $MaSize = $_POST['MaSize'];
        $TenSize = $_POST['TenSize'];
        $sql = "UPDATE Size SET TenSize='$TenSize' WHERE MaSize=$MaSize";
        echo $conn->query($sql) ? "Cập nhật thành công" : "Lỗi: " . $conn->error;
        break;

    case "delete":
        $MaSize = $_POST['MaSize'];
        $sql = "DELETE FROM Size WHERE MaSize=$MaSize";
        echo $conn->query($sql) ? "Xóa thành công" : "Lỗi: " . $conn->error;
        break;

    default:
        echo "Thiếu tham số action";
}
?>
