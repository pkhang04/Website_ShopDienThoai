<?php
// Cấu hình số bản ghi trên mỗi trang
$records_per_page = 5;

// Lấy số trang hiện tại từ URL
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max($page, 1); // Đảm bảo số trang không nhỏ hơn 1

// Tính toán OFFSET
$offset = ($page - 1) * $records_per_page;

// Đếm tổng số bản ghi
$sql_count = "SELECT COUNT(*) AS total FROM tbl_nhasanxuat";
$result_count = $connect->query($sql_count);
$row_count = $result_count->fetch_assoc();
$total_records = $row_count['total'];

// Tính tổng số trang
$total_pages = ceil($total_records / $records_per_page);


	$sql = "select * from tbl_nhasanxuat LIMIT $records_per_page OFFSET $offset";
	$danhsach = $connect->query($sql);
	//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
	if (!$danhsach) {
		die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
		exit();
	}
?>
<h3>Danh sách chủ đề</h3>
<table class="DanhSach">
	<tr>
		<th width="30%">ID nhà sản xuất</th>
		<th width="55%">Tên nhà sản xuất</th>
		<th width="15%" colspan="2">Hành động</th>
	</tr>
	<?php
		while ($dong = $danhsach->fetch_array(MYSQLI_ASSOC)) {		
			echo "<tr  bgcolor='#ffffff' onmouseover='this.style.background=\"#dee3e7\"' onmouseout='this.style.background=\"#ffffff\"'>";
				echo "<td>" . $dong["IdNhaSanXuat"] . "</td>";
				echo "<td>" . $dong["TenNhaSanXuat"] . "</td>";
				echo "<td align='center'><a href='index.php?do=nhasanxuat_sua&id=" . $dong["IdNhaSanXuat"] . "'><img src='images/edit.png' /></a></td>";
				echo "<td align='center'><a href='index.php?do=nhasanxuat_xoa&id=" . $dong["IdNhaSanXuat"] . "' onclick='return confirm(\"Bạn có muốn xóa chủ đề " . $dong['TenNhaSanXuat'] . " không?\")'><img src='images/delete.png' /></a></td>";
			echo "</tr>";
		}
	?>
</table>
	
<a href="index.php?do=nhasanxuat_them">Thêm mới nhà sản xuất</a>
</form>

<div class="pagination" align="center">
    <?php if ($page > 1): ?>
        <a href="index.php?do=nhasanxuat&page=<?= $page - 1 ?>">&laquo;</a>
    <?php endif; ?>

    <?php
    $range = 3; // Số trang hiển thị xung quanh trang hiện tại
    $start_page = max(1, $page - $range);
    $end_page = min($total_pages, $page + $range);

    if ($start_page > 1): ?>
        <a href="index.php?do=nhasanxuat&page=1">1</a>
        <?php if ($start_page > 2): ?>
            <span>...</span>
        <?php endif; ?>
    <?php endif; ?>

    <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
        <?php if ($i == $page): ?>
            <a href="index.php?do=nhasanxuat&page=<?= $i ?>" class="active"><?= $i ?></a>
        <?php else: ?>
            <a href="index.php?do=nhasanxuat&page=<?= $i ?>"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>

    <?php if ($end_page < $total_pages): ?>
        <?php if ($end_page < $total_pages - 1): ?>
            <span>...</span>
        <?php endif; ?>
        <a href="index.php?do=nhasanxuat&page=<?= $total_pages ?>"><?= $total_pages ?></a>
    <?php endif; ?>

    <?php if ($page < $total_pages): ?>
        <a href="index.php?do=nhasanxuat&page=<?= $page + 1 ?>">&raquo;</a>
    <?php endif; ?>
</div>