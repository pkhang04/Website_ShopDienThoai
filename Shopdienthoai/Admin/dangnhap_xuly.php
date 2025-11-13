<?php
	// Lấy thông tin từ FORM
	$username = $_POST['username'];
	$password = $_POST['password'];
	
	// Kiểm tra
	if(trim($username) == "")
		ThongBaoLoi("Tên đăng nhập không được bỏ trống!");
	elseif(trim($password) == "")
		ThongBaoLoi("Mật khẩu không được bỏ trống!");
	else
	{
		// Mã hóa mật khẩu
		$password = md5($password);
		
		// Kiểm tra người dùng có tồn tại không
		$sql_kiemtra = "SELECT * FROM `tbl_nguoidung` WHERE `TenDangNhap` = '$username' AND `MatKhau` = '$password'";	
		
		
		$danhsach = $connect->query($sql_kiemtra);
		
		//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
		if (!$danhsach) {
			die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
			exit();
		}
		
		$dong = $danhsach->fetch_array(MYSQLI_ASSOC);
		if($dong)
		{
			if($dong['khoa'] == 0)
			{
				// Đăng ký SESSION
				$_SESSION['MaND'] = $dong['MaNguoiDung'];
				$_SESSION['HoTen'] = $dong['TenNguoiDung'];
				$_SESSION['QuyenHan'] = $dong['QuyenHan'];
				
				// Chuyển hướng về trang index.php
				header("Location: index.php");
			}
			else
			{
				ThongBaoLoi("Người dùng đã bị khóa tài khoản!");
			}	
		
		}
		else
		{
			ThongBaoLoi("Tên đăng nhập hoặc mật khẩu không chính xác!");
		}
	}
	
?>