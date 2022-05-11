-- phpMyAdmin SQL Dump
-- version 4.9.7
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 08, 2022 at 09:47 PM
-- Server version: 5.7.38
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `extensio_agri-services`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_data`
--

CREATE TABLE `admin_data` (
  `admId` int(11) NOT NULL,
  `admName` varchar(191) DEFAULT NULL,
  `admEmail` varchar(191) DEFAULT NULL,
  `admPass` varchar(191) DEFAULT NULL,
  `admProfile` varchar(191) DEFAULT NULL,
  `admMobile` bigint(20) DEFAULT NULL,
  `shope_no` int(11) DEFAULT NULL,
  `street_name` varchar(100) DEFAULT NULL,
  `area_name` varchar(100) DEFAULT NULL,
  `city_name` varchar(100) DEFAULT NULL,
  `pin_code` int(11) DEFAULT NULL,
  `state_name` varchar(100) DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin_data`
--

INSERT INTO `admin_data` (`admId`, `admName`, `admEmail`, `admPass`, `admProfile`, `admMobile`, `shope_no`, `street_name`, `area_name`, `city_name`, `pin_code`, `state_name`, `createdAt`, `updatedAt`) VALUES
(1, 'Agri Admin', 'admin@admin.com', '21232f297a57a5a743894a0e4a801fc3', 'uploads/img/admin/ADM-1649573839-0.jpg', 7588123306, 103, 'testing', 'KK Road', 'Bhandara', 441904, 'M.S.', '2021-11-06 07:59:51', '2022-05-01 21:17:26');

-- --------------------------------------------------------

--
-- Table structure for table `adressbook`
--

