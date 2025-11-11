<?php
include "db.php";
$action = $_GET['action'] ?? '';

switch ($action) {
    // Lấy toàn bộ giỏ hàng
    case "get":
        $result = $conn->query("
            SELECT gh.MaGH, sp.TenSP, ms.TenMau, sz.TenSize, gh.SoLuong, gh.NgayThem
            FROM GioHang gh
            JOIN SanPham sp ON gh.MaSP = sp.MaSP
            LEFT JOIN MauSac ms ON gh.MaMau = ms.MaMau
            LEFT JOIN Size sz ON gh.MaSize = sz.MaSize
        ");
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        break;

    // Thêm sản phẩm vào giỏ
    case "add":
        $MaSP = $_POST['MaSP'];
        $MaSize = $_POST['MaSize'];
        $MaMau = $_POST['MaMau'];
        $SoLuong = $_POST['SoLuong'];
        $sql = "INSERT INTO GioHang (MaSP, MaSize, MaMau, SoLuong) 
                VALUES ($MaSP, $MaSize, $MaMau, $SoLuong)";
        echo $conn->query($sql) ? "Đã thêm vào giỏ hàng" : "Lỗi: " . $conn->error;
        break;

    // Cập nhật số lượng trong giỏ
    case "update":
        $MaGH = $_POST['MaGH'];
        $SoLuong = $_POST['SoLuong'];
        $sql = "UPDATE GioHang SET SoLuong=$SoLuong WHERE MaGH=$MaGH";
        echo $conn->query($sql) ? "Cập nhật số lượng thành công" : "Lỗi: " . $conn->error;
        break;

    // Xóa sản phẩm khỏi giỏ
    case "delete":
        $MaGH = $_POST['MaGH'];
        $sql = "DELETE FROM GioHang WHERE MaGH=$MaGH";
        echo $conn->query($sql) ? "Xóa khỏi giỏ hàng thành công" : "Lỗi: " . $conn->error;
        break;

    default:
        echo "Thiếu tham số action";
}
?>
