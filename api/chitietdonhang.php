<?php
include "db.php";
$action = $_GET['action'] ?? '';

switch ($action) {
    case "get":
        $result = $conn->query("SELECT * FROM ChiTietDH");
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        break;

    case "add":
        $SoDH = $_POST['SoDH'];
        $MaSP = $_POST['MaSP'];
        $SL = $_POST['SL'];
        $Gia = $_POST['Gia'];
        $sql = "INSERT INTO ChiTietDH (SoDH, MaSP, SL, Gia)
                VALUES ($SoDH, $MaSP, $SL, $Gia)";
        echo $conn->query($sql) ? "Thêm chi tiết thành công" : "Lỗi: " . $conn->error;
        break;

    case "update":
        $SoDH = $_POST['SoDH'];
        $MaSP = $_POST['MaSP'];
        $SL = $_POST['SL'];
        $Gia = $_POST['Gia'];
        $sql = "UPDATE ChiTietDH SET SL=$SL, Gia=$Gia WHERE SoDH=$SoDH AND MaSP=$MaSP";
        echo $conn->query($sql) ? "Cập nhật thành công" : "Lỗi: " . $conn->error;
        break;

    case "delete":
        $SoDH = $_POST['SoDH'];
        $MaSP = $_POST['MaSP'];
        $sql = "DELETE FROM ChiTietDH WHERE SoDH=$SoDH AND MaSP=$MaSP";
        echo $conn->query($sql) ? "Xóa thành công" : "Lỗi: " . $conn->error;
        break;

    default:
        echo "Thiếu tham số action";
}
?>
