<?php
    // Nhận giá trị từ form
    $MaND = $_POST['MaND'];
    $TenNguoiDung = $_POST['TenNguoiDung'];
    //$TenDangNhap = $_POST['TenDangNhap']; 

    
    // Kiểm tra các trường dữ liệu có hợp lệ không
    if (empty($TenNguoiDung)) {
        ThongBaoLoi("Họ và tên không được bỏ trống!");
    } else {
        
        
            // Cập nhật thông tin vào cơ sở dữ liệu
            $sql = "UPDATE tbl_nguoidung
                    SET TenNguoiDung = ?
                    WHERE MaNguoiDung = ?";
                    
            // Chuẩn bị câu lệnh SQL
            if ($stmt = $connect->prepare($sql)) {
                // Gắn giá trị vào các tham số
                $stmt->bind_param("si", $TenNguoiDung, $MaND);
                
                // Thực thi câu lệnh SQL
                if ($stmt->execute()) {
                    ThongBao("Cập nhật hồ sơ thành công!");
                } else {
                    ThongBaoLoi("Có lỗi khi cập nhật hồ sơ!");
                }

                // Đóng statement
                $stmt->close();
            } else {
                ThongBaoLoi("Không thể chuẩn bị câu lệnh SQL!");
            }
        
    }

?>