CREATE TABLE `adressbook` (
  `aId` int(11) NOT NULL,
  `aName` varchar(100) DEFAULT NULL,
  `aMobile` bigint(15) DEFAULT NULL,
  `aColony` varchar(100) DEFAULT NULL,
  `aArea` varchar(100) DEFAULT NULL,
  `aLandmark` varchar(100) DEFAULT NULL,
  `aCity` varchar(50) DEFAULT NULL,
  `aPincode` bigint(11) DEFAULT NULL,
  `aState` varchar(100) DEFAULT NULL,
  `aType` varchar(100) DEFAULT NULL,
  `usrId` int(11) DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `adressbook`
--

INSERT INTO `adressbook` (`aId`, `aName`, `aMobile`, `aColony`, `aArea`, `aLandmark`, `aCity`, `aPincode`, `aState`, `aType`, `usrId`, `createdAt`, `updatedAt`) VALUES
(1, 'Waman Sakore', 8208613396, 'Mira Colony', 'Sukrvari', 'Balaji Temple', 'Bhandara', 441904, 'Maharashtra', 'home', 1, '2022-04-10 13:12:27', NULL),
(2, 'Ritesh Jangir', 7588123306, 'Bank Colony', 'Sahakar Nagar', 'Balaji Temple', 'Bhandara', 441904, 'Maharashtra', 'home', 1, '2022-04-30 12:34:29', '2022-05-03 00:39:06'),
(3, 'Bhumika Ruikar', 8530271378, 'Mahendra colony', 'VMV back side', 'Line no. 2', 'Amravati', 444604, 'Maharashtra', 'home', 2, '2022-05-01 22:21:37', NULL),
(4, 'Amrapali Raju Vaidya', 9527927365, 'mahada', 'ram nagar', 'xyz', 'Wardha', 442001, 'Maharashtra', 'home', 3, '2022-05-02 21:00:04', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `banner`
--

CREATE TABLE `banner` (
  `bnrId` int(11) NOT NULL,
  `bnrBigH` varchar(255) DEFAULT NULL,
  `bnrSmlH` varchar(255) DEFAULT NULL,
  `bnrImgUrl` varchar(255) DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `banner`
--

INSERT INTO `banner` (`bnrId`, `bnrBigH`, `bnrSmlH`, `bnrImgUrl`, `createdAt`, `updatedAt`) VALUES
(1, 'BIG SAVE One', 'Get flat 10% Cashback', 'uploads/img/banners/BNR-1638264978-0.jpg', '2021-11-30 14:59:09', '2022-03-24 17:59:47'),
(3, 'BIG DEAL', 'Get Best Offer Upto 20%', 'uploads/img/banners/BNR-1638264940-0.jpg', '2021-11-30 15:01:12', '2021-11-30 15:05:40'),
(4, 'TODAY DISCOUNT', 'Get Now 80% Discount', 'uploads/img/banners/BNR-1638264891-0.jpg', '2021-11-30 15:01:41', '2022-03-21 16:54:02');

-- --------------------------------------------------------

--
-- Table structure for table `brand`
--

CREATE TABLE `brand` (
  `brdId` int(11) NOT NULL,
  `brdName` varchar(100) DEFAULT NULL,
  `brdLogoUrl` longtext,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `brand`
--

INSERT INTO `brand` (`brdId`, `brdName`, `brdLogoUrl`, `createdAt`, `updatedAt`) VALUES
(5, 'Namdhari', 'uploads/img/brands/BRD-1638262388-0.png', '2021-11-30 11:30:55', '2021-11-30 14:23:08'),
(6, 'Tata-Rallis', 'uploads/img/brands/BRD-1638261918-0.png', '2021-11-30 13:41:19', '2021-11-30 14:15:18'),
(7, 'East-West', 'uploads/img/brands/BRD-1638261941-0.png', '2021-11-30 13:41:50', '2021-11-30 14:15:41'),
(8, 'PI', 'uploads/img/brands/BRD-1638261954-0.png', '2021-11-30 13:43:36', '2021-11-30 14:15:54'),
(9, 'Mahyco', 'uploads/img/brands/BRD-1638260047-0.png', '2021-11-30 13:44:07', NULL),
(10, 'UPL', 'uploads/img/brands/BRD-1638260063-0.png', '2021-11-30 13:44:22', NULL),
(11, 'Pioneer', 'uploads/img/brands/BRD-1638260083-0.png', '2021-11-30 13:44:43', NULL),
(12, 'Tapas', 'uploads/img/brands/BRD-1638262063-0.png', '2021-11-30 13:45:02', '2021-11-30 14:32:05'),
(13, 'VNR', 'uploads/img/brands/BRD-1638260229-0.png', '2021-11-30 13:47:09', NULL),
(14, 'Known-You', 'uploads/img/brands/BRD-1638261976-0.png', '2021-11-30 13:52:07', '2021-11-30 14:16:16'),
(15, 'Indo-American', 'uploads/img/brands/BRD-1638260644-0.png', '2021-11-30 13:54:03', NULL),
(18, 'Seminis', 'uploads/img/brands/BRD-1638262406-0.png', '2021-11-30 14:23:25', NULL),
(19, 'Shamrock-Overseas', 'uploads/img/brands/BRD-1638262652-0.png', '2021-11-30 14:27:31', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cartId` int(11) NOT NULL,
  `usrId` int(11) DEFAULT NULL,
  `proId` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `catId` int(11) NOT NULL,
  `catTitle` varchar(100) DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`catId`, `catTitle`, `createdAt`, `updatedAt`) VALUES
(1, 'Seeds', '2021-11-12 18:54:32', '2021-11-24 19:35:08'),
(2, 'Crop Nutritions', '2021-11-12 18:57:28', '2021-11-13 14:08:11');

-- --------------------------------------------------------

--
-- Table structure for table `message_box`
--

CREATE TABLE `message_box` (
  `msgId` varchar(100) NOT NULL,
  `sendFrom` bigint(20) DEFAULT NULL,
  `sendTo` bigint(20) DEFAULT NULL,
  `msgBody` varchar(2000) DEFAULT NULL,
  `sentAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `message_box`
--

INSERT INTO `message_box` (`msgId`, `sendFrom`, `sendTo`, `msgBody`, `sentAt`) VALUES
('B71651405874', 1, 11651325169, 'are you?', '2022-05-01 17:21:14'),
('D11651412245', 1651324671, 1, 'Hey', '2022-05-01 19:07:24'),
('D71651518312', 1, 11651325169, 'Where are you', '2022-05-03 00:35:12'),
('G01651404671', 11651325169, 1, 'Where are you ?', '2022-05-01 17:01:11'),
('G51651411115', 11651325169, 1, 'Hey bro', '2022-05-01 18:48:34'),
('G81651414018', 1, 1651324671, 'hi', '2022-05-01 19:36:58'),
('H11651570007', 1, 1651324671, 'jkh', '2022-05-03 14:56:47'),
('J21651518425', 1, 11651325169, 'Ffhnncxxh', '2022-05-03 00:37:05'),
('J51651518406', 1, 11651325169, 'Ggjhcjmcccg', '2022-05-03 00:36:46'),
('J61651407174', 1, 1651324671, 'Yes', '2022-05-01 17:42:54'),
('J91651407196', 1, 11651325169, 'Okay then', '2022-05-01 17:43:15'),
('K11651518391', 1, 11651325169, 'Work', '2022-05-03 00:36:31'),
('N21651407256', 11651325169, 1, 'good', '2022-05-01 17:44:15'),
('N61651411446', 11651325169, 1, 'Hey bro', '2022-05-01 18:54:06'),
('N71651405765', 1, 11651325169, 'Yes', '2022-05-01 17:19:24'),
('O01651404661', 11651325169, 1, 'Hi', '2022-05-01 17:01:01'),
('O51651518415', 1, 11651325169, 'Gfxjhcx', '2022-05-03 00:36:55'),
('P11651405917', 11651325169, 1, 'Yes', '2022-05-01 17:21:57'),
('P11651420244', 1, 1651324671, 'Hey', '2022-05-01 21:20:43'),
('P81651407213', 1, 1651324671, 'Good', '2022-05-01 17:43:33'),
('Q81651411577', 11651325169, 1, 'fff', '2022-05-01 18:56:17'),
('R91651518814', 1, 1651324671, 'Kya bhai', '2022-05-03 00:43:34'),
('V11651404686', 11651325169, 1, 'available ?', '2022-05-01 17:01:26'),
('V11651405248', 1651324671, 1, 'Hi Ritesh', '2022-05-01 17:10:47'),
('W71651518378', 1, 11651325169, 'Hey', '2022-05-03 00:36:18'),
('X81651518400', 1, 11651325169, 'Vhnnfcc', '2022-05-03 00:36:39'),
('Y21651414801', 1, 11651325169, 'Hi', '2022-05-01 19:50:01');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `ordId` int(11) NOT NULL,
  `usrId` int(11) DEFAULT NULL,
  `invoiceNo` varchar(50) DEFAULT NULL,
  `proId` int(11) DEFAULT NULL,
  `aId` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `amount` double DEFAULT NULL,
  `payType` varchar(100) DEFAULT NULL,
  `ordStatus` varchar(200) DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`ordId`, `usrId`, `invoiceNo`, `proId`, `aId`, `qty`, `amount`, `payType`, `ordStatus`, `createdAt`, `updatedAt`) VALUES
(1, 2, 'QK23531651302278', 6, 2, 2, 5360, 'COD', 'Placed', '2022-04-30 12:34:38', NULL),
(2, 2, 'QK23531651302278', 8, 2, 1, 4500, 'COD', 'Placed', '2022-04-30 12:34:38', NULL),
(3, 2, 'GS28011651423908', 6, 3, 1, 2680, 'COD', 'Placed', '2022-05-01 22:21:47', NULL),
(4, 1, 'EM110801651462523', 3, 1, 1, 480, 'COD', 'Cancelled', '2022-05-02 09:05:22', NULL),
(5, 1, 'EM110801651462523', 6, 1, 1, 2680, 'COD', 'Cancelled', '2022-05-02 09:05:22', NULL),
(6, 1, 'NI18671651463636', 7, 1, 1, 995, 'COD', 'Placed', '2022-05-02 09:23:56', NULL),
(7, 1, 'NI18671651463636', 8, 1, 1, 4500, 'COD', 'Placed', '2022-05-02 09:23:56', NULL),
(8, 3, 'QN33691651505437', 3, 4, 1, 480, 'COD', 'Placed', '2022-05-02 21:00:37', NULL),
(9, 3, 'QN33691651505437', 5, 4, 1, 350, 'COD', 'Placed', '2022-05-02 21:00:37', NULL),
(10, 3, 'QN33691651505437', 6, 4, 1, 2680, 'COD', 'Placed', '2022-05-02 21:00:37', NULL),
(11, 1, 'MI19851651570059', 7, 1, 1, 995, 'COD', 'Placed', '2022-05-03 14:57:39', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `productimages`
--

CREATE TABLE `productimages` (
  `proImgId` int(11) NOT NULL,
  `proId` int(11) DEFAULT NULL,
  `proImgUrl` varchar(191) DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `productimages`
--

INSERT INTO `productimages` (`proImgId`, `proId`, `proImgUrl`, `createdAt`, `updatedAt`) VALUES
(1, 1, 'uploads/img/products/PROD-1638000111-0.jpg', '2021-11-27 13:31:51', NULL),
(2, 1, 'uploads/img/products/PROD-1638000111-1.png', '2021-11-27 13:31:51', NULL),
(3, 2, 'uploads/img/products/PROD-1638000940-0.jpg', '2021-11-27 13:45:39', NULL),
(4, 2, 'uploads/img/products/PROD-1638000940-1.jpg', '2021-11-27 13:45:39', NULL),
(5, 2, 'uploads/img/products/PROD-1638000940-2.jpg', '2021-11-27 13:45:39', NULL),
(6, 3, 'uploads/img/products/PROD-1638001074-0.jpg', '2021-11-27 13:47:54', NULL),
(7, 3, 'uploads/img/products/PROD-1638001074-1.jpg', '2021-11-27 13:47:54', NULL),
(8, 3, 'uploads/img/products/PROD-1638001074-2.jpg', '2021-11-27 13:47:54', NULL),
(9, 4, 'uploads/img/products/PROD-1638025130-0.jpg', '2021-11-27 20:28:50', NULL),
(10, 4, 'uploads/img/products/PROD-1638025130-1.jpg', '2021-11-27 20:28:50', NULL),
(11, 5, 'uploads/img/products/PROD-1638025430-0.jpg', '2021-11-27 20:33:49', NULL),
(12, 5, 'uploads/img/products/PROD-1638025430-1.jpg', '2021-11-27 20:33:50', NULL),
(13, 6, 'uploads/img/products/PROD-1638025757-0.jpg', '2021-11-27 20:39:16', NULL),
(14, 6, 'uploads/img/products/PROD-1638025757-1.jpg', '2021-11-27 20:39:16', NULL),
(15, 6, 'uploads/img/products/PROD-1638025757-2.jpg', '2021-11-27 20:39:16', NULL),
(17, 7, 'uploads/img/products/PROD-1638092050-0.jpg', '2021-11-28 15:04:09', NULL),
(24, 8, 'uploads/img/products/PROD-1649575403-0.jpg', '2022-04-10 12:53:23', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `proId` int(11) NOT NULL,
  `proTitle` varchar(200) DEFAULT NULL,
  `catId` int(11) DEFAULT NULL,
  `scatId` int(11) DEFAULT NULL,
  `proWgtUnt` varchar(50) DEFAULT NULL,
  `proWgtVal` double DEFAULT NULL,
  `proMrp` double DEFAULT NULL,
  `proPrice` double DEFAULT NULL,
  `proQty` int(11) DEFAULT NULL,
  `brdId` int(50) DEFAULT NULL,
  `proDtls` longtext,
  `proUses` longtext,
  `proKeys` longtext,
  `proTechSpec` longtext,
  `proSrvTyp` varchar(50) DEFAULT NULL,
  `proSrvBy` varchar(50) DEFAULT NULL,
  `proSrvDtn` int(11) DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`proId`, `proTitle`, `catId`, `scatId`, `proWgtUnt`, `proWgtVal`, `proMrp`, `proPrice`, `proQty`, `brdId`, `proDtls`, `proUses`, `proKeys`, `proTechSpec`, `proSrvTyp`, `proSrvBy`, `proSrvDtn`, `createdAt`, `updatedAt`) VALUES
(1, 'NS DOUBLE ORANGE', 1, 1, 'gm', 50, 1440, 1004, 1000, 5, '<h4><b>Sowing Season:</b></h4><p>In mild climates, Marigolds can be grown around the year with slightly better care during the summer months. In the plains of south India Marigolds can be grown around the year. In central and north India marigolds can be sown in June-August and January-February.</p>', '<h4><b>Nursery Practice:</b></h4><p>Bring the soil of nursery beds to fine texture and mix well rotten compost along with the small proportion of fine sand. Make grooves 7-8cm apart to a depth of 0.50cm on the plain beds. Sow the seeds in these grooves and cover them with a thin layer of compost. Water the beds with \'Captan\' solution [3g/liter] and cover with newspaper sheets.</p><p>Seeds start germination in 4-6 days. At this stage, the newspaper sheets have to be removed preferably during evening hours. Seeds can be sown plug trays with coir peat too to get seedlings with the root ball. After germination, the plants would be ready for transplanting to flower beds or big pots in three weeks\' time.</p><h4><b>Growing Instruction:</b></h4><p>After transplanting the seedlings to beds or pots, fertilizer application in solution form [1g of 17:17:17 N:P: K/liter] has to be followed for better growth plants. The first dose can be started on the 10th day after transplanting. Drenching with \'Bavistin\' or \'Ridomil\' at 1.50 g/liter, once in 15 days is advised during the rainy season to protect the plants from fungal diseases. To keep the sucking insects at bay alternate spraying of \'Dimethoate\' and \'Monocrotohos\' at 1ml/liter at 15 days intervals would be sufficient.</p>', 'seeds,seed,marigold', '0', 'not available', '0', 0, '2021-11-27 13:31:51', '2021-11-30 11:56:47'),
(2, 'ZINNIA', 1, 1, 'gm', 10, 375, 275, 100, 15, '<h4><b>Specifications:</b></h4><ul><li>Zinnias are annuals, shrubs, and sub-shrubs native primarily to North America, with a few species in South America.</li><li>Most species have upright stems but some have a lax habit of spreading stems that mound over the surface of the ground.</li><li>They typically range in height from 10 to 100 cm tall leaves are opposite and usually stalkless (sessile), with a shape ranging from linear to ovate, and pale to middle green in color.</li><li>The flowers have a range of appearances, from a single row of petals to a dome shape, with the colors white, chartreuse, yellow, orange, red, purple, and lilac.</li></ul>', '<p><b>Note: Germinating the seed is one of the most difficult parts of the garden nursery. Before the seeds are supplied, they are put through a series of germination, Vigour, etc. In general, the success of any crop depends on different factors like medium preparation, Temperature of soil, Depth of sowing, Nursery management, and following specific cultural practices.</b><br></p>', 'seeds,zinna', '0', 'not available', '0', 0, '2021-11-27 13:45:39', '2021-11-30 14:24:54'),
(3, 'ABHILASH TOMATO', 1, 2, 'gm', 10, 686, 480, 1000, 18, '<blockquote style=\"text-align: justify; \" class=\"blockquote\"><b>Best Round Tomato for Rainy Season</b></blockquote><ul><li style=\"text-align: justify; \"><b>Plant Type:</b>        Strong</li><li style=\"text-align: justify; \"><b>Fruit Colour:</b>        Attractive Red</li><li style=\"text-align: justify; \"><b>Average Fruit Weight:</b>        80 – 100 gm</li><li style=\"text-align: justify; \"><b>Fruit Shape: </b>       Flat Round</li><li style=\"text-align: justify; \"><b>Firmness & Shelf life:</b>        Good</li><li style=\"text-align: justify; \"><b>Days to First Harvest:</b>        65 - 70 days</li></ul>', '<ul><li style=\"text-align: justify;\"><b>Soil:</b>     A well-drained loamy soil is ideal.</li><li style=\"text-align: justify;\"><b>Sowing time:</b>     As per the regional practices and timings.</li><li style=\"text-align: justify;\"><b>Optimum temp.for germination:</b>     25 - 30C</li><li style=\"text-align: justify;\"><b>Transplanting:</b>     25-30 days after sowing.</li><li style=\"text-align: justify;\"><b>Spacing :</b>     Row to Row: 90 cm, Plant to Plant : 45 - 60 cm</li><li style=\"text-align: justify;\"><b>Seed rate :</b>     50 - 60 gm / acre</li></ul><blockquote style=\"text-align: justify; \" class=\"blockquote\"><b>Preparation of Main field :</b></blockquote><p style=\"text-align: justify; \"> Deep plowing and harrowing. Add well-decomposed <span style=\"font-size: 1rem;\">FYM: 8-10 tones/acre. Make the ridges and furrows at the required spacing. </span><span style=\"font-size: 1rem;\">Irrigate the field and make the holes at the recommended spacing. Transplanting </span><span style=\"font-size: 1rem;\">should be done during the late afternoon, after transplanting light irrigation should be given</span><span style=\"font-size: 1rem;\"> for quick and better establishment.</span></p>', '<p><span style=\"color: rgb(33, 37, 41);\">seeds, tomato</span><br></p>', '0', 'not available', '0', 0, '2021-11-27 13:47:54', '2021-12-03 10:30:50'),
(4, 'VNR 212 BRINJAL', 1, 2, 'gm', 50, 760, 600, 500, 13, '<ul><li>Dark violet oblong fruits with purplish calyx</li><li>Early hybrid and high yielder</li><li>Cluster bearing and continuous fruiting</li><li>Fetches good market price due to its attractive fruit color and shine</li></ul>', '<ul><li style=\"text-align: justify;\"><b>Sowing Period 1:</b><span style=\"white-space:pre\">	</span>&nbsp;&nbsp;&nbsp;&nbsp;June - October</li><li style=\"text-align: justify;\"><b>First Harvest:</b><span style=\"white-space:pre\">	</span>&nbsp;&nbsp;&nbsp;&nbsp;42- 45 Days</li><li style=\"text-align: justify;\"><b>Seed Quantity Per Acre:</b><span style=\"white-space:pre\">	</span>&nbsp;&nbsp;&nbsp;&nbsp;60 - 65 Gms</li><li style=\"text-align: justify;\"><b>Sowing distance between rows/ridges:</b><span style=\"white-space:pre\">	</span>&nbsp;&nbsp;&nbsp;&nbsp;60 - 90 c.m.</li><li style=\"text-align: justify;\"><b>Sowing distance between plants:</b><span style=\"white-space:pre\">	</span>&nbsp;&nbsp;&nbsp;&nbsp;45 - 75 c.m.</li><li style=\"text-align: justify;\"><b>Sowing Depth:</b><span style=\"white-space:pre\">	</span>&nbsp;&nbsp;&nbsp;&nbsp;0.5 - 0.6 c.m.</li></ul><blockquote style=\"text-align: justify; \" class=\"blockquote\"><b>Physical Characteristics</b></blockquote><table class=\"table table-bordered\"><tbody><tr><td><span style=\"text-align: justify;\">Shape</span><br></td><td><span style=\"text-align: justify;\">OBLONG</span><br></td></tr><tr><td><span style=\"text-align: justify;\">Size</span><br></td><td><span style=\"text-align: justify;\">Length : 10 - cms</span><br></td></tr><tr><td><span style=\"text-align: justify;\">Width&nbsp;</span><br></td><td><span style=\"text-align: justify;\">5.04 - cms</span><br></td></tr><tr><td><span style=\"text-align: justify;\">Weight</span><br></td><td><span style=\"text-align: justify;\">100 - 150 Gms</span><br></td></tr><tr><td>Colour<span style=\"white-space:pre\">	</span><br></td><td>Dark Violet<br></td></tr></tbody></table><p style=\"text-align: justify; \"><br></p>', '<p>seeds, brinjal seeds, brinjal</p>', '0', 'not available', '0', 0, '2021-11-27 20:28:50', '2021-12-02 10:19:56'),
(5, 'NS 295 WATERMELON', 1, 3, 'gm', 50, 500, 350, 500, 5, '<ul><li style=\"text-align: justify;\"><b style=\"font-size: 1rem;\">Hybrid type:</b><span style=\"font-size: 1rem;\"> Oval To Oblong Type Hybrids</span></li><li style=\"text-align: justify;\"><b>Relative days to maturity (DS):</b> 90</li><li style=\"text-align: justify;\"><b>Rind Pattern:</b> light green rind with distinctive dark green stripes</li><li style=\"text-align: justify;\"><b style=\"font-size: 1rem;\">Fruit size (kg):</b><span style=\"font-size: 1rem;\"> 9-12</span></li><li style=\"text-align: justify;\"><b>Fruit shape:</b> oblong</li><li style=\"text-align: justify;\"><b>Flesh color:</b> deep crimson</li><li style=\"text-align: justify;\"><b>Flesh texture:</b> good</li><li style=\"text-align: justify;\"><b>Sweetness TSS (%): </b>11-12</li><li style=\"text-align: justify;\"><b>Remarks:</b> very good shipper, wide adaptability</li><li style=\"text-align: justify;\"><b>Recommended for</b>: India</li><li style=\"text-align: justify;\"><b>Season:</b> Kharif, Rabi, and Summer</li><li style=\"text-align: justify;\"><b>Number of seeds in 50 gms</b>: <span style=\"font-size: 1rem;\">480 to 500 seeds</span></li></ul>', '0', '0', '0', 'not available', '0', 0, '2021-11-27 20:33:49', '2021-11-30 14:25:56'),
(6, 'KUNDAN MUSK MELON', 1, 3, 'gm', 50, 2750, 2680, 1000, 14, '<ul><li>The plant is strong with wide adaptability</li><li>The rind is buff-yellow with attractive fine nets</li><li>Fruit is globe-shaped weighing 1.2-1.5 kg</li><li>The flesh is thick, orange, tender, juicy, and rich in aroma</li><li>Sugar content is around 12-14%</li><li>After sowing, it requires 75-80 days for harvest</li><li>1900 - 2000 seeds per packet</li><li>Season - Late Kharif, Summer</li></ul><p><b>Seed rate: </b>350 gm per acre or 1 kg for 3 acres</p>', '0', '0', '0', 'not available', '0', 0, '2021-11-27 20:39:16', '2021-12-03 10:17:41'),
(7, 'NPK 19:19:19 FERTILIZER', 2, 9, 'kg', 5, 1050, 995, 500, 19, '<p style=\"text-align: justify; \">NPK 19:19:19 is a free-flowing, 100% water-soluble product and is recommended to use for drip Fertigation or foliar spray. Contains Nitrogen, Phosphorus, and Potassium in equal ratios. Dose 5gms per liter of water by drip fertigation/spray.</p><p style=\"text-align: justify; \"><b>Note:</b>&nbsp;<span style=\"font-size: 1rem;\">For agriculture and Gardening use only. The product is beyond our control hence we are not responsible for any damage</span></p>', '0', '0', '0', 'not available', '0', 0, '2021-11-27 20:44:18', '2021-12-02 10:12:09'),
(8, 'SURABHI CORIANDER', 1, 2, 'gm', 500, 5000, 4500, 100, 5, '<ul><li>Data 1</li><li>Data 2</li><li>Data 3</li></ul>', '0', '0', '<p style=\"margin-right: 0px; margin-bottom: 1.5px; margin-left: 0px; color: rgb(51, 51, 51); font-family: HelveticaNeue, \"Helvetica Neue\", Helvetica, Arial, sans-serif; font-size: 13px;\">Namdhari Coriander </p><p style=\"margin-right: 0px; margin-bottom: 1.5px; margin-left: 0px; color: rgb(51, 51, 51); font-family: HelveticaNeue, \"Helvetica Neue\", Helvetica, Arial, sans-serif; font-size: 13px;\"><strong style=\"font-weight: bold;\">Plant Vigour</strong>   : Good</p><p style=\"margin-right: 0px; margin-bottom: 1.5px; margin-left: 0px; color: rgb(51, 51, 51); font-family: HelveticaNeue, \"Helvetica Neue\", Helvetica, Arial, sans-serif; font-size: 13px;\"><strong style=\"font-weight: bold;\">Maturity</strong>          : 35 days</p><p style=\"margin-right: 0px; margin-bottom: 1.5px; margin-left: 0px; color: rgb(51, 51, 51); font-family: HelveticaNeue, \"Helvetica Neue\", Helvetica, Arial, sans-serif; font-size: 13px;\"><strong style=\"font-weight: bold;\">Stalk Length</strong>   : 20 -25</p><p style=\"margin-right: 0px; margin-bottom: 1.5px; margin-left: 0px; color: rgb(51, 51, 51); font-family: HelveticaNeue, \"Helvetica Neue\", Helvetica, Arial, sans-serif; font-size: 13px;\"><strong style=\"font-weight: bold;\">Foliage</strong>           : Dark Shiny Green</p><p style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; color: rgb(51, 51, 51); font-family: HelveticaNeue, \"Helvetica Neue\", Helvetica, Arial, sans-serif; font-size: 13px;\"><strong style=\"font-weight: bold;\">Remarks</strong>        : Late- Bolting and Suitable for multiple harvest</p>', 'guarantee', 'months', 10, '2022-04-10 12:40:39', '2022-04-10 12:53:23');

-- --------------------------------------------------------

--
-- Table structure for table `schemes`
--

CREATE TABLE `schemes` (
  `schNo` varchar(40) NOT NULL,
  `schTitle` varchar(500) NOT NULL,
  `schImage` varchar(500) DEFAULT NULL,
  `schDetails` varchar(5000) DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `schemes`
--

INSERT INTO `schemes` (`schNo`, `schTitle`, `schImage`, `schDetails`, `createdAt`, `updatedAt`) VALUES
('CF81649575685', 'New scheme', 'uploads/img/schemes/SCH-1649575685-0.jpg', '<p><b>This is heading</b></p><ol><li><b>wddff</b></li><li><b>gghh</b></li><li><b>gretg</b></li></ol>', '2022-04-10 12:58:05', NULL),
('YP81649044162', 'E-NAM', 'uploads/img/schemes/SCH-1649339574-0.jpg', '<p><b>E-NAM</b></p><p>National Agriculture Market (eNAM) is a pan-India electronic trading portal which networks the existing APMC mandis to create a unified national market for agricultural commodities.</p><p>Small Farmers Agribusiness Consortium (SFAC) is the lead agency for implementing eNAM under the aegis of Ministry of Agriculture and Farmers\' Welfare, Government of India.</p><p><b>Vision</b></p><p>To promote uniformity in agriculture marketing by streamlining of procedures across the integrated markets, removing information asymmetry between buyers and sellers and promoting real time price discovery based on actual demand and supply.</p><p><b>Mission</b></p><p>Integration of APMCs across the country through a common online market platform to facilitate pan-India trade in agriculture commodities, providing better price discovery through transparent auction process based on quality of produce along with timely online payment.</p><p><b style=\"background-color: rgb(255, 0, 0);\">National Mission For Sustainable Agriculture (NMSA)</b></p><p>National Mission for Sustainable Agriculture (NMSA) has been formulated for enhancing agricultural productivity especially in rainfed areas focusing on integrated farming, water use efficiency, soil health management and synergizing resource conservation.</p><p>NMSA will cater to key dimensions of \'Water use efficiency\', \'Nutrient Management\' and \'Livelihood diversification\' through adoption of sustainable development pathway by progressively shifting to environmental friendly technologies, adoption of energy efficient equipments, conservation of natural resources, integrated farming, etc.</p><p><b>Schemes under NMSA</b></p><ul><li>Rainfed Area Development (RAD): RAD is being implemented by RFS Division</li><li>Soil Health Management (SHM): SHM is being implemented by INM Division</li><li>Sub Mission on Agro Forestry (SMAF): SMAF is being implemented by NRM Division</li><li>Paramparagat Krishi Vikas Yojana (PKVY): PKVY is being implemented by INM Division</li><li>Soil and Land Use Survey of India (SLUSI): Being implemented by RFS Division</li><li>National Rainfed Area Authority (NRAA): Being implemented by RFS Division</li><li>Mission Organic Value Chain Development in North Eastern Region (MOVCDNER): Being implemented by INM Division</li><li>National Centre of Organic Farming (NCOF): Being implemented by INM Division</li><li>Central Fertilizer Quality Control and Training Institute (CFQC&TI): implemented by INM Division</li></ul>', '2022-04-04 09:19:22', '2022-04-07 19:23:09');

-- --------------------------------------------------------

--
-- Table structure for table `soil_testing`
--

CREATE TABLE `soil_testing` (
  `stNo` varchar(11) NOT NULL,
  `usrId` int(11) DEFAULT NULL,
  `aId` int(11) DEFAULT NULL,
  `stStatus` int(11) DEFAULT NULL,
  `stResult` varchar(500) DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `soil_testing`
--

INSERT INTO `soil_testing` (`stNo`, `usrId`, `aId`, `stStatus`, `stResult`, `createdAt`, `updatedAt`) VALUES
('FQ016515182', 1, 2, 0, NULL, '2022-05-03 00:33:52', NULL),
('PB716515491', 3, 4, 0, NULL, '2022-05-03 09:08:57', NULL),
('RG016495769', 1, 1, 2, 'uploads/files/soil-test-result/STR-1649577047-0.pdf', '2022-04-10 13:18:58', '2022-04-10 13:20:46');

-- --------------------------------------------------------

--
-- Table structure for table `subcategory`
--

CREATE TABLE `subcategory` (
  `scatId` int(11) NOT NULL,
  `scatTitle` varchar(100) DEFAULT NULL,
  `catId` int(11) DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `subcategory`
--

INSERT INTO `subcategory` (`scatId`, `scatTitle`, `catId`, `createdAt`, `updatedAt`) VALUES
(1, 'Flower Seeds', 1, '2021-11-12 18:55:25', '2021-11-13 14:07:53'),
(2, 'Vegetables Seeds', 1, '2021-11-12 18:55:49', '2021-11-30 14:31:38'),
(3, 'Fruits', 1, '2021-11-12 18:56:12', '2021-11-30 14:31:30'),
(5, 'Bio Fertilizers', 2, '2021-11-12 19:01:47', NULL),
(6, 'Growth Retardants', 2, '2021-11-12 19:02:02', NULL),
(8, 'Anti Stressing Agents', 2, '2021-11-12 19:02:44', '2021-11-30 14:31:49'),
(9, 'Major Nutrients', 2, '2021-11-13 14:51:08', '2021-11-27 20:41:17');

-- --------------------------------------------------------

--
-- Table structure for table `tokens`
--

CREATE TABLE `tokens` (
  `otpId` int(11) NOT NULL,
  `otpSr` varchar(191) DEFAULT NULL,
  `otpValue` varchar(191) DEFAULT NULL,
  `otpFor` varchar(191) DEFAULT NULL,
  `expTime` datetime DEFAULT NULL,
  `createdAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `treader_data`
--

CREATE TABLE `treader_data` (
  `trdId` bigint(20) NOT NULL,
  `trdName` varchar(100) NOT NULL,
  `trdEmail` varchar(200) DEFAULT NULL,
  `trdMobile` bigint(20) DEFAULT NULL,
  `trdPass` varchar(100) DEFAULT NULL,
  `acStatus` varchar(50) DEFAULT NULL,
  `trdToken` longtext,
  `tokenExp` datetime DEFAULT NULL,
  `tokenUsed` int(11) NOT NULL DEFAULT '0',
  `email_verified_at` datetime DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `shope_no` int(11) DEFAULT NULL,
  `street_name` varchar(100) DEFAULT NULL,
  `area_name` varchar(100) DEFAULT NULL,
  `city_name` varchar(100) DEFAULT NULL,
  `pin_code` int(11) DEFAULT NULL,
  `state_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `treader_data`
--

INSERT INTO `treader_data` (`trdId`, `trdName`, `trdEmail`, `trdMobile`, `trdPass`, `acStatus`, `trdToken`, `tokenExp`, `tokenUsed`, `email_verified_at`, `createdAt`, `updatedAt`, `shope_no`, `street_name`, `area_name`, `city_name`, `pin_code`, `state_name`) VALUES
(1651324671, 'Shivam Rao', 'imriteshjangir@gmail.com', 7588123306, 'c5440c774c30e05ffdc3c5ad191e0bd8', 'active', 'b07ef50d8d43f3106e14045c96d6e9407149', '2022-05-02 18:47:50', 1, '2022-04-30 18:59:22', '2022-04-30 18:47:50', '2022-04-30 19:04:06', 103, 'TMT', 'POU', 'ABC', 789876, 'TYU'),
(11651325169, 'Vilash Rao', 'riteshjangir00001@gmail.com', 7588123306, 'c5440c774c30e05ffdc3c5ad191e0bd8', 'active', '601af62f3689f91c387d1f42bd0619192394', '2022-05-02 18:56:09', 1, '2022-04-30 18:57:31', '2022-04-30 18:56:09', '2022-04-30 19:01:32', 102, 'Abc', 'xyz', 'PQR', 12345, 'LMN');

-- --------------------------------------------------------

--
-- Table structure for table `user_data`
--

CREATE TABLE `user_data` (
  `usrId` int(11) NOT NULL,
  `usrName` varchar(100) NOT NULL,
  `usrEmail` varchar(200) DEFAULT NULL,
  `usrMobile` bigint(20) DEFAULT NULL,
  `usrPass` varchar(100) DEFAULT NULL,
  `usrFarmer` int(11) NOT NULL DEFAULT '0',
  `acStatus` varchar(50) DEFAULT NULL,
  `usrToken` longtext,
  `tokenExp` datetime DEFAULT NULL,
  `tokenUsed` int(11) NOT NULL DEFAULT '0',
  `email_verified_at` datetime DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_data`
--

INSERT INTO `user_data` (`usrId`, `usrName`, `usrEmail`, `usrMobile`, `usrPass`, `usrFarmer`, `acStatus`, `usrToken`, `tokenExp`, `tokenUsed`, `email_verified_at`, `createdAt`, `updatedAt`) VALUES
(1, 'Ritesh Jangir', 'mrriteshjangir@gmail.com', 7588123306, 'c5440c774c30e05ffdc3c5ad191e0bd8', 1, 'active', '0f42a7e5e795bbb708ea7ef28a3ef0e62256', '2022-05-02 18:49:12', 1, '2022-04-30 18:56:27', '2022-04-30 18:49:12', '2022-04-30 19:04:34'),
(2, 'Bhumika', 'bhumikashre@gmail.com', 8530271378, 'e51d86277e09e8c337bf31f957a61ef7', 0, 'active', '3308d6be47c103f07b613656b60fe6025544', '2022-05-03 22:18:35', 1, '2022-05-01 22:19:09', '2022-05-01 22:18:35', NULL),
(3, 'Amrapali Raju Vaidya', 'vaidyamrapali1974@gmail.com', 9527927365, 'cff96cd08ad1f03557ade5077fe0fde4', 0, 'active', 'a1cd6ab9d4d7648584a48485700ef31b98', '2022-05-04 20:41:02', 1, '2022-05-02 20:41:46', '2022-05-02 20:41:02', NULL),
(4, 'Pravin Dharmale', 'pravindharmale@gmail.com', 9730112069, '4ddcde9be70b9d82a134b213213a6466', 0, 'active', '2c4bd043425f10cd35cb39facd4b783d9686', '2022-05-04 22:49:55', 1, '2022-05-02 22:51:23', '2022-05-02 22:49:55', NULL),
(5, 'ABHIJIT GAJENDRA KALBANDE', 'abhijit.g.kalbande@gmail.com', 9049890259, '43da4cb710684560e5f73b9b8b7a26be', 0, 'inactive', 'aaaea035a16f8cc114de4bb5e5f6550d3390', '2022-05-10 12:11:37', 0, NULL, '2022-05-08 12:11:37', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_data`
--
ALTER TABLE `admin_data`
  ADD PRIMARY KEY (`admId`),
  ADD UNIQUE KEY `shope_no` (`shope_no`),
  ADD UNIQUE KEY `admEmail` (`admEmail`);

--
-- Indexes for table `adressbook`
--
ALTER TABLE `adressbook`
  ADD PRIMARY KEY (`aId`);

--
-- Indexes for table `banner`
--
ALTER TABLE `banner`
  ADD PRIMARY KEY (`bnrId`);

--
-- Indexes for table `brand`
--
ALTER TABLE `brand`
  ADD PRIMARY KEY (`brdId`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cartId`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`catId`);

--
-- Indexes for table `message_box`
--
ALTER TABLE `message_box`
  ADD PRIMARY KEY (`msgId`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`ordId`);

--
-- Indexes for table `productimages`
--
ALTER TABLE `productimages`
  ADD PRIMARY KEY (`proImgId`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`proId`);

--
-- Indexes for table `schemes`
--
ALTER TABLE `schemes`
  ADD PRIMARY KEY (`schNo`);

--
-- Indexes for table `soil_testing`
--
ALTER TABLE `soil_testing`
  ADD PRIMARY KEY (`stNo`);

--
-- Indexes for table `subcategory`
--
ALTER TABLE `subcategory`
  ADD PRIMARY KEY (`scatId`);

--
-- Indexes for table `tokens`
--
ALTER TABLE `tokens`
  ADD PRIMARY KEY (`otpId`);

--
-- Indexes for table `treader_data`
--
ALTER TABLE `treader_data`
  ADD PRIMARY KEY (`trdId`),
  ADD KEY `createdAt_2` (`createdAt`);

--
-- Indexes for table `user_data`
--
ALTER TABLE `user_data`
  ADD PRIMARY KEY (`usrId`),
  ADD UNIQUE KEY `usrEmail` (`usrEmail`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_data`
--
ALTER TABLE `admin_data`
  MODIFY `admId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `adressbook`
--
ALTER TABLE `adressbook`
  MODIFY `aId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `banner`
--
ALTER TABLE `banner`
  MODIFY `bnrId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `brand`
--
ALTER TABLE `brand`
  MODIFY `brdId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cartId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `catId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `ordId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `productimages`
--
ALTER TABLE `productimages`
  MODIFY `proImgId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `proId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `subcategory`
--
ALTER TABLE `subcategory`
  MODIFY `scatId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tokens`
--
ALTER TABLE `tokens`
  MODIFY `otpId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_data`
--
ALTER TABLE `user_data`
  MODIFY `usrId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
