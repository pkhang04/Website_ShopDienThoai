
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
    .form-group input[type="password"] {
      flex: 2; /* Input chiếm 2 phần chiều rộng */
      padding: 10px;
      font-size: 14px;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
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
  <h2>ĐỔI MẬT KHẨU</h2>

  <form action="index.php?do=doimatkhau_xuly" method="post">
    <div class="container">
	<input type="hidden" value="<?php echo $_SESSION['MaND']; ?>" name="MaNguoiDung" />
   

      <!-- Mật khẩu -->
      <div class="form-group">
        <label for="password"><b>Mật khẩu cũ:</b></label>
        <input type="password" placeholder="Tối thiểu 6 kí tự, không có khoảng trắng" name="password" required>
      </div>

		    <!-- Mật khẩu -->
      <div class="form-group">
        <label for="password"><b>Mật khẩu mới:</b></label>
        <input type="password" placeholder="Tối thiểu 6 kí tự, không có khoảng trắng" name="password_new" required>
      </div>
	  
	  
      <!-- Xác nhận mật khẩu -->
      <div class="form-group">
        <label for="confirm_password"><b>Xác nhận mật khẩu mới:</b></label>
        <input type="password" placeholder="Tối thiểu 6 kí tự, không có khoảng trắng" name="confirm_password" required>
      </div>

      <!-- Nút đăng ký -->
      <div>
        <button type="submit" name="submit">ĐỔI MẬT KHẨU</button>
      </div>
    </div>
  </form>
</body>
</html>
