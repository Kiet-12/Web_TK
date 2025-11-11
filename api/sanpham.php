<?php
include "db.php";
$action = $_GET['action'] ?? '';

switch ($action) {
    case "get":
        $result = $conn->query("SELECT * FROM SanPham");
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        break;

    case "add":
        $TenSP = $_POST['TenSP'];
        $GiaBan = $_POST['GiaBan'];
        $GiaGiam = $_POST['GiaGiam'];
        $MaDV = $_POST['MaDV'];
        $MaDM = $_POST['MaDM'];
        $CongDung = $_POST['CongDung'];
        $CachDung = $_POST['CachDung'];

        $sql = "INSERT INTO SanPham (TenSP, GiaBan, GiaGiam, MaDV, MaDM, CongDung, CachDung)
                VALUES ('$TenSP', $GiaBan, $GiaGiam, $MaDV, $MaDM, '$CongDung', '$CachDung')";
        echo $conn->query($sql) ? "Thêm sản phẩm thành công" : "Lỗi: " . $conn->error;
        break;

    case "update":
        $MaSP = $_POST['MaSP'];
        $TenSP = $_POST['TenSP'];
        $GiaBan = $_POST['GiaBan'];
        $GiaGiam = $_POST['GiaGiam'];
        $MaDV = $_POST['MaDV'];
        $MaDM = $_POST['MaDM'];
        $CongDung = $_POST['CongDung'];
        $CachDung = $_POST['CachDung'];

        $sql = "UPDATE SanPham SET 
                TenSP='$TenSP', GiaBan=$GiaBan, GiaGiam=$GiaGiam, 
                MaDV=$MaDV, MaDM=$MaDM, CongDung='$CongDung', CachDung='$CachDung'
                WHERE MaSP=$MaSP";
        echo $conn->query($sql) ? "Cập nhật thành công" : "Lỗi: " . $conn->error;
        break;

    case "delete":
        $MaSP = $_POST['MaSP'];
        $sql = "DELETE FROM SanPham WHERE MaSP=$MaSP";
        echo $conn->query($sql) ? "Xóa thành công" : "Lỗi: " . $conn->error;
        break;

    default:
        echo "Thiếu tham số action";
}
?>
