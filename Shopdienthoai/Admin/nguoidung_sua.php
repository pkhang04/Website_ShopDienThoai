<?php

    $MaNguoiDung = $_GET['id']; // Lấy ID từ URL
    $sql = "SELECT * FROM `tbl_nguoidung` WHERE `MaNguoiDung` = '$MaNguoiDung'";
    $danhsach = $connect->query($sql);
	//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
	if (!$danhsach) {
		die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
		exit();
	}
	
	$dong = $danhsach->fetch_array(MYSQLI_ASSOC)
?>
<!DOCTYPE html>
<html>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      font-family: Arial, Helvetica, sans-serif;
    }

    form {
      border: 3px solid #f1f1f1;
      max-width: 500px;
      margin: 20px auto; /* Căn giữa form trên trang */
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      border-radius: 8px;
    }

    h2 {
      text-align: center;
      font-size: 18px;
      color: #4169E1;
      font-family: Tahoma;
      text-shadow: 2px 2px 3px #00FF00;
    }

    .form-group {
      display: flex;
      align-items: center; /* Căn giữa theo chiều dọc */
      margin-bottom: 15px;
    }

    .form-group label {
      flex: 1; /* Căn trái và chiếm 1 phần chiều rộng */
      font-size: 16px;
      text-align: right;
      margin-right: 10px;
    }

    .form-group input[type="text"], 
    .form-group input[type="password"], 
    .form-group select {
      flex: 2; /* Input và dropdown chiếm 2 phần chiều rộng */
      padding: 10px;
      font-size: 14px;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
      background-color: white; /* Đảm bảo dropdown nền trắng */
    }


    button {
      background-color: #04AA6D;
      color: white;
      padding: 14px 20px;
      margin: 8px 0;
      border: none;
      cursor: pointer;
      width: 100%; /* Nút đăng ký chiếm toàn bộ chiều rộng */
      font-size: 16px;
      border-radius: 4px;
    }

    button:hover {
      opacity: 0.8;
    }

    .container {
      padding: 16px;
    }
  </style>
</head>
<body>


<h2>Chỉnh sửa người dùng</h2>
<form action="index.php?do=nguoidung_sua_xuly" method="post">
 <div class="container">
	
			<input type="hidden" name="MaNguoiDung" value="<?php echo $dong['MaNguoiDung']; ?>">
		  
		  
			<div class="form-group">
				<label for="TenNguoiDung"><b>Họ và tên: </b></label>
				<input type="text" value="<?php echo $dong['TenNguoiDung']; ?>" name="TenNguoiDung" /><br>
			</div>
			
			<div class="form-group">
				<label for="TenDangNhap"><b>Tên đăng nhập: </b></label>
				<input type="text" value="<?php echo $dong['TenDangNhap']; ?>" name="TenDangNhap" /><br>
			</div>
			
			
			<div class="form-group">
				<label for="QuyenHan"><b>Quyền hạn: </b></label>
					<select name="QuyenHan" id="QuyenHan">
						<option value="1" <?php if ($dong['QuyenHan'] == 1) echo 'selected'; ?>>Quản trị</option>
						<option value="2" <?php if ($dong['QuyenHan'] == 2) echo 'selected'; ?>>Thành viên</option>
					</select>
			</div>

			<div class="form-group">
				<label for="Khoa"><b>Trạng thái: </b></label>
				<select name="Khoa" id="Khoa">
					<option value="0" <?php if ($dong['Khoa'] == 0) echo 'selected'; ?>>Hoạt động</option>
					<option value="1" <?php if ($dong['Khoa'] == 1) echo 'selected'; ?>>Khóa</option>
				</select>
			</div>
	
		
		<div>
			<button type="submit" name="submit">Lưu thay đổi</button>
		</div>
	</div>
</form>






  

	
	
	
	
	
	

	
