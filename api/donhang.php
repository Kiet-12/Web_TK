<?php
include "db.php";
$action = $_GET['action'] ?? '';

switch ($action) {
    case "get":
        $result = $conn->query("SELECT * FROM DonHang");
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        break;

    case "add":
        $NgayTao = $_POST['NgayTao'];
        $GiamGia = $_POST['GiamGia'];
        $MaNV = $_POST['MaNV'];
        $sql = "INSERT INTO DonHang (NgayTao, GiamGia, MaNV) VALUES ('$NgayTao', $GiamGia, $MaNV)";
        echo $conn->query($sql) ? "Thêm đơn hàng thành công" : "Lỗi: " . $conn->error;
        break;

    case "update":
        $SoDH = $_POST['SoDH'];
        $NgayTao = $_POST['NgayTao'];
        $GiamGia = $_POST['GiamGia'];
        $MaNV = $_POST['MaNV'];
        $sql = "UPDATE DonHang SET NgayTao='$NgayTao', GiamGia=$GiamGia, MaNV=$MaNV WHERE SoDH=$SoDH";
        echo $conn->query($sql) ? "Cập nhật thành công" : "Lỗi: " . $conn->error;
        break;

    case "delete":
        $SoDH = $_POST['SoDH'];
        $sql = "DELETE FROM DonHang WHERE SoDH=$SoDH";
        echo $conn->query($sql) ? "Xóa thành công" : "Lỗi: " . $conn->error;
        break;

    default:
        echo "Thiếu tham số action";
}
?>
