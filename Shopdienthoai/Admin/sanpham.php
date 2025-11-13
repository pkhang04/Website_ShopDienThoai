<?php
	$records_per_page = 5;

	// Lấy số trang hiện tại từ URL
	$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
	$page = max($page, 1); // Đảm bảo số trang không nhỏ hơn 1

	// Tính toán OFFSET
	$offset = ($page - 1) * $records_per_page;

	// Đếm tổng số bản ghi
	$sql_count = "SELECT COUNT(*) AS total FROM tbl_sanpham";
	$result_count = $connect->query($sql_count);
	$row_count = $result_count->fetch_assoc();
	$total_records = $row_count['total'];

	// Tính tổng số trang
	$total_pages = ceil($total_records / $records_per_page);

		$sql = "select A.MaSanPham, A.TenSanPham, B.TenNhaSanXuat, A.HinhAnh
			from tbl_sanpham A, tbl_nhasanxuat B
			where A.IdNhaSanXuat = B.IdNhaSanXuat ORDER by `IdSanPham` DESC LIMIT $records_per_page OFFSET $offset";
		$danhsach = $connect->query($sql);
		//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
		if (!$danhsach) {
			die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
			exit();
	}
?>



<h3>Danh sách sản phẩm</h3>
<table class="DanhSach">
	<tr>
		<th>STT</th>
		<th>Mã sản phẩm</th>
		<th>Tên sản phẩm</th>
		<th>Nhà sản xuất</th>
		<th>Hình ảnh</th>
		<th colspan="2">Hành động</th>
	</tr>
	<?php
		$stt = 1;
		while ($dong = $danhsach->fetch_array(MYSQLI_ASSOC)) {	
			echo "<tr>";
				echo "<td>" . $stt . "</td>";
				echo "<td>" . $dong['MaSanPham'] . "</td>";
				echo "<td><a href='index.php?do=sanpham_chitiet&id=" . $dong['MaSanPham'] . "'>" . $dong['TenSanPham'] . "</a></td>";
				echo "<td>" . $dong['TenNhaSanXuat'] . "</td>";
				echo "<td><img src='".$dong['HinhAnh']."' width='100'/></td>";

				echo "<td align='center'><a href='index.php?do=sanpham_sua&id=" . $dong['MaSanPham'] . "'><img src='images/edit.png' /></a></td>";
				echo "<td align='center'><a href='index.php?do=sanpham_xoa&id=" . $dong['MaSanPham'] . "' onclick='return confirm(\"Bạn có muốn xóa bài viết " . $dong['TenSanPham'] . " không?\")'><img src='images/delete.png' /></a></td>";
			echo "</tr>";
			$stt++;
		}
	?>
</table>

<a href="index.php?do=sanpham_them">Thêm sản phẩm</a>

<div class="pagination" align="center">
    <?php if ($page > 1): ?>
        <a href="index.php?do=sanpham&page=<?= $page - 1 ?>">&laquo;</a>
    <?php endif; ?>

    <?php
    $range = 3; // Số trang hiển thị xung quanh trang hiện tại
    $start_page = max(1, $page - $range);
    $end_page = min($total_pages, $page + $range);

    if ($start_page > 1): ?>
        <a href="index.php?do=sanpham&page=1">1</a>
        <?php if ($start_page > 2): ?>
            <span>...</span>
        <?php endif; ?>
    <?php endif; ?>

    <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
        <?php if ($i == $page): ?>
            <a href="index.php?do=sanpham&page=<?= $i ?>" class="active"><?= $i ?></a>
        <?php else: ?>
            <a href="index.php?do=sanpham&page=<?= $i ?>"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>

    <?php if ($end_page < $total_pages): ?>
        <?php if ($end_page < $total_pages - 1): ?>
            <span>...</span>
        <?php endif; ?>
        <a href="index.php?do=sanpham&page=<?= $total_pages ?>"><?= $total_pages ?></a>
    <?php endif; ?>

    <?php if ($page < $total_pages): ?>
        <a href="index.php?do=sanpham&page=<?= $page + 1 ?>">&raquo;</a>
    <?php endif; ?>
</div>