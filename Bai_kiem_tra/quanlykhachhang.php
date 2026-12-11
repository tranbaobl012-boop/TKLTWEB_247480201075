<?php
include "ketnoi.php";

if (isset($_POST['thoat'])) {
    session_destroy();
    header("Location: dangnhap.php");
    exit;
}
if (!isset($_SESSION['taikhoan'])) {
    header("Location: dangnhap.php");
    exit;
}

$thongbao = "";

if (isset($_POST['them']) || isset($_POST['sua']) || isset($_POST['xoa'])) {
    $cmnd     = $_POST['cmnd'];
    $hoten    = $_POST['hoten'];
    $diachi   = $_POST['diachi'];
    $gioitinh = $_POST['gioitinh'];
    $sdt      = $_POST['sdt'];
}

// THÊM
if (isset($_POST['them'])) {
    $sql = "INSERT INTO KHACH_HANG (SO_CMND, HoTen, DiaChi, GioiTinh, SDT)
            VALUES ('$cmnd', '$hoten', '$diachi', '$gioitinh', '$sdt')";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        $thongbao = "Thêm thành công";
    } else {
        $thongbao = "Không thêm được: " . mysqli_error($conn);
    }
}

// SỬA
if (isset($_POST['sua'])) {
    $sql = "UPDATE KHACH_HANG SET HoTen='$hoten', DiaChi='$diachi',
            GioiTinh='$gioitinh', SDT='$sdt' WHERE SO_CMND='$cmnd'";
    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_affected_rows($conn) > 0) {
        $thongbao = "Cập nhật thành công";
    } else {
        $thongbao = "Cập nhật thất bại (không có CMND này hoặc dữ liệu không đổi)";
    }
}

// XÓA
if (isset($_POST['xoa'])) {
    $sql = "DELETE FROM KHACH_HANG WHERE SO_CMND='$cmnd'";
    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_affected_rows($conn) > 0) {
        $thongbao = "Xóa thành công";
    } else {
        $thongbao = "Xóa thất bại (khách hàng không tồn tại)";
    }
}
?>
<meta charset="UTF-8">
<body style="width:750px; margin:auto; background:#ccc; text-align:center">
<h2>QUẢN LÝ KHÁCH HÀNG</h2>
<p style="color:red"><?php echo $thongbao; ?></p>

<form action="" method="post">
    <p>Số CMND <input type="text" name="cmnd" required> Giới tính <input type="text" name="gioitinh"></p>
    <p>Họ tên <input type="text" name="hoten"> Số điện thoại <input type="text" name="sdt"></p>
    <p>Địa chỉ <input type="text" name="diachi"></p>
    <input type="submit" name="them" value="Thêm">
    <input type="submit" name="sua" value="Sửa">
    <input type="submit" name="xoa" value="Xóa">
    <input type="submit" name="thoat" value="Thoát" formnovalidate>
</form>

<h3>Danh sách khách hàng</h3>
<table border="1" width="100%" bgcolor="white">
    <tr><th>Số CMND</th><th>Họ tên</th><th>Địa chỉ</th><th>Giới tính</th><th>Số điện thoại</th></tr>
<?php
$sql = "SELECT * FROM KHACH_HANG";
if ($result = mysqli_query($conn, $sql)) {
    while ($row = mysqli_fetch_array($result)) {
        echo "<tr>";
        echo "<td>" . $row['SO_CMND'] . "</td>";
        echo "<td>" . $row['HoTen'] . "</td>";
        echo "<td>" . $row['DiaChi'] . "</td>";
        echo "<td>" . $row['GioiTinh'] . "</td>";
        echo "<td>" . $row['SDT'] . "</td>";
        echo "</tr>";
    }
    mysqli_free_result($result);
} else {
    echo "Truy vấn thất bại: " . mysqli_error($conn);
}
mysqli_close($conn);
?>
</table>