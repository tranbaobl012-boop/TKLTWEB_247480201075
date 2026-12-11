<?php
include "ketnoi.php";
$thongbao = "";

if (isset($_POST['dangnhap'])) {
    $taikhoan = $_POST['taikhoan'];
    $matkhau  = $_POST['matkhau'];

 $sql = "SELECT * FROM TAI_KHOAN WHERE TEN_DANG_NHAP='$taikhoan' AND Matkhau='$matkhau'";
$result = mysqli_query($conn, $sql);

    if (!$result) {
        $thongbao = "Truy vấn thất bại: " . mysqli_error($conn);
    } else if (mysqli_num_rows($result) > 0) {
        $_SESSION['taikhoan'] = $taikhoan;
        header("Location: quanlykhachhang.php");
        exit;
    } else {
        $thongbao = "Sai tài khoản hoặc mật khẩu";
    }
}
?>
<meta charset="UTF-8">
<body style="text-align:center; background:#ccc">
<h2>PHẦN MỀM QUẢN LÝ THUÊ PHÒNG CHO KHÁCH SẠN</h2>
<p>Vui lòng đăng nhập vào hệ thống để có thể sử dụng</p>

<form action="" method="post">
    <p>Tài khoản <input type="text" name="taikhoan"></p>
    <p>Mật khẩu <input type="password" name="matkhau"></p>
    <input type="submit" name="dangnhap" value="Đăng nhập">
    <input type="reset" value="Thoát">
</form>

<p style="color:red"><?php echo $thongbao; ?></p>