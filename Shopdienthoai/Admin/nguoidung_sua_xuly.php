<?php
    // Lấy dữ liệu từ form
    $MaNguoiDung = $_POST['MaNguoiDung'];
    $TenNguoiDung = $_POST['TenNguoiDung'];
    $TenDangNhap = $_POST['TenDangNhap'];
    $quyen = $_POST['QuyenHan'];
	$khoa = $_POST['Khoa'];
    // Câu lệnh SQL cập nhật
    $sql = "UPDATE `tbl_nguoidung` 
            SET `TenNguoiDung` = '$TenNguoiDung', 
                `TenDangNhap` = '$TenDangNhap',
				`QuyenHan` = '$quyen',
				`Khoa`= '$khoa'
			WHERE `MaNguoiDung` = '$MaNguoiDung'";
	$danhsach = $connect->query($sql);
	//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
	if (!$danhsach) {
		die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
		exit();
	}
	else
	{	echo "Cập nhật thành công";
		header("Location: index.php?do=nguoidung");
	}
?>
