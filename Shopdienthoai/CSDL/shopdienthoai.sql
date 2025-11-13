-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 19, 2024 at 04:18 AM
-- Server version: 5.7.25
-- PHP Version: 7.1.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shopdienthoai`
--
CREATE DATABASE IF NOT EXISTS `shopdienthoai` DEFAULT CHARACTER SET utf8 COLLATE utf8_unicode_ci;
USE `shopdienthoai`;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_nguoidung`
--

CREATE TABLE `tbl_nguoidung` (
  `MaNguoiDung` int(10) NOT NULL,
  `TenNguoiDung` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `TenDangNhap` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `MatKhau` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `QuyenHan` tinyint(1) NOT NULL,
  `Khoa` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `tbl_nguoidung`
--

INSERT INTO `tbl_nguoidung` (`MaNguoiDung`, `TenNguoiDung`, `TenDangNhap`, `MatKhau`, `QuyenHan`, `Khoa`) VALUES
(1, 'Huỳnh Trung Kiên', 'htk', '827ccb0eea8a706c4c34a16891f84e7b', 1, 0),
(2, 'Trần Văn A', 'tva', '827ccb0eea8a706c4c34a16891f84e7b', 2, 0),
(3, 'Phan Bảo Khang', 'pbk', '827ccb0eea8a706c4c34a16891f84e7b', 1, 0),
(4, 'Nguyễn Văn C', 'nvc', '827ccb0eea8a706c4c34a16891f84e7b', 2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_nhasanxuat`
--

CREATE TABLE `tbl_nhasanxuat` (
  `IdNhaSanXuat` int(20) NOT NULL,
  `TenNhaSanXuat` varchar(20) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `tbl_nhasanxuat`
--

INSERT INTO `tbl_nhasanxuat` (`IdNhaSanXuat`, `TenNhaSanXuat`) VALUES
(1, 'Oppo'),
(2, 'Samsung'),
(3, 'Vivo'),
(4, 'iPhone');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sanpham`
--

CREATE TABLE `tbl_sanpham` (
  `IdSanPham` int(10) NOT NULL,
  `MaSanPham` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `TenSanPham` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `IdNhaSanXuat` int(20) NOT NULL,
  `HinhAnh` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `DonGia` int(20) NOT NULL,
  `MoTa` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `SoLuong` int(20) NOT NULL,
  `TiLeGiamGia` int(10) NOT NULL,
  `CauHinh` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `LuotXem` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `tbl_sanpham`
--

INSERT INTO `tbl_sanpham` (`IdSanPham`, `MaSanPham`, `TenSanPham`, `IdNhaSanXuat`, `HinhAnh`, `DonGia`, `MoTa`, `SoLuong`, `TiLeGiamGia`, `CauHinh`, `LuotXem`) VALUES
(1, 'Oppo01', 'OPPO Reno12 F 5G', 1, 'images/oppo01.jpg', 9990000, 'OPPO Reno12 F 5G 12GB/256GB/5000 mAh/45 W', 5, 7, '<p>OPPO Reno12 F 5G 12GB/256GB,Camera trước: 32 MP,Pin 5000 mAh, Sạc 45 W</p>\r\n', 112),
(2, 'Oppo02', 'OPPO Reno12 Pro 5G', 1, 'images/oppo02.jpg', 18990000, 'OPPO Reno12 Pro 5G 12GB/512GB/5000 mAh/80 W', 5, 5, '<p>OPPO Reno12 Pro 5G 12GB/512GB,Camera trước: 50 MP,Pin 5000 mAh, Sạc 80 W</p>\r\n', 22),
(3, 'Samsung01', 'Samsung Galaxy A16 ', 2, 'images/samsung01.jpg', 5890000, 'Samsung Galaxy A16/8 GB/128 GB/5000 mAh/25 W', 4, 9, '<p>Samsung Galaxy A16 8GB/128GB,Camera trước: 13 MP,Pin 5000 mAh, Sạc 25 W</p>\r\n', 4),
(4, 'iPhone01', 'iPhone 15', 4, 'images/iphone01.jpg', 22990000, 'iPhone 15 6GB/128GB/3349 mAh/20 W', 10, 5, '<p>iPhone 15 6GB/128 GB,Camera trước: 12 MP,Pin 3349 mAh, Sạc 20 W</p>\r\n', 10),
(5, 'iPhone02', 'iPhone 12', 4, 'images/iphone02.jpg', 13090000, 'iPhone 12 4GB/64GB/2815 mAh/20 W', 6, 8, '<p>iPhone 12 4GB/64GB,Camera trước: 12 MP,Pin 2815 mAh, Sạc 20 W</p>\r\n', 6),
(6, 'Samsung02', 'Samsung Galaxy S23 Ultra 5G', 2, 'images/samsung02.jpg', 20990000, 'Samsung Galaxy S23 Ultra 5G 8GB/256GB/5000 mAh/45W', 4, 7, '<p>Samsung Galaxy S23 Ultra 5G 8GB/256GB,Camera trước: 12 MP,Pin 5000 mAh, Sạc 45 W</p>\r\n', 7),
(7, 'Vivo01', 'vivo Y28 ', 3, 'images/vivo01.jpg', 5790000, 'vivo Y28 8GB/128GB/6000 mAh/44 W', 4, 6, '<p>vivo Y28 8GB/128GB,Camera trước: 8 MP,Pin 6000 mAh, Sạc 44 W</p>\r\n', 5),
(8, 'Vivo02', 'vivo V40 Lite ', 3, 'images/vivo02.jpg', 8490000, 'vivo V40 Lite 8GB/256GB/5000 mAh/80 W', 5, 7, '<p>vivo V40 Lite 8GB/256GB,Camera trước: 32 MP,Pin 5000 mAh, Sạc 80 W</p>\r\n', 4),
(9, 'Oppo03', 'OPPO A60', 1, 'images/oppo03.jpg', 5490000, 'OPPO A60 8GB/128GB/5000 mAh/45 W', 5, 4, '<p>OPPO A60 8GB/128GB,Camera trước: 8 MP,Pin 5000 mAh, Sạc 45 W</p>\r\n', 5),
(10, 'Samsung04', 'Samsung Galaxy M35 5G', 2, 'images/samsung04.jpg', 8790000, 'Samsung Galaxy M35 5G 8GB/256GB/6000 mAh/25 W', 4, 7, '<p>Samsung Galaxy M35 5G 8GB/256GB,Camera trước: 13 MP,Pin 6000 mAh, Sạc 25 W</p>\r\n', 1),
(11, 'Samsung03', 'Samsung Galaxy S24 5G', 2, 'images/samsung03.jpg', 22990000, 'Samsung Galaxy S24 5G 8GB/256GB/4000 mAh/25 W', 5, 8, '<p>Samsung Galaxy S24 5G 8GB/256GB,Camera trước: 12 MP,Pin 4000 mAh, Sạc 25 W</p>\r\n', 1),
(12, 'Oppo04', 'OPPO A79 5G', 1, 'images/oppo04.jpg', 7490000, 'OPPO A79 5G 8GB/256GB/5000 mAh/33 W', 6, 5, '<p>OPPO A79 5G 8GB/256GB,Camera trước: 8 MP,Pin 5000 mAh, Sạc 33 W</p>\r\n', 0),
(13, 'Oppo05', 'OPPO Reno12 F ', 1, 'images/oppo05.jpg', 8990000, 'OPPO Reno12 F 8GB/256GB/5000 mAh/45 W', 10, 7, '<p>OPPO Reno12 F 8GB/256GB,Camera trước: 32 MP,Pin 5000 mAh, Sạc 45 W</p>\r\n', 0),
(14, 'Samsung05', 'Samsung Galaxy A55 5G', 2, 'images/samsung05.jpg', 11990000, 'Samsung Galaxy A55 5G 12GB/256GB/5000 mAh/25 W', 20, 10, '<p>Samsung Galaxy A55 5G 12GB/256GB,Camera trước: 32 MP,Pin 5000 mAh, Sạc 25 W</p>\r\n', 2),
(15, 'Vivo03', 'vivo V30e 5G ', 3, 'images/vivo03.jpg', 10490000, 'vivo V30e 5G 12GB/256GB/5500 mAh/44 W', 6, 7, '<p>vivo V30e 5G 12GB/256GB,Camera trước: 32 MP,Pin 5500 mAh, Sạc 44 W</p>\r\n', 2),
(16, 'Vivo04', 'vivo Y19s ', 3, 'images/vivo04.jpg', 5290000, 'vivo Y19s 6GB/128GB/5500 mAh/15 W', 9, 8, '<p>vivo Y19s 6GB/128GB,Camera trước: 5 MP,Pin 5500 mAh, Sạc 15 W</p>\r\n', 2),
(17, 'Vivo05', 'vivo Y03T ', 3, 'images/vivo05.jpg', 4290000, 'vivo Y03T 4GB/128GB/5000 mAh/15 W', 15, 9, '<p>vivo Y03T 4GB/128GB,Camera trước: 5 MP,Pin 5000 mAh, Sạc 15 W</p>\r\n', 2),
(18, 'iPhone04', 'iPhone 11', 4, 'images/iphone04.jpg', 11790000, 'iPhone 11 4GB/64GB/3110 mAh/18 W', 5, 7, '<p>iPhone 11 4GB/64GB,Camera trước: 12 MP,Pin 3110 mAh, Sạc 18 W</p>\r\n', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_nguoidung`
--
ALTER TABLE `tbl_nguoidung`
  ADD PRIMARY KEY (`MaNguoiDung`),
  ADD UNIQUE KEY `TenNguoiDung` (`TenNguoiDung`);

--
-- Indexes for table `tbl_nhasanxuat`
--
ALTER TABLE `tbl_nhasanxuat`
  ADD PRIMARY KEY (`IdNhaSanXuat`);

--
-- Indexes for table `tbl_sanpham`
--
ALTER TABLE `tbl_sanpham`
  ADD PRIMARY KEY (`IdSanPham`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_nguoidung`
--
ALTER TABLE `tbl_nguoidung`
  MODIFY `MaNguoiDung` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_nhasanxuat`
--
ALTER TABLE `tbl_nhasanxuat`
  MODIFY `IdNhaSanXuat` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_sanpham`
--
ALTER TABLE `tbl_sanpham`
  MODIFY `IdSanPham` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
