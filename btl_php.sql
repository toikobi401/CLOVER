-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 09, 2025 lúc 03:22 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `btl_php`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Quản lý','Nhân viên') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(11, 'dat', 'ledat112228@gmail.com', '$2y$10$v2oYgdqedxNuXTcJlociD.WzaryzZQZD88DLjjmkx4fQoBQPDc6BG', 'Quản lý', '2025-11-23 13:12:28', '2025-11-23 13:12:28');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `brands`
--

INSERT INTO `brands` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Capple.vn', '2025-04-09 17:00:00', '2025-05-14 14:39:46'),
(2, 'FreshFarm', '2025-05-26 09:22:02', '2025-05-26 09:22:02');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Hoa quả', 'traicay.jpg', '2025-04-09 17:00:00', '2025-05-27 13:50:48'),
(2, 'Rau củ', 'raucu.jpg', '2025-04-09 17:00:00', '2025-05-27 13:50:57');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `images`
--

CREATE TABLE `images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `images`
--

INSERT INTO `images` (`id`, `product_id`, `image`, `name`, `created_at`, `updated_at`) VALUES
(1, 1, 'cachua.jpg', 'Cà chua sạch (kg)', '2025-04-09 17:00:00', '2025-05-14 14:40:31'),
(2, 2, 'caithia.jpg', 'Cải thìa sạch', '2025-04-09 17:00:00', '2025-05-14 14:40:31'),
(3, 3, 'carot.jpg', 'Cà rốt Đà Lạt (kg)', '2025-04-09 17:00:00', '2025-05-14 14:40:31'),
(4, 4, 'catim.jpg', 'Cà tím sạch', '2025-04-09 17:00:00', '2025-05-14 14:40:31'),
(5, 5, 'raucusach.jpg', 'Rau củ sạch hỗn hợp', '2025-04-09 17:00:00', '2025-05-14 14:40:31'),
(6, 6, 'otchuongdo.jpg', 'Ớt chuông đỏ', '2025-04-09 17:00:00', '2025-05-14 14:40:31'),
(7, 7, 'chanhtuoiirag.jpg', 'Chanh tươi', '2025-04-09 17:00:00', '2025-05-14 14:40:31'),
(8, 8, 'dauhalan.jpg', 'Dâu Hà Lan (kg)', '2025-04-09 17:00:00', '2025-05-14 14:40:31'),
(9, 9, 'dualeoando.jpg', 'Dưa leo An Độ', '2025-04-09 17:00:00', '2025-05-14 14:40:31'),
(10, 10, 'chanhday.jpg', 'Chanh dây (kg)', '2025-04-09 17:00:00', '2025-05-14 14:40:31'),
(11, 11, 'nho.jpg', 'Nho Mỹ', '2025-04-09 17:00:00', '2025-05-14 14:40:31'),
(12, 12, 'traicaytuoi.jpg', 'Trái cây tươi', '2025-04-09 17:00:00', '2025-05-14 14:40:31'),
(13, 13, 'kiwi.jpg', 'Kiwi tươi', '2025-04-09 17:00:00', '2025-05-14 14:40:31'),
(14, 14, 'hongdomy.jpg', 'Hồng đỏ Mỹ (trái)', '2025-04-09 17:00:00', '2025-05-14 14:40:31'),
(15, 15, 'vaithieuloaito.jpg', 'Vải thiều loại to', '2025-04-09 17:00:00', '2025-05-14 14:40:31');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `total_price` double NOT NULL,
  `payment` enum('Tiền mặt','PayOS') NOT NULL DEFAULT 'Tiền mặt',
  `payment_status` enum('Chờ thanh toán','Đã thanh toán','Thất bại') DEFAULT 'Chờ thanh toán',
  `payment_verified_at` timestamp NULL DEFAULT NULL,
  `payos_order_code` varchar(50) DEFAULT NULL COMMENT 'Mã orderCode từ PayOS (dùng để đối chiếu webhook)',
  `payos_transaction_id` varchar(100) DEFAULT NULL COMMENT 'Mã transaction ID từ PayOS webhook',
  `transfer_content` varchar(100) DEFAULT NULL,
  `status` enum('Hủy đơn','Chờ xác nhận','Đang giao','Đã giao') NOT NULL DEFAULT 'Chờ xác nhận',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `name`, `email`, `phone`, `address`, `note`, `total_price`, `payment`, `payment_status`, `payment_verified_at`, `payos_order_code`, `payos_transaction_id`, `transfer_content`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Đặng Lê', 'dangle@gmail.com', '0987654569', 'Hà Nội', NULL, 60000, 'PayOS', 'Đã thanh toán', '2025-05-20 13:42:16', NULL, NULL, NULL, 'Đã giao', '2025-05-20 05:15:36', '2025-05-20 13:42:16'),
(2, 2, 'Phạm Bình An', 'phambinhan@gmail.com', '0956784323', 'Hà Nội', NULL, 75000, 'Tiền mặt', 'Đã thanh toán', '2025-05-21 14:00:43', NULL, NULL, NULL, 'Đang giao', '2025-05-10 03:32:00', '2025-05-21 14:00:43'),
(3, 2, 'Phạm Bình An', 'phambinan@example.com', '0987654321', 'Hà Nội', 'Giao trước 20h', 50000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-05-21 12:23:00', '2025-05-21 12:23:00'),
(17, NULL, 'Tạ Hoa', 'admin@gmail.com', '0385968589', 'Chua Boc', '', 405000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-05-24 05:38:19', '2025-05-24 05:38:19'),
(46, NULL, 'Tạ Hoa', 'admin@gmail.com', '0385968589', 'Chua Boc', '', 95000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-05-24 11:44:39', '2025-05-24 11:44:39'),
(65, 5, 'Tạ Thị Hòa', 'tahoa992004@gmail.com', '0385968589', 'Chua Boc', '', 40000, 'Tiền mặt', 'Đã thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-05-25 05:09:43', '2025-05-25 05:09:43'),
(67, NULL, 'Tạ Thị Hòa', 'tahoa992004@gmail.com', '0385968589', 'Chua Boc', '', 95000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-05-25 05:45:52', '2025-05-25 05:45:52'),
(70, 5, 'Tạ Thị Hòa', 'tahoa992004@gmail.com', '0385968589', 'Chua Boc', '', 220000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-05-25 05:59:30', '2025-05-25 06:00:08'),
(73, NULL, 'Tạ Hoaaa', 'tahoa992004@gmail.com', '0385968589', 'Chua Boc', '', 25000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-05-25 06:05:46', '2025-05-25 06:06:39'),
(77, 6, 'Tạ Hoa', 'tahoa992004@gmail.com', '0385968589', 'Chua Boc', 'Giao chiều tối', 108000, 'PayOS', 'Đã thanh toán', '2025-05-29 02:43:07', NULL, NULL, NULL, 'Đang giao', '2025-05-25 11:31:31', '2025-05-29 02:43:07'),
(85, NULL, 'Tạ Hoa', 'tahoa992004@gmail.com', '0385968589', 'Chua Boc', '', 108000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-05-25 12:53:14', '2025-05-25 13:01:24'),
(87, 5, 'Tạ Thị Hòa', 'tahoa992004@gmail.com', '0385968589', 'Chua Boc', '', 85000, 'Tiền mặt', 'Đã thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-05-25 13:27:15', '2025-05-25 13:27:19'),
(91, 6, 'Nguyễn Văn B', 'admin@gmail.com', '0385968589', 'Chua Boc', '', 288000, 'PayOS', 'Thất bại', NULL, NULL, NULL, NULL, 'Hủy đơn', '2025-05-25 14:18:56', '2025-05-25 15:05:44'),
(92, NULL, 'Tạ Thị Hòaa', 'tahoa992004@gmail.com', '0385968589', 'Chua Boc', '', 171000, 'Tiền mặt', 'Đã thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-05-25 14:20:33', '2025-05-25 14:20:38'),
(93, NULL, 'Tạ Bích Hợp', 'tahoa20004@gmail.com', '0987456778', 'Hà Nội', 'Giao sau 21h', 100000, 'Tiền mặt', 'Đã thanh toán', '2025-05-25 15:07:44', NULL, NULL, NULL, 'Đang giao', '2025-05-25 14:45:22', '2025-05-25 15:07:44'),
(94, 6, 'Nguyễn Văn B', 'tahoa20004@gmail.com', '0385968589', 'Chua Boc', 'Giao sau 21h', 40000, 'PayOS', 'Đã thanh toán', '2025-05-25 15:05:03', NULL, NULL, NULL, 'Đã giao', '2025-05-25 14:47:04', '2025-05-25 15:05:03'),
(95, 6, 'Nguyễn Văn B', 'admin@gmail.com', '0385968589', 'Chua Boc', '', 120000, 'Tiền mặt', 'Đã thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-05-25 15:17:47', '2025-05-25 15:17:52'),
(96, 6, 'Nguyễn Văn B', 'admin@gmail.com', '0385968589', 'Chua Boc', '', 108000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-05-26 14:31:35', '2025-05-26 14:31:35'),
(97, NULL, 'Tạ Hoa', 'tathoa992004@gmail.com', '0385968589', 'Chua Boc', '', 85000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-05-26 17:34:51', '2025-05-26 17:35:41'),
(98, NULL, 'Tạ Hoa', 'tahoa992004@gmail.com', '0385968589', 'Chua Boc', '', 25000, 'Tiền mặt', 'Đã thanh toán', '2025-05-29 02:40:29', NULL, NULL, NULL, 'Đã giao', '2025-05-26 17:36:45', '2025-05-29 02:40:29'),
(99, 6, 'Nguyễn Văn B', 'admin@gmail.com', '0385968589', 'Chua Boc', '', 47700, 'PayOS', 'Đã thanh toán', '2025-05-28 04:44:33', NULL, NULL, NULL, 'Đã giao', '2025-05-28 04:41:23', '2025-05-28 04:44:33'),
(100, NULL, 'tạ bích hợp', 'tahoa992004@gmail.com', '0385968589', 'Chua Boc', '', 40000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-05-30 14:53:54', '2025-05-30 14:54:33'),
(101, 6, 'Nguyễn Văn B', 'admin@gmail.com', '0385968589', 'Chua Boc', '', 120000, 'PayOS', 'Đã thanh toán', '2025-11-23 13:13:42', NULL, NULL, NULL, 'Đã giao', '2025-06-02 08:28:08', '2025-11-23 13:13:42'),
(102, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, 'Tiền mặt', 'Đã thanh toán', '2025-11-23 13:25:23', NULL, NULL, NULL, 'Đã giao', '2025-11-23 13:24:47', '2025-11-23 13:25:23'),
(103, NULL, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 100000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-11-23 14:22:43', '2025-11-23 14:22:43'),
(104, NULL, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 100000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-11-23 14:22:46', '2025-11-23 14:22:46'),
(105, NULL, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 100000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-11-23 14:22:49', '2025-11-23 14:22:49'),
(106, NULL, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 100000, 'PayOS', 'Đã thanh toán', '2025-12-07 03:45:52', NULL, NULL, NULL, 'Đã giao', '2025-11-23 14:22:52', '2025-12-07 03:45:52'),
(107, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, 'Tiền mặt', 'Đã thanh toán', NULL, NULL, NULL, NULL, 'Hủy đơn', '2025-12-07 03:46:14', '2025-12-09 14:10:07'),
(108, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 16:34:38', '2025-12-08 16:34:38'),
(109, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 16:34:41', '2025-12-08 16:34:41'),
(110, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 16:34:49', '2025-12-08 16:34:49'),
(111, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 16:34:53', '2025-12-08 16:34:53'),
(112, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 16:34:56', '2025-12-08 16:34:56'),
(113, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 16:35:00', '2025-12-08 16:35:00'),
(114, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, '', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 17:14:20', '2025-12-08 17:14:20'),
(115, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, '', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 17:14:24', '2025-12-08 17:14:24'),
(116, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, '', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 17:14:27', '2025-12-08 17:14:27'),
(117, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, '', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 17:14:30', '2025-12-08 17:14:30'),
(118, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, '', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 17:14:33', '2025-12-08 17:14:33'),
(119, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, '', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 17:14:36', '2025-12-08 17:14:36'),
(120, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, '', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 17:14:39', '2025-12-08 17:14:39'),
(121, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, '', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 17:15:54', '2025-12-08 17:15:54'),
(122, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, '', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 17:15:57', '2025-12-08 17:15:57'),
(123, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, '', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 17:16:00', '2025-12-08 17:16:00'),
(124, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, '', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 17:16:04', '2025-12-08 17:16:04'),
(125, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, '', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 17:19:12', '2025-12-08 17:19:12'),
(126, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, '', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 17:19:15', '2025-12-08 17:19:15'),
(127, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, '', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 17:19:18', '2025-12-08 17:19:18'),
(128, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, '', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 17:19:21', '2025-12-08 17:19:21'),
(129, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, '', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 17:19:25', '2025-12-08 17:19:25'),
(130, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-08 17:30:44', '2025-12-08 17:30:44'),
(131, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Đã giao', '2025-12-09 09:31:08', '2025-12-09 09:47:25'),
(132, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 185000, 'PayOS', 'Đã thanh toán', NULL, NULL, NULL, NULL, 'Đã giao', '2025-12-09 09:38:39', '2025-12-09 09:47:02'),
(133, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 155000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-09 10:01:15', '2025-12-09 10:01:15'),
(134, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 1550, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-09 10:10:44', '2025-12-09 10:10:44'),
(135, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 2500, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-09 13:21:51', '2025-12-09 13:21:51'),
(136, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 2500, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-09 13:22:00', '2025-12-09 13:22:00'),
(137, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 2500, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-09 13:23:34', '2025-12-09 13:23:34'),
(138, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 2500, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-09 13:26:35', '2025-12-09 13:26:35'),
(139, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 2500, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-09 13:29:15', '2025-12-09 13:29:15'),
(140, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 250000, 'PayOS', 'Chờ thanh toán', NULL, NULL, NULL, NULL, 'Chờ xác nhận', '2025-12-09 13:32:58', '2025-12-09 13:32:58'),
(141, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 2500, 'PayOS', 'Chờ thanh toán', NULL, '17652875804707', NULL, NULL, 'Chờ xác nhận', '2025-12-09 13:39:36', '2025-12-09 13:39:36'),
(142, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 2500, 'PayOS', 'Chờ thanh toán', NULL, '17652879477643', NULL, NULL, 'Chờ xác nhận', '2025-12-09 13:45:43', '2025-12-09 13:45:43'),
(143, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 2500, 'PayOS', 'Chờ thanh toán', NULL, '17652879518882', NULL, NULL, 'Hủy đơn', '2025-12-09 13:45:48', '2025-12-09 14:10:09'),
(144, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 4000, 'PayOS', 'Chờ thanh toán', NULL, '17652880719044', NULL, NULL, 'Đã giao', '2025-12-09 13:47:47', '2025-12-09 13:53:18'),
(145, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 4000, 'PayOS', 'Chờ thanh toán', NULL, '17652884262500', NULL, NULL, 'Đã giao', '2025-12-09 13:53:43', '2025-12-09 13:57:38'),
(146, 7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '', 4000, 'PayOS', 'Đã thanh toán', '2025-12-09 14:08:38', '17652886842539', NULL, NULL, 'Đã giao', '2025-12-09 13:58:01', '2025-12-09 14:09:11');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_products`
--

CREATE TABLE `order_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` double NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `order_products`
--

INSERT INTO `order_products` (`id`, `order_id`, `product_id`, `name`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Cà chua sạch (kg)', 2, 30000, '2025-05-20 05:16:51', '2025-05-20 05:16:51'),
(2, 2, 2, 'Cải thìa sạch', 3, 25000, '2025-05-11 03:31:00', '2025-05-11 03:31:00'),
(3, 3, 2, 'Cải thìa sạch', 2, 25000, '2025-05-21 12:23:00', '2025-05-21 12:23:00'),
(17, 17, 12, 'Trái cây tươi', 3, 135000, '2025-05-24 05:38:19', '2025-05-24 05:38:19'),
(46, 46, 14, 'Hồng đỏ Mỹ (trái)', 1, 95000, '2025-05-24 11:44:39', '2025-05-24 11:44:39'),
(66, 65, 10, 'Chanh dy (kg)', 1, 40000, '2025-05-25 05:09:43', '2025-05-25 05:09:43'),
(68, 67, 14, 'Hng  M (tri)', 1, 95000, '2025-05-25 05:45:52', '2025-05-25 05:45:52'),
(71, 70, 12, 'Tri cy ti', 1, 135000, '2025-05-25 05:59:30', '2025-05-25 05:59:30'),
(72, 70, 13, 'Kiwi ti', 1, 85000, '2025-05-25 05:59:30', '2025-05-25 05:59:30'),
(75, 73, 2, 'Ci tha sch', 1, 25000, '2025-05-25 06:05:46', '2025-05-25 06:05:46'),
(79, 77, 8, 'u H Lan (kg)', 1, 120000, '2025-05-25 11:31:31', '2025-05-25 11:31:31'),
(87, 85, 8, 'u H Lan (kg)', 1, 120000, '2025-05-25 12:53:14', '2025-05-25 12:53:14'),
(89, 87, 13, 'Kiwi ti', 1, 85000, '2025-05-25 13:27:15', '2025-05-25 13:27:15'),
(93, 91, 8, 'u H Lan (kg)', 1, 120000, '2025-05-25 14:18:56', '2025-05-25 14:18:56'),
(94, 91, 11, 'Nho M', 2, 100000, '2025-05-25 14:18:56', '2025-05-25 14:18:56'),
(95, 92, 14, 'Hng  M (tri)', 2, 95000, '2025-05-25 14:20:33', '2025-05-25 14:20:33'),
(96, 93, 11, 'Nho M', 1, 100000, '2025-05-25 14:45:22', '2025-05-25 14:45:22'),
(97, 94, 10, 'Chanh dy (kg)', 1, 40000, '2025-05-25 14:47:04', '2025-05-25 14:47:04'),
(98, 95, 8, 'u H Lan (kg)', 1, 120000, '2025-05-25 15:17:47', '2025-05-25 15:17:47'),
(99, 96, 8, 'u H Lan (kg)', 1, 120000, '2025-05-26 14:31:35', '2025-05-26 14:31:35'),
(100, 97, 13, 'Kiwi ti', 1, 85000, '2025-05-26 17:34:51', '2025-05-26 17:34:51'),
(101, 98, 2, 'Ci tha sch', 1, 25000, '2025-05-26 17:36:45', '2025-05-26 17:36:45'),
(102, 99, 3, 'C rt  Lt (kg)', 1, 28000, '2025-05-28 04:41:23', '2025-05-28 04:41:23'),
(103, 99, 2, 'Ci tha sch', 1, 25000, '2025-05-28 04:41:23', '2025-05-28 04:41:23'),
(104, 100, 10, 'Chanh dy (kg)', 1, 40000, '2025-05-30 14:53:54', '2025-05-30 14:53:54'),
(105, 101, 8, 'u H Lan (kg)', 1, 120000, '2025-06-02 08:28:08', '2025-06-02 08:28:08'),
(106, 102, 11, 'Nho M', 1, 100000, '2025-11-23 13:24:47', '2025-11-23 13:24:47'),
(107, 102, 13, 'Kiwi ti', 1, 85000, '2025-11-23 13:24:47', '2025-11-23 13:24:47'),
(108, 103, 11, 'Nho M', 1, 100000, '2025-11-23 14:22:43', '2025-11-23 14:22:43'),
(109, 104, 11, 'Nho M', 1, 100000, '2025-11-23 14:22:46', '2025-11-23 14:22:46'),
(110, 105, 11, 'Nho M', 1, 100000, '2025-11-23 14:22:49', '2025-11-23 14:22:49'),
(111, 106, 11, 'Nho M', 1, 100000, '2025-11-23 14:22:52', '2025-11-23 14:22:52'),
(112, 107, 11, 'Nho M', 1, 100000, '2025-12-07 03:46:14', '2025-12-07 03:46:14'),
(113, 107, 13, 'Kiwi ti', 1, 85000, '2025-12-07 03:46:14', '2025-12-07 03:46:14'),
(114, 108, 11, 'Nho M', 1, 100000, '2025-12-08 16:34:38', '2025-12-08 16:34:38'),
(115, 108, 13, 'Kiwi ti', 1, 85000, '2025-12-08 16:34:38', '2025-12-08 16:34:38'),
(116, 109, 11, 'Nho M', 1, 100000, '2025-12-08 16:34:41', '2025-12-08 16:34:41'),
(117, 109, 13, 'Kiwi ti', 1, 85000, '2025-12-08 16:34:41', '2025-12-08 16:34:41'),
(118, 110, 11, 'Nho M', 1, 100000, '2025-12-08 16:34:49', '2025-12-08 16:34:49'),
(119, 110, 13, 'Kiwi ti', 1, 85000, '2025-12-08 16:34:49', '2025-12-08 16:34:49'),
(120, 111, 11, 'Nho M', 1, 100000, '2025-12-08 16:34:53', '2025-12-08 16:34:53'),
(121, 111, 13, 'Kiwi ti', 1, 85000, '2025-12-08 16:34:53', '2025-12-08 16:34:53'),
(122, 112, 11, 'Nho M', 1, 100000, '2025-12-08 16:34:56', '2025-12-08 16:34:56'),
(123, 112, 13, 'Kiwi ti', 1, 85000, '2025-12-08 16:34:56', '2025-12-08 16:34:56'),
(124, 113, 11, 'Nho M', 1, 100000, '2025-12-08 16:35:00', '2025-12-08 16:35:00'),
(125, 113, 13, 'Kiwi ti', 1, 85000, '2025-12-08 16:35:00', '2025-12-08 16:35:00'),
(126, 114, 11, 'Nho M', 1, 100000, '2025-12-08 17:14:20', '2025-12-08 17:14:20'),
(127, 114, 13, 'Kiwi ti', 1, 85000, '2025-12-08 17:14:20', '2025-12-08 17:14:20'),
(128, 115, 11, 'Nho M', 1, 100000, '2025-12-08 17:14:24', '2025-12-08 17:14:24'),
(129, 115, 13, 'Kiwi ti', 1, 85000, '2025-12-08 17:14:24', '2025-12-08 17:14:24'),
(130, 116, 11, 'Nho M', 1, 100000, '2025-12-08 17:14:27', '2025-12-08 17:14:27'),
(131, 116, 13, 'Kiwi ti', 1, 85000, '2025-12-08 17:14:27', '2025-12-08 17:14:27'),
(132, 117, 11, 'Nho M', 1, 100000, '2025-12-08 17:14:30', '2025-12-08 17:14:30'),
(133, 117, 13, 'Kiwi ti', 1, 85000, '2025-12-08 17:14:30', '2025-12-08 17:14:30'),
(134, 118, 11, 'Nho M', 1, 100000, '2025-12-08 17:14:33', '2025-12-08 17:14:33'),
(135, 118, 13, 'Kiwi ti', 1, 85000, '2025-12-08 17:14:33', '2025-12-08 17:14:33'),
(136, 119, 11, 'Nho M', 1, 100000, '2025-12-08 17:14:36', '2025-12-08 17:14:36'),
(137, 119, 13, 'Kiwi ti', 1, 85000, '2025-12-08 17:14:36', '2025-12-08 17:14:36'),
(138, 120, 11, 'Nho M', 1, 100000, '2025-12-08 17:14:39', '2025-12-08 17:14:39'),
(139, 120, 13, 'Kiwi ti', 1, 85000, '2025-12-08 17:14:39', '2025-12-08 17:14:39'),
(140, 121, 11, 'Nho M', 1, 100000, '2025-12-08 17:15:54', '2025-12-08 17:15:54'),
(141, 121, 13, 'Kiwi ti', 1, 85000, '2025-12-08 17:15:54', '2025-12-08 17:15:54'),
(142, 122, 11, 'Nho M', 1, 100000, '2025-12-08 17:15:57', '2025-12-08 17:15:57'),
(143, 122, 13, 'Kiwi ti', 1, 85000, '2025-12-08 17:15:57', '2025-12-08 17:15:57'),
(144, 123, 11, 'Nho M', 1, 100000, '2025-12-08 17:16:00', '2025-12-08 17:16:00'),
(145, 123, 13, 'Kiwi ti', 1, 85000, '2025-12-08 17:16:00', '2025-12-08 17:16:00'),
(146, 124, 11, 'Nho M', 1, 100000, '2025-12-08 17:16:04', '2025-12-08 17:16:04'),
(147, 124, 13, 'Kiwi ti', 1, 85000, '2025-12-08 17:16:04', '2025-12-08 17:16:04'),
(148, 125, 11, 'Nho M', 1, 100000, '2025-12-08 17:19:12', '2025-12-08 17:19:12'),
(149, 125, 13, 'Kiwi ti', 1, 85000, '2025-12-08 17:19:12', '2025-12-08 17:19:12'),
(150, 126, 11, 'Nho M', 1, 100000, '2025-12-08 17:19:15', '2025-12-08 17:19:15'),
(151, 126, 13, 'Kiwi ti', 1, 85000, '2025-12-08 17:19:15', '2025-12-08 17:19:15'),
(152, 127, 11, 'Nho M', 1, 100000, '2025-12-08 17:19:18', '2025-12-08 17:19:18'),
(153, 127, 13, 'Kiwi ti', 1, 85000, '2025-12-08 17:19:18', '2025-12-08 17:19:18'),
(154, 128, 11, 'Nho M', 1, 100000, '2025-12-08 17:19:21', '2025-12-08 17:19:21'),
(155, 128, 13, 'Kiwi ti', 1, 85000, '2025-12-08 17:19:21', '2025-12-08 17:19:21'),
(156, 129, 11, 'Nho M', 1, 100000, '2025-12-08 17:19:25', '2025-12-08 17:19:25'),
(157, 129, 13, 'Kiwi ti', 1, 85000, '2025-12-08 17:19:25', '2025-12-08 17:19:25'),
(158, 130, 11, 'Nho M', 1, 100000, '2025-12-08 17:30:44', '2025-12-08 17:30:44'),
(159, 130, 13, 'Kiwi ti', 1, 85000, '2025-12-08 17:30:44', '2025-12-08 17:30:44'),
(160, 131, 11, 'Nho M', 1, 100000, '2025-12-09 09:31:08', '2025-12-09 09:31:08'),
(161, 131, 13, 'Kiwi ti', 1, 85000, '2025-12-09 09:31:08', '2025-12-09 09:31:08'),
(162, 132, 11, 'Nho M', 1, 100000, '2025-12-09 09:38:39', '2025-12-09 09:38:39'),
(163, 132, 13, 'Kiwi ti', 1, 85000, '2025-12-09 09:38:39', '2025-12-09 09:38:39'),
(164, 133, 2, 'Ci tha sch', 1, 25000, '2025-12-09 10:01:15', '2025-12-09 10:01:15'),
(165, 133, 1, 'C chua sch (kg)', 1, 30000, '2025-12-09 10:01:15', '2025-12-09 10:01:15'),
(166, 133, 11, 'Nho M', 1, 100000, '2025-12-09 10:01:15', '2025-12-09 10:01:15'),
(167, 134, 2, 'Ci tha sch', 1, 25000, '2025-12-09 10:10:44', '2025-12-09 10:10:44'),
(168, 134, 1, 'C chua sch (kg)', 1, 30000, '2025-12-09 10:10:44', '2025-12-09 10:10:44'),
(169, 134, 11, 'Nho M', 1, 100000, '2025-12-09 10:10:44', '2025-12-09 10:10:44'),
(170, 135, 2, 'Ci tha sch', 1, 25000, '2025-12-09 13:21:51', '2025-12-09 13:21:51'),
(171, 135, 1, 'C chua sch (kg)', 1, 30000, '2025-12-09 13:21:51', '2025-12-09 13:21:51'),
(172, 135, 11, 'Nho M', 1, 100000, '2025-12-09 13:21:51', '2025-12-09 13:21:51'),
(173, 135, 14, 'Hng  M (tri)', 1, 95000, '2025-12-09 13:21:51', '2025-12-09 13:21:51'),
(174, 136, 2, 'Ci tha sch', 1, 25000, '2025-12-09 13:22:00', '2025-12-09 13:22:00'),
(175, 136, 1, 'C chua sch (kg)', 1, 30000, '2025-12-09 13:22:00', '2025-12-09 13:22:00'),
(176, 136, 11, 'Nho M', 1, 100000, '2025-12-09 13:22:00', '2025-12-09 13:22:00'),
(177, 136, 14, 'Hng  M (tri)', 1, 95000, '2025-12-09 13:22:00', '2025-12-09 13:22:00'),
(178, 137, 2, 'Ci tha sch', 1, 25000, '2025-12-09 13:23:34', '2025-12-09 13:23:34'),
(179, 137, 1, 'C chua sch (kg)', 1, 30000, '2025-12-09 13:23:34', '2025-12-09 13:23:34'),
(180, 137, 11, 'Nho M', 1, 100000, '2025-12-09 13:23:34', '2025-12-09 13:23:34'),
(181, 137, 14, 'Hng  M (tri)', 1, 95000, '2025-12-09 13:23:34', '2025-12-09 13:23:34'),
(182, 138, 2, 'Ci tha sch', 1, 25000, '2025-12-09 13:26:35', '2025-12-09 13:26:35'),
(183, 138, 1, 'C chua sch (kg)', 1, 30000, '2025-12-09 13:26:35', '2025-12-09 13:26:35'),
(184, 138, 11, 'Nho M', 1, 100000, '2025-12-09 13:26:35', '2025-12-09 13:26:35'),
(185, 138, 14, 'Hng  M (tri)', 1, 95000, '2025-12-09 13:26:35', '2025-12-09 13:26:35'),
(186, 139, 2, 'Ci tha sch', 1, 25000, '2025-12-09 13:29:15', '2025-12-09 13:29:15'),
(187, 139, 1, 'C chua sch (kg)', 1, 30000, '2025-12-09 13:29:15', '2025-12-09 13:29:15'),
(188, 139, 11, 'Nho M', 1, 100000, '2025-12-09 13:29:15', '2025-12-09 13:29:15'),
(189, 139, 14, 'Hng  M (tri)', 1, 95000, '2025-12-09 13:29:15', '2025-12-09 13:29:15'),
(190, 140, 2, 'Ci tha sch', 1, 25000, '2025-12-09 13:32:58', '2025-12-09 13:32:58'),
(191, 140, 1, 'C chua sch (kg)', 1, 30000, '2025-12-09 13:32:58', '2025-12-09 13:32:58'),
(192, 140, 11, 'Nho M', 1, 100000, '2025-12-09 13:32:58', '2025-12-09 13:32:58'),
(193, 140, 14, 'Hng  M (tri)', 1, 95000, '2025-12-09 13:32:58', '2025-12-09 13:32:58'),
(194, 141, 2, 'Ci tha sch', 1, 25000, '2025-12-09 13:39:36', '2025-12-09 13:39:36'),
(195, 141, 1, 'C chua sch (kg)', 1, 30000, '2025-12-09 13:39:36', '2025-12-09 13:39:36'),
(196, 141, 11, 'Nho M', 1, 100000, '2025-12-09 13:39:36', '2025-12-09 13:39:36'),
(197, 141, 14, 'Hng  M (tri)', 1, 95000, '2025-12-09 13:39:36', '2025-12-09 13:39:36'),
(198, 142, 2, 'Ci tha sch', 1, 25000, '2025-12-09 13:45:43', '2025-12-09 13:45:43'),
(199, 142, 1, 'C chua sch (kg)', 1, 30000, '2025-12-09 13:45:43', '2025-12-09 13:45:43'),
(200, 142, 11, 'Nho M', 1, 100000, '2025-12-09 13:45:43', '2025-12-09 13:45:43'),
(201, 142, 14, 'Hng  M (tri)', 1, 95000, '2025-12-09 13:45:43', '2025-12-09 13:45:43'),
(202, 143, 2, 'Ci tha sch', 1, 25000, '2025-12-09 13:45:48', '2025-12-09 13:45:48'),
(203, 143, 1, 'C chua sch (kg)', 1, 30000, '2025-12-09 13:45:48', '2025-12-09 13:45:48'),
(204, 143, 11, 'Nho M', 1, 100000, '2025-12-09 13:45:48', '2025-12-09 13:45:48'),
(205, 143, 14, 'Hng  M (tri)', 1, 95000, '2025-12-09 13:45:48', '2025-12-09 13:45:48'),
(206, 144, 2, 'Ci tha sch', 7, 25000, '2025-12-09 13:47:47', '2025-12-09 13:47:47'),
(207, 144, 1, 'C chua sch (kg)', 1, 30000, '2025-12-09 13:47:47', '2025-12-09 13:47:47'),
(208, 144, 11, 'Nho M', 1, 100000, '2025-12-09 13:47:47', '2025-12-09 13:47:47'),
(209, 144, 14, 'Hng  M (tri)', 1, 95000, '2025-12-09 13:47:47', '2025-12-09 13:47:47'),
(210, 145, 2, 'Ci tha sch', 7, 25000, '2025-12-09 13:53:43', '2025-12-09 13:53:43'),
(211, 145, 1, 'C chua sch (kg)', 1, 30000, '2025-12-09 13:53:43', '2025-12-09 13:53:43'),
(212, 145, 11, 'Nho M', 1, 100000, '2025-12-09 13:53:43', '2025-12-09 13:53:43'),
(213, 145, 14, 'Hng  M (tri)', 1, 95000, '2025-12-09 13:53:43', '2025-12-09 13:53:43'),
(214, 146, 2, 'Ci tha sch', 7, 25000, '2025-12-09 13:58:01', '2025-12-09 13:58:01'),
(215, 146, 1, 'C chua sch (kg)', 1, 30000, '2025-12-09 13:58:01', '2025-12-09 13:58:01'),
(216, 146, 11, 'Nho M', 1, 100000, '2025-12-09 13:58:01', '2025-12-09 13:58:01'),
(217, 146, 14, 'Hng  M (tri)', 1, 95000, '2025-12-09 13:58:01', '2025-12-09 13:58:01');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `payment_transactions`
--

CREATE TABLE `payment_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` varchar(255) DEFAULT NULL COMMENT 'Mã giao dịch từ ngân hàng',
  `payment_method` enum('VietQR','Tiền mặt') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('pending','success','failed') NOT NULL DEFAULT 'pending',
  `bank_code` varchar(50) DEFAULT NULL COMMENT 'Mã ngân hàng (970422=MBBank)',
  `transaction_content` varchar(255) DEFAULT NULL COMMENT 'Nội dung CK',
  `transaction_date` timestamp NULL DEFAULT NULL COMMENT 'Thời gian GD từ ngân hàng',
  `raw_response` text DEFAULT NULL COMMENT 'Response JSON từ bank API',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `brand_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` double NOT NULL,
  `quantity` int(11) NOT NULL,
  `sold` int(11) NOT NULL DEFAULT 0,
  `description` longtext DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `brand_id`, `category_id`, `name`, `price`, `quantity`, `sold`, `description`, `is_featured`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'Cà chua sạch (kg)', 30000, 97, 4, 'Cà chua chín đỏ, trồng hữu cơ.', 1, '2025-04-09 17:00:00', '2025-12-09 14:08:43'),
(2, 1, 2, 'Cải thìa sạch', 25000, 87, 5, 'Rau cải thìa xanh mướt, không hóa chất.', 1, '2025-04-09 17:00:00', '2025-12-09 14:08:43'),
(3, 1, 2, 'Cà rốt Đà Lạt (kg)', 28000, 97, 5, 'Cà rốt tươi giòn, giàu vitamin A.', 1, '2025-04-09 17:00:00', '2025-05-28 04:42:44'),
(4, 1, 2, 'Cà tím sạch', 25000, 95, 0, 'Cà tím mềm, không thuốc trừ sâu.', 0, '2025-04-09 17:00:00', '2025-05-25 13:37:19'),
(5, 1, 2, 'Rau củ sạch hỗn hợp', 95000, 99, 0, 'Set rau củ trộn sẵn, tiện lợi.', 0, '2025-04-09 17:00:00', '2025-05-25 13:02:49'),
(6, 1, 2, 'Ớt chuông đỏ', 45000, 99, 0, 'Ớt chuông giòn ngọt, màu đẹp.', 1, '2025-04-09 17:00:00', '2025-05-24 16:17:30'),
(7, 1, 2, 'Chanh tươi', 50000, 100, 0, 'Chanh nhập khẩu, nhiều nước.', 0, '2025-04-09 17:00:00', '2025-05-14 14:40:19'),
(8, 1, 2, 'Đậu Hà Lan (kg)', 120000, 89, 0, 'Dâu đỏ tươi, vị ngọt mát.', 0, '2025-04-09 17:00:00', '2025-06-02 08:29:02'),
(9, 1, 2, 'Dưa leo Ấn Độ', 30000, 97, 0, 'Dưa leo giòn, mọng nước.', 0, '2025-04-09 17:00:00', '2025-05-25 05:58:29'),
(10, 1, 1, 'Chanh dây (kg)', 40000, 93, 0, 'Chanh dây chua nhẹ, thơm ngon.', 1, '2025-04-09 17:00:00', '2025-05-30 14:54:33'),
(11, 1, 1, 'Nho Mỹ', 100000, 79, 0, 'Nho Mỹ đỏ, không hạt, tươi ngọt.', 1, '2025-04-09 17:00:00', '2025-12-09 14:08:43'),
(12, 1, 1, 'Trái cây tươi', 135000, 94, 0, 'Hộp trái cây tổng hợp nhiều loại.', 0, '2025-04-09 17:00:00', '2025-05-25 06:00:08'),
(13, 1, 1, 'Kiwi tươi', 85000, 81, 0, 'Kiwi vị chua nhẹ, thơm dịu.', 1, '2025-04-09 17:00:00', '2025-12-09 09:51:46'),
(14, 1, 1, 'Hồng đỏ Mỹ (trái)', 95000, 91, 0, 'Hồng đỏ Mỹ ngọt, giòn.', 1, '2025-04-09 17:00:00', '2025-12-09 14:08:43'),
(15, 1, 1, 'Vải thiều loại to', 105000, 97, 0, 'Vải to, mọng nước, ngọt thanh.', 0, '2025-04-09 17:00:00', '2025-05-25 05:44:29');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `address`, `password`, `avatar`, `status`, `created_at`, `updated_at`, `reset_token`, `reset_expires`) VALUES
(1, 'Đặng Lê', 'dangle@example.com', '0123456789', 'TP Hồ Chí Minh\r\n', '$2y$10$Z2Z7YfXv5y5k5gY5h5j5k5u5i5o5P5Q5R5S5T5U5V5W5X5Y5Z5a5b5c5d5e5f5', NULL, 1, '2025-04-09 10:00:00', '2025-05-26 04:06:54', NULL, NULL),
(2, 'Phạm Bình An', 'phambinan@example.com', '0987654321', 'Hà Nội', '$2y$10$Z2Z7YfXv5y5k5gY5h5j5k5u5i5o5P5Q5R5S5T5U5V5W5X5Y5Z5a5b5c5d5e5f5', NULL, 1, '2025-04-09 10:00:00', '2025-05-14 07:40:19', NULL, NULL),
(3, 'Trần Văn C', 'tranvanc@example.com', '0912345678', 'Đà Nẵng', '$2y$10$Z2Z7YfXv5y5k5gY5h5j5k5u5i5o5P5Q5R5S5T5U5V5W5X5Y5Z5a5b5c5d5e5f5', NULL, 1, '2025-05-15 01:00:00', '2025-05-15 01:00:00', NULL, NULL),
(4, 'Nguyễn Thị D', 'nguyenthid@example.com', '0981234567', 'Cần Thơ', '$2y$10$Z2Z7YfXv5y5k5gY5h5j5k5u5i5o5P5Q5R5S5T5U5V5W5X5Y5Z5a5b5c5d5e5f5', NULL, 1, '2025-05-16 02:00:00', '2025-05-16 02:00:00', NULL, NULL),
(5, 'Tạ Thị Hòa', 'tahoa992004@gmail.com', '0385968589', 'Chua Boc', '$2y$10$Tp.dLBCYDxlc6/qhYUWcR.eWOozJ1l5MV9NQMew4xsoTJXdr7i.su', NULL, 1, '2025-05-23 03:12:03', '2025-06-02 04:48:40', '0d89d6dd0b92e3ef33261ba9f309c8aa90f86f190beff881ff2849695e9cc44f', '2025-06-02 12:48:40'),
(6, 'Nguyễn Văn B', 'admin@gmail.com', '0385968589', 'Chua Boc', '$2y$10$ZKKp5RiOLvspaw0SFjBsj.daOVt0RQ3L5mvqlAajqs7XhAjBXIl/.', NULL, 1, '2025-05-25 10:47:39', '2025-05-25 10:47:39', NULL, NULL),
(7, 'Lê Trần Trọng Đạt', 'letrantrongdat28@gmail.com', '0865124996', 'letrantrongdat28@gmail.com', '$2y$10$xItbdb3oLlQbHOdDZ9y13.CakrurAj2FRqLEIcriTPvOKxVB7g4gK', NULL, 1, '2025-11-23 13:24:11', '2025-11-23 13:24:11', NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vouchers`
--

CREATE TABLE `vouchers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `discount_percentage` float NOT NULL,
  `start_date` date NOT NULL,
  `expiry_date` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `vouchers`
--

INSERT INTO `vouchers` (`id`, `name`, `discount_percentage`, `start_date`, `expiry_date`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'VEG15', 15, '2025-05-10', '2025-05-20', 1, '2025-04-09 17:00:00', '2025-05-14 14:45:30'),
(3, 'SUMMER20', 20, '2025-06-01', '2025-06-30', 1, '2025-04-09 17:00:00', '2025-06-01 17:35:43'),
(4, 'TEST', 99, '2025-12-09', '2025-12-16', 1, '2025-12-09 10:06:32', '2025-12-09 10:06:54');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_payment_status` (`payment_status`),
  ADD KEY `idx_payment_combo` (`payment`,`payment_status`),
  ADD KEY `idx_payos_order_code` (`payos_order_code`);

--
-- Chỉ mục cho bảng `order_products`
--
ALTER TABLE `order_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `payment_transactions`
--
ALTER TABLE `payment_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_id` (`order_id`),
  ADD KEY `idx_transaction_id` (`transaction_id`),
  ADD KEY `idx_status` (`status`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `brand_id` (`brand_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `images`
--
ALTER TABLE `images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=147;

--
-- AUTO_INCREMENT cho bảng `order_products`
--
ALTER TABLE `order_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=218;

--
-- AUTO_INCREMENT cho bảng `payment_transactions`
--
ALTER TABLE `payment_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `images`
--
ALTER TABLE `images`
  ADD CONSTRAINT `images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `order_products`
--
ALTER TABLE `order_products`
  ADD CONSTRAINT `order_products_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_products_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `payment_transactions`
--
ALTER TABLE `payment_transactions`
  ADD CONSTRAINT `payment_transactions_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
