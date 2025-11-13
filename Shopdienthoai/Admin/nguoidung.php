<?php
	$records_per_page = 5;

	// Lấy số trang hiện tại từ URL
	$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
	$page = max($page, 1); // Đảm bảo số trang không nhỏ hơn 1

	// Tính toán OFFSET
	$offset = ($page - 1) * $records_per_page;

	// Đếm tổng số bản ghi
	$sql_count = "SELECT COUNT(*) AS total FROM tbl_nguoidung";
	$result_count = $connect->query($sql_count);
	$row_count = $result_count->fetch_assoc();
	$total_records = $row_count['total'];


	// Tính tổng số trang
	$total_pages = ceil($total_records / $records_per_page);

		$sql = "SELECT * FROM tbl_nguoidung LIMIT $records_per_page OFFSET $offset";
		$danhsach = $connect->query($sql);
		//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
		if (!$danhsach) {
			die("Không thể thực hiện câu lệnh SQL1: " . $connect->connect_error);
			exit();
		}

?>

<h3>Danh sách người dùng</h3>
<table class="DanhSach">
	<tr>
		<th>Mã ND</th>
		<th>Họ và tên</th>
		<th>Tên đăng nhập</th>
		<th>Quyền</th>
		<th colspan="3">Hành động</th>
	</tr>
	<?php
		$stt = 1;
		//Dùng vòng lặp while truy xuất các phần tử trong table
		while ($dong = $danhsach->fetch_array(MYSQLI_ASSOC)) 
		{			
			echo "<tr  bgcolor='#ffffff' onmouseover='this.style.background=\"#dee3e7\"' onmouseout='this.style.background=\"#ffffff\"'>";
				echo "<td>" . $dong["MaNguoiDung"] . "</td>";
				echo "<td>" . $dong["TenNguoiDung"] . "</td>";
				echo "<td>" . $dong["TenDangNhap"] . "</td>";
				
				echo "<td>";
					if($dong["QuyenHan"] == 1)
						echo "Quản trị (<a href='index.php?do=nguoidung_kichhoat&id=" . $dong["MaNguoiDung"] . "&quyen=2'>Hạ quyền</a>)";
					else
						echo "Thành viên (<a href='index.php?do=nguoidung_kichhoat&id=" . $dong["MaNguoiDung"] . "&quyen=1'>Nâng quyền</a>)";
				echo "</td>";
				
				echo "<td align='center'>";
					if($dong["Khoa"] == 0)
						echo "<a href='index.php?do=nguoidung_kichhoat&id=" . $dong["MaNguoiDung"] . "&khoa=1'><img src='images/active.png' /></a>";
					else
						echo "<a href='index.php?do=nguoidung_kichhoat&id=" . $dong["MaNguoiDung"] . "&khoa=0'><img src='images/ban.png' /></a>";
				echo "</td>";
				
				echo "<td align='center'><a href='index.php?do=nguoidung_sua&id=" . $dong["MaNguoiDung"] . "'><img src='images/edit.png' /></a></td>";
				echo "<td align='center'><a href='index.php?do=nguoidung_xoa&id=" . $dong["MaNguoiDung"] . "' onclick='return confirm(\"Bạn có muốn xóa người dùng " . $dong['TenNguoiDung'] . " không?\")'><img src='images/delete.png' /></a></td>";
			echo "</tr>";
		}
	?>
</table>
	
<a href="index.php?do=dangky">Thêm mới người dùng</a>
</form>


<div class="pagination" align="center">
    <?php if ($page > 1): ?>
        <a href="index.php?do=nguoidung&page=<?= $page - 1 ?>">&laquo;</a>
    <?php endif; ?>

    <?php
    $range = 3; // Số trang hiển thị xung quanh trang hiện tại
    $start_page = max(1, $page - $range);
    $end_page = min($total_pages, $page + $range);

    if ($start_page > 1): ?>
        <a href="index.php?do=nguoidung&page=1">1</a>
        <?php if ($start_page > 2): ?>
            <span>...</span>
        <?php endif; ?>
    <?php endif; ?>

    <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
        <?php if ($i == $page): ?>
            <a href="index.php?do=nguoidung&page=<?= $i ?>" class="active"><?= $i ?></a>
        <?php else: ?>
            <a href="index.php?do=nguoidung&page=<?= $i ?>"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>

    <?php if ($end_page < $total_pages): ?>
        <?php if ($end_page < $total_pages - 1): ?>
            <span>...</span>
        <?php endif; ?>
        <a href="index.php?do=nguoidung&page=<?= $total_pages ?>"><?= $total_pages ?></a>
    <?php endif; ?>

    <?php if ($page < $total_pages): ?>
        <a href="index.php?do=nguoidung&page=<?= $page + 1 ?>">&raquo;</a>
    <?php endif; ?>
</div>