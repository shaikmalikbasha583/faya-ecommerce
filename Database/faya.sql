-- phpMyAdmin SQL Dump
-- version 4.7.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 19, 2019 at 03:45 PM
-- Server version: 10.1.28-MariaDB
-- PHP Version: 5.6.32

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `faya`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `admin_Name` varchar(30) NOT NULL,
  `admin_email_ID` varchar(30) NOT NULL,
  `admin_UserName` varchar(30) NOT NULL,
  `admin_PassWord` varchar(100) NOT NULL,
  `admin_Phone` bigint(20) NOT NULL,
  `admin_Gender` varchar(10) NOT NULL,
  `admin_ProfilePic` tinyblob NOT NULL,
  `admin_Address` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `admin_Name`, `admin_email_ID`, `admin_UserName`, `admin_PassWord`, `admin_Phone`, `admin_Gender`, `admin_ProfilePic`, `admin_Address`) VALUES
(1, 'Abdul Malik', 'admin@gmail.com', 'admin@gmail.com', '$2y$10$75FiqhEBBMw9zgUHliiK/u0w/vKojb23PyGPMr1AdAiHQSPgydmZe', 9010014160, 'Male', 0xffd8ffe000104a46494600010200006400640000ffec00114475636b7900010004000000640000ffee000e41646f62650064c000000001ffdb008400010101010101010101010101010101010101010101010101010101010101010101010101010101010101010202020202020202020202030303030303030303030101010101010102010102020201020203030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303ffc0001108004b004b03011100021101031101ffc400bf0000020202020300000000000000000000090a0708060b0405000203010001040301010000000000000000, '');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `item_id` int(11) NOT NULL,
  `item_Name` varchar(30) NOT NULL,
  `sub_cat_id` int(30) NOT NULL,
  `item_price` decimal(10,2) NOT NULL,
  `item_min_quantity` int(20) NOT NULL,
  `item_total_amount` decimal(10,2) NOT NULL,
  `item_stock` tinyint(4) DEFAULT NULL,
  `item_img_one` text NOT NULL,
  `item_img_two` text NOT NULL,
  `item_img_three` text NOT NULL,
  `Description` text NOT NULL,
  `Specification` text NOT NULL,
  `agent_id` int(30) NOT NULL,
  `agent_name` varchar(20) NOT NULL,
  `agent_email` varchar(30) NOT NULL,
  `agent_shop` varchar(30) NOT NULL,
  `agent_shop_address` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`item_id`, `item_Name`, `sub_cat_id`, `item_price`, `item_min_quantity`, `item_total_amount`, `item_stock`, `item_img_one`, `item_img_two`, `item_img_three`, `Description`, `Specification`, `agent_id`, `agent_name`, `agent_email`, `agent_shop`, `agent_shop_address`) VALUES
(1, 'Books', 0, '230.00', 3, '0.00', 1, 'uploaded_items/shaikmalikbasha1998@gmail.com/842efe847039f0f979d17167a42f1acd.jpg', 'uploaded_items/shaikmalikbasha1998@gmail.com/f1461909ac11780acf665caf329c10b9.jpg', 'uploaded_items/shaikmalikbasha1998@gmail.com/26fcf9e127023b55bc1dab3feacf45a8.jpg', '', '', 2, 'Shaik Malik Basha', 'shaikmalikbasha1998@gmail.com', 'ABC', 'Nannur'),
(2, 'Kurta', 0, '100.00', 3, '0.00', 1, 'uploaded_items/shaikmalikbasha1998@gmail.com/b4d168b48157c623fbd095b4a565b5bb.jpg', 'uploaded_items/shaikmalikbasha1998@gmail.com/9bc804e36dfda950c21b6022e67863ef.jpg', 'uploaded_items/shaikmalikbasha1998@gmail.com/53a738beb939fde01527390d0111a747.jpg', '', '', 2, 'Shaik Malik Basha', 'shaikmalikbasha1998@gmail.com', 'ABC', 'Nannur'),
(3, 'Jeans', 0, '120.00', 4, '0.00', 1, 'uploaded_items/shaikmalikbasha1998@gmail.com/780965ae22ea6aee11935f3fb73da841.jpg', 'uploaded_items/shaikmalikbasha1998@gmail.com/55298ec38b13c613ce8ffe0f1d928ed2.jpg', 'uploaded_items/shaikmalikbasha1998@gmail.com/67e235e7f2fa8800d8375409b566e6b6.jpg', '', '', 2, 'Shaik Malik Basha', 'shaikmalikbasha1998@gmail.com', 'ABC', 'Nannur'),
(4, 'Jeans', 0, '120.00', 4, '0.00', 1, 'uploaded_items/shaikmalikbasha1998@gmail.com/6e69ebbfad976d4637bb4b39de261bf7.jpg', 'uploaded_items/shaikmalikbasha1998@gmail.com/1730f69e6f66d5f0c741799e82351f81.jpg', 'uploaded_items/shaikmalikbasha1998@gmail.com/df2a3e9e504593d5b2dc0c84d1c0cf02.jpg', '', '', 2, 'Shaik Malik Basha', 'shaikmalikbasha1998@gmail.com', 'ABC', 'Nannur'),
(5, 'Drawer', 22, '30.00', 10, '0.00', 1, 'uploaded_items/shaikmalikbasha1998@gmail.com/4184dfd001b86c06f7f048b37a1aef50.jpg', 'uploaded_items/shaikmalikbasha1998@gmail.com/4dbf24aefdccf24bd66404a1e29b870d.jpg', 'uploaded_items/shaikmalikbasha1998@gmail.com/fe5e746f078fb13928d9558651397be2.jpg', 'Blue Color, Flexible to All', 'Fabric - Cotton, Good and Free to wear', 2, 'Shaik Malik Basha', 'shaikmalikbasha1998@gmail.com', 'ABC', 'Nannur'),
(6, 'Books', 25, '90.00', 2, '180.00', 1, 'uploaded_items/shaikmalikbasha1998@gmail.com/55b815e096cacb06e3e556d22e8d106c.jpg', 'uploaded_items/shaikmalikbasha1998@gmail.com/2f4059dbdef515f7ddf25d1888ec1704.jpg', 'uploaded_items/shaikmalikbasha1998@gmail.com/3b93d91c6ca4990fffd61e37d9235acb.jpg', 'good book ,Sample code, Nice Project', 'Whitye papers , Some extra Code', 2, 'Shaik Malik Basha', 'shaikmalikbasha1998@gmail.com', 'ABC', 'Nannur'),
(9, 'Drawer', 22, '18.00', 20, '360.00', 1, 'uploaded_items/aluddin@gmail.com/0e8b25d538721f754c135daf02eb8a64.jpg', 'uploaded_items/aluddin@gmail.com/ae9f22c1a98cf769e89facdc1cd7dec9.jpg', 'uploaded_items/aluddin@gmail.com/3ad238e605b85c8663802847e45dac99.jpg', 'I am New to this site<br>New App<br> Nie to see this<br> HAppy Shopping', 'I am New to this site<br>New App<br> Nie to see this<br> HAppy Shopping', 6, 'Alauddin', 'aluddin@gmail.com', 'Third Test', 'India'),
(10, 'Samsung', 31, '7000.00', 2, '14000.00', 1, 'uploaded_items/aluddin@gmail.com/bf34e4c28fa03210f476777d37953134.jpg', 'uploaded_items/aluddin@gmail.com/2c6013eae59ce171ddbcdb7a0a0becef.jpg', 'uploaded_items/aluddin@gmail.com/718d59ade166b11b3ec4ef5c4e6abfe6.jpg', 'Smart Phone, Black color, High Quality', '4GB Ram, 16 GB ROM, great display', 6, 'Alauddin', 'aluddin@gmail.com', 'Third Test', 'India'),
(11, 'Table', 21, '123.00', 3, '369.00', 1, 'uploaded_items/shaikmalikbasha1998@gmail.com/7cab59661cfaa9701dba0ee2d13eb25f.jpg', 'uploaded_items/shaikmalikbasha1998@gmail.com/c9cd5d2b279e1d9f873b368939017009.jpg', 'uploaded_items/shaikmalikbasha1998@gmail.com/75f8f7a9ced8da0635e455405200f2e8.jpg', ' his;uouykd gvu', 's uidyiywpf9w7', 2, 'Shaik Malik Basha', 'shaikmalikbasha1998@gmail.com', 'ABC', 'Nannur');

-- --------------------------------------------------------

--
-- Table structure for table `main_categories`
--

CREATE TABLE `main_categories` (
  `main_cat_id` int(11) NOT NULL,
  `main_cat_Name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `main_categories`
--

INSERT INTO `main_categories` (`main_cat_id`, `main_cat_Name`) VALUES
(29, 'IT & Computers'),
(30, 'Men\'s Garments'),
(31, 'Women\'s Ethnic'),
(32, 'Women\'s Western'),
(33, 'Kid\'s Garments'),
(35, 'Home Furnishing'),
(36, 'Inner Wear'),
(37, 'Fashion Accessories'),
(38, 'Home & Kitchen'),
(39, 'Stationary & Office'),
(40, 'Foot Wear'),
(42, 'Mobiles'),
(43, 'Fabric'),
(44, 'Toys & Baby Care'),
(45, 'IT Accessories');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `end_user_id` int(10) NOT NULL,
  `end_user_name` varchar(20) NOT NULL,
  `end_user_email` varchar(30) NOT NULL,
  `end_user_address` text NOT NULL,
  `end_user_mobile` bigint(10) NOT NULL,
  `end_user_cart_status` tinyint(4) DEFAULT NULL,
  `product_id` int(10) NOT NULL,
  `product_name` varchar(20) NOT NULL,
  `product_icon` text NOT NULL,
  `product_price` decimal(10,0) NOT NULL,
  `product_min_quantity` int(10) NOT NULL,
  `agent_id` int(10) NOT NULL,
  `agent_name` varchar(20) NOT NULL,
  `agent_mobile` bigint(10) NOT NULL,
  `agent_address` text NOT NULL,
  `order_status` tinyint(4) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `delivered_date` datetime NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `end_user_id`, `end_user_name`, `end_user_email`, `end_user_address`, `end_user_mobile`, `end_user_cart_status`, `product_id`, `product_name`, `product_icon`, `product_price`, `product_min_quantity`, `agent_id`, `agent_name`, `agent_mobile`, `agent_address`, `order_status`, `order_date`, `delivered_date`) VALUES
(1, 1, 'SHAIK MALIK BASHA', 'shaikmalikbasha1998@gmail.com', '', 9010014160, 1, 9, 'Drawer', 'uploaded_items/aluddin@gmail.com/bf34e4c28fa03210f476777d37953134.jpg', '18', 20, 6, 'Alauddin', 0, 'India', NULL, '2019-06-15 18:22:00', '0000-00-00 00:00:00'),
(2, 1, 'SHAIK MALIK BASHA', 'shaikmalikbasha1998@gmail.com', 'I am Malik', 9010014160, 1, 9, 'Drawer', 'uploaded_items/aluddin@gmail.com/bf34e4c28fa03210f476777d37953134.jpg', '18', 20, 6, 'Alauddin', 1234567890, 'India', NULL, '2019-06-19 06:02:35', '0000-00-00 00:00:00'),
(3, 1, 'SHAIK MALIK BASHA', 'shaikmalikbasha1998@gmail.com', '', 9010014160, 0, 10, 'Samsung', 'uploaded_items/aluddin@gmail.com/bf34e4c28fa03210f476777d37953134.jpg', '7000', 2, 6, 'Alauddin', 1234567890, 'India', NULL, '2019-06-17 06:25:04', '0000-00-00 00:00:00'),
(4, 1, 'SHAIK MALIK BASHA', 'shaikmalikbasha1998@gmail.com', '', 9010014160, 1, 9, 'Drawer', 'uploaded_items/aluddin@gmail.com/0e8b25d538721f754c135daf02eb8a64.jpg', '18', 20, 6, 'Alauddin', 1234567890, 'India', NULL, '2019-06-17 06:24:48', '0000-00-00 00:00:00'),
(5, 1, 'SHAIK MALIK BASHA', 'shaikmalikbasha1998@gmail.com', '', 9010014160, 1, 11, 'Table', 'uploaded_items/shaikmalikbasha1998@gmail.com/7cab59661cfaa9701dba0ee2d13eb25f.jpg', '123', 3, 2, 'Shaik Malik Basha', 1234567890, 'Nannur', NULL, '2019-06-19 06:33:22', '0000-00-00 00:00:00'),
(6, 2, 'Abdul malik', 'abc@gmail.com', 'I am Final Address...						  \n						  ', 1234567890, 1, 11, 'Table', 'uploaded_items/shaikmalikbasha1998@gmail.com/7cab59661cfaa9701dba0ee2d13eb25f.jpg', '123', 3, 2, 'Shaik Malik Basha', 1234567890, 'Nannur', 1, '2019-06-19 12:31:35', '0000-00-00 00:00:00'),
(11, 2, 'Abdul malik', 'abc@gmail.com', 'I am Final Address...						  \n						  ', 1234567890, 1, 10, 'Samsung', 'uploaded_items/aluddin@gmail.com/bf34e4c28fa03210f476777d37953134.jpg', '7000', 2, 6, 'Alauddin', 1234567890, 'India', 1, '2019-06-19 12:31:35', '0000-00-00 00:00:00'),
(12, 2, 'Abdul malik', 'abc@gmail.com', 'I am Final Address...						  \n						  ', 1234567890, 1, 10, 'Samsung', 'uploaded_items/aluddin@gmail.com/bf34e4c28fa03210f476777d37953134.jpg', '7000', 2, 6, 'Alauddin', 1234567890, 'India', 1, '2019-06-19 12:31:35', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `producer`
--

CREATE TABLE `producer` (
  `agent_id` int(11) NOT NULL,
  `agent_name` varchar(30) NOT NULL,
  `agent_email` varchar(30) NOT NULL,
  `agent_username` varchar(30) NOT NULL,
  `agent_password` varchar(30) NOT NULL,
  `agent_mobile` bigint(30) NOT NULL,
  `agent_shop_name` varchar(50) NOT NULL,
  `agent_address` text NOT NULL,
  `agent_status` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `producer`
--

INSERT INTO `producer` (`agent_id`, `agent_name`, `agent_email`, `agent_username`, `agent_password`, `agent_mobile`, `agent_shop_name`, `agent_address`, `agent_status`) VALUES
(2, 'Shaik Malik Basha', 'shaikmalikbasha1998@gmail.com', 'shaikmalikbasha1998@gmail.com', 'shaikmalikbasha1998@gmail.com', 9010014160, 'ABC', 'Nannur', 1),
(3, 'shaikmalikbasha1998@gmail.com', 'shaikmalikbasha1998@gmail.com', 'shaikmalikbasha1998@gmail.com', 'shaikmalikbasha1998@gmail.com', 9010014160, 'Checking NULL Value', 'NANNUR, Nannur, Nannur\r\nNannur', NULL),
(4, '', '', '', '', 0, '', '', 0),
(5, 'Sathish', 'sathish@gmail.com', 'sathish@gmail.com', 'sathish@gmail.com', 90093230923, 'Sathish', 'Kurnool', 1),
(6, 'Alauddin', 'aluddin@gmail.com', 'aluddin@gmail.com', 'aluddin@gmail.com', 8886114113, 'Third Test', 'India', 1);

-- --------------------------------------------------------

--
-- Table structure for table `sub_categories`
--

CREATE TABLE `sub_categories` (
  `id` int(11) NOT NULL,
  `Sub_Cat_Name` varchar(30) NOT NULL,
  `Main_Cat_Name` varchar(30) NOT NULL,
  `Sub_Cat_Path` text NOT NULL,
  `main_cat_id` bigint(20) NOT NULL,
  `min_price` double NOT NULL,
  `max_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sub_categories`
--

INSERT INTO `sub_categories` (`id`, `Sub_Cat_Name`, `Main_Cat_Name`, `Sub_Cat_Path`, `main_cat_id`, `min_price`, `max_price`) VALUES
(16, 'Kurta', 'Women\'s Ethnic', 'sub_cat_avatar/58ea66374b3faa6082d480f1214c2ad2.jpg', 31, 0, '400.00'),
(17, 'CPU', 'IT & Computers', 'sub_cat_avatar/09ee0d0176bfd7a94b7cb9a926ab74cc.jpg', 29, 0, '1000.00'),
(18, 'T-Shirt', 'Men\'s Garments', 'sub_cat_avatar/0243242e59fbaabc4d27962c7bf26a1d.jpg', 30, 0, '500.00'),
(19, 'Top', 'Women\'s Western', 'sub_cat_avatar/5726daf2c9ee0f955eca58291c26d2f3.jpg', 32, 0, '0.00'),
(20, 'Night Wear', 'Kid\'s Garments', 'sub_cat_avatar/e0afd7d95fb431e6cdc5a35e2a800726.jpg', 33, 0, '0.00'),
(21, 'Table', 'Home Furnishing', 'sub_cat_avatar/f0a1a529f475b1900279e9217e38f45d.jpg', 35, 0, '0.00'),
(22, 'Drawer', 'Inner Wear', 'sub_cat_avatar/fd82bcc747197ebb3ecdf6d87e0d86b3.jpg', 36, 0, '200.00'),
(23, 'Bangles', 'Fashion Accessories', 'sub_cat_avatar/525b8410cc8612283c9ecaf9a319f8ed.jpg', 37, 0, '0.00'),
(24, 'Pan', 'Home & Kitchen', 'sub_cat_avatar/f50d8aa7aa4204ac97b2ef3ed37476f6.jpg', 38, 0, '0.00'),
(25, 'Books', 'Stationary & Office', 'sub_cat_avatar/882132e4d6bca5186438b69d496890d3.jpg', 39, 0, '400.00'),
(26, 'Shoes', 'Foot Wear', 'sub_cat_avatar/26fd45817c0a0bb1e951d17fa7df947c.jpg', 40, 0, '0.00'),
(27, 'Some Cloth', 'Fabric', 'sub_cat_avatar/2194506fc6ef7a2048f03a0f4ee7c641.jpg', 43, 0, '0.00'),
(28, 'Doll', 'Toys & Baby Care', 'sub_cat_avatar/812bfa6d29aa3c52e84258e9c2ab3d59.jpg', 44, 0, '0.00'),
(29, 'Jeans', 'Men\'s Garments', 'sub_cat_avatar/c53c2b3941332844173d3f3670297f16.jpg', 30, 0, '0.00'),
(30, 'Lower', 'Men\'s Garments', 'sub_cat_avatar/e83ca0372ed87246d0de7aaba7ca05cc.jpg', 30, 20, '150.00'),
(31, 'Samsung', 'Mobiles', 'sub_cat_avatar/cef5524641d35342a138832d05ffe4e9.jpg', 42, 500, '10000.00');

-- --------------------------------------------------------

--
-- Table structure for table `user_details`
--

CREATE TABLE `user_details` (
  `user_id` int(11) NOT NULL,
  `user_full_name` varchar(30) NOT NULL,
  `user_email_id` varchar(30) NOT NULL,
  `user_mobile` bigint(10) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `user_address` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user_details`
--

INSERT INTO `user_details` (`user_id`, `user_full_name`, `user_email_id`, `user_mobile`, `user_password`, `user_address`) VALUES
(1, 'SHAIK MALIK BASHA', 'shaikmalikbasha1998@gmail.com', 9010014160, '$2y$10$S5HY01fOkDZDEBDHkQ6QxOAkN5ORj3lvoP6BnxQcSWTJ8a8NPMZo.', ''),
(2, 'Abdul malik', 'abc@gmail.com', 1234567890, '$2y$10$nsGC/Q.WeKIWrIzNvDLQfu94XmBXmDm1vGRWKeZtFoJaLWW3D92si', 'Kurnool Address							  ');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `main_categories`
--
ALTER TABLE `main_categories`
  ADD PRIMARY KEY (`main_cat_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `producer`
--
ALTER TABLE `producer`
  ADD PRIMARY KEY (`agent_id`);

--
-- Indexes for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_details`
--
ALTER TABLE `user_details`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `main_categories`
--
ALTER TABLE `main_categories`
  MODIFY `main_cat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `producer`
--
ALTER TABLE `producer`
  MODIFY `agent_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `sub_categories`
--
ALTER TABLE `sub_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `user_details`
--
ALTER TABLE `user_details`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
