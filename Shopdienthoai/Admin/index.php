<?php
//session_set_cookie_params(30); // 1800 giây = 30 phút
session_start();


include_once "cauhinh.php";

include_once "thuvien.php";
?>
<!DOCTYPE html>
<html>

<head>
    <title>Trang Tin Điện Thoại</title>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="./css/style.css">
    <script src="scripts/ckeditor/ckeditor.js"></script>

</head>

<body>
    <div id="TrangWeb">
        <div id="PhanDau"></div>

        <div id="PhanMenu" style="background-color: red;">

            <?php


			if (isset($_SESSION['MaND']) && isset($_SESSION['HoTen'])) {
				echo '<div class="danhmuc-title" style = "float: left;"><b> DANH MỤC </b></div>';
				echo '<div class = "container1" style = "color: black;">';
				echo "Xin chào " . $_SESSION['HoTen'] . " &nbsp;&nbsp;||&nbsp;&nbsp;";
				echo '<a href="index.php?do=dangxuat" style="color: black; text-decoration: none;">Đăng xuất</a>';
				echo '</div>';
				echo '<div style="clear: both;"></div>';
			}
			?>
        </div>

        <div id="PhanGiua">
            <div id="BenTrai">
                <?php
				//hiện menu quản lý
				if (!isset($_SESSION['MaND'])) {
					echo '<h3>Quản lý</h3>';
					echo '<ul>';
					echo '<li><a href="index.php?do=dangnhap">Đăng nhập</a></li>';
					echo '<li><a href="index.php?do=dangky">Đăng ký</a></li>';
					echo '</ul>';
				} else {

					echo '<div class="sidebar">';

					//PHẦN QUẢN LÝ
					echo '<div class="menu-item"> ';
					echo '<button class="menu-btn">Quản lý</button>';
					echo '<div class="submenu">';

					if ($_SESSION['QuyenHan'] == 1) {
						echo '<ul>';
						echo '<li><a href="index.php?do=nhasanxuat">Danh sách nhà sản xuất </a></li>';
						echo '<li><a href="index.php?do=sanpham">Danh sách sản phẩm</a></li>';
						echo '<li><a href="index.php?do=nguoidung">Danh sách người dùng</a></li>';
						echo '</ul>';
					}
					echo '</div>';
					echo '</div>';

					//PHẦN HỒ SƠ
					echo '<div class="menu-item">';
					echo '<button class="menu-btn">Hồ sơ cá nhân</button>';
					echo '<div class="submenu1">';

					if (isset($_SESSION['MaND'])) {
						echo '<ul>';
						echo '<li><a href="index.php?do=hosocanhan">Hồ sơ cá nhân</a></li>';
						echo '<li><a href="index.php?do=doimatkhau">Đổi mật khẩu</a></li>';
						echo '</ul>';
					}
					echo '</div>';
					echo '</div>';
					//PHẦN KHÁC TÙY CHỌN
					// Dich Vu
					echo '<div class="menu-item">'; //begin
					echo '<button class="menu-btn">Dịch vụ</button>';
					echo '<ul>';
					echo '<li><a href="">Nạp tiền điện thoại</a></li>';
					echo '<li><a href="">Sim điện thoại</a></li>';
					echo '<li><a href="">Điện thoại trả sau</a></li>';
					echo '</ul>';
					echo '</div>'; //end

					//Thong Ke
					echo '<div class="menu-item">';
					echo '<button class="menu-btn">Thống kê</button>';
					echo '<ul>';
					echo '<li><a href="">Sản phẩm bán chạy nhất </a></li>';
					echo '<li><a href="">Số lượng sản phẩm đã bán</a></li>';
					echo '<li><a href="">Đánh giá, góp ý</a></li>';
					echo '</ul>';
					echo '</div>';

					//Lien He
					echo '<div class="menu-item">'; //begin
					echo '<button class="menu-btn">Liên hệ</button>';
					echo '<ul>';
					echo '<li><a href="">Tư vấn mua hàng</a></li>';
					echo '<li><a href="">Hỗ trợ kỹ thuật</a></li>';
					echo '<li><a href="">Góp ý, khiếu nại</a></li>';
					echo '</ul>';
					echo '</div>'; //end

					echo '</div>';
				}
				?>


            </div>
            <div id="BenPhai">
                <?php
				$do = isset($_GET['do']) ? $_GET['do'] : "home";
				include $do . ".php";
				?>
            </div>
        </div>
        <div id="PhanCuoi">
            <div class="lienhe" style="color: black;">Liên hệ: cuahangdienthoai@agu.edu.vn</div>
        </div>
    </div>
    <!--PHẦN NÀY ĐỂ CHO SLIDE BAR HOẠT ĐỘNG-->
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        console.log("DOM loaded");
        const menuButtons = document.querySelectorAll(".menu-btn");
        console.log("Buttons found:", menuButtons);

        menuButtons.forEach((button) => {
            button.addEventListener("click", function() {
                console.log("Button clicked:", this);
                this.classList.toggle("active");
                const submenu = this.nextElementSibling;
                if (submenu) {
                    console.log("Toggling submenu:", submenu);
                    submenu.style.display =
                        submenu.style.display === "block" ? "none" : "block";
                }
            });
        });
    });
    </script>
</body>

</html>