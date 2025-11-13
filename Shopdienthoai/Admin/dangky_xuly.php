<?php
	// Lấy thông tin từ FORM
	$name = $_POST['name'];
	$username = $_POST['username'];
	$password = $_POST['password'];
	$confirm_password = $_POST['confirm_password'];
	
	// Kiểm tra
	if(trim($name) == "")
		ThongBaoLoi("Tên không được bỏ trống!");
	elseif(trim($username) == "")
		ThongBaoLoi("Tên đăng nhập không được bỏ trống!");
	elseif(trim($password) == "")
		ThongBaoLoi("Mật khẩu không được bỏ trống!");
	elseif($password != $confirm_password)
		ThongBaoLoi("Xác nhận mật khẩu không đúng!");
	else
	{
		// Kiểm tra người dùng đã tồn tại chưa
		$sql_kiemtra = "SELECT * FROM tbl_nguoidung WHERE TenDangNhap = '$username'";
		
		$danhsach = $connect->query($sql_kiemtra);
		
		if($danhsach)
		{
			// Mã hóa mật khẩu
			$password = md5($password);
			
			$sql_them = "INSERT INTO `tbl_nguoidung`(`TenNguoiDung`, `TenDangNhap`, `MatKhau`, `QuyenHan`, `Khoa`)
					VALUES ('$name', '$username', '$password', 2, 0)";
			$themnd = $connect->query($sql_them);
			
			if($themnd){
				ThongBao("Đăng ký thành công!");
				header("Location: index.php");}
			else
				ThongBaoLoi(mysql_error());
		}
		else
		{
			ThongBaoLoi("Người dùng với tên đăng nhập đã được sử dụng!");
		}
	}
?>