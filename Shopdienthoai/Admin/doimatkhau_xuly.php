<?php

	$password = $_POST['password'];
	$password_new = $_POST['password_new'];
	$confirm_password = $_POST['confirm_password'];
	
	// Kiểm tra
	if(trim($password) == "")
		ThongBaoLoi("Mật khẩu cũ không được bỏ trống!");
	elseif(trim($password_new) == "")
		ThongBaoLoi("Mật khẩu mới không được bỏ trống!");
	elseif($password_new != $confirm_password)
		ThongBaoLoi("Xác nhận mật khẩu không đúng!");
	else
	{
		 $password= md5($password);
		// Kiểm tra mật khẩu đã tồn tại chưa
		$sql_kiemtra = "SELECT * FROM tbl_nguoidung WHERE MaNguoiDung = '" . $_SESSION['MaND'] . "' AND MatKhau = '$password'";
		
		$danhsach = $connect->query($sql_kiemtra);
		
		if($danhsach)
		{
			 $password_new = md5($password_new);
			
			$sql_sua = "UPDATE tbl_nguoidung SET MatKhau = '$password_new' WHERE MaNguoiDung = '" . $_SESSION['MaND'] . "'";
			$themnd = $connect->query($sql_sua);
			
			if($themnd)
				ThongBao("Đổi mật khẩu thành công!");
			else
				ThongBaoLoi("Có lỗi khi cập nhật mật khẩu!");
		}
		else
		{
			ThongBaoLoi("Mật khẩu cũ không đúng!");
		}
	}
?>

