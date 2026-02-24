-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 16, 2025 at 02:21 AM
-- Server version: 8.2.0
-- PHP Version: 8.3.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `car_store_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `address_id` int NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `shipping_option` varchar(50) NOT NULL,
  `order_status` varchar(50) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `address_id`, `total_price`, `payment_method`, `shipping_option`, `order_status`, `created_at`) VALUES
(4, 2, 2, 10515.00, 'Online Banking', 'Doorstep Delivery', 'Cancelled', '2025-11-06 08:58:13'),
(5, 2, 2, 336.93, 'Online Banking', 'Doorstep Delivery', 'Cancelled', '2025-11-06 10:35:06'),
(6, 2, 2, 21145.00, 'Online Banking', 'Doorstep Delivery', 'Cancelled', '2025-11-09 07:52:30'),
(7, 2, 2, 161515.00, 'Online Banking', 'Doorstep Delivery', 'Completed', '2025-11-10 06:26:21'),
(8, 2, 2, 152.97, 'Online Banking', 'Doorstep Delivery', 'Pending', '2025-11-11 06:10:12'),
(9, 2, 2, 60.99, 'Online Banking', 'Doorstep Delivery', 'Pending', '2025-11-26 06:21:30'),
(10, 2, 2, 923.00, 'Online Banking', 'Doorstep Delivery', 'Pending', '2025-12-15 07:56:42'),
(11, 2, 2, 135.00, 'Online Banking', 'Doorstep Delivery', 'Pending', '2025-12-15 08:00:02'),
(12, 2, 2, 135.00, 'Online Banking', 'Doorstep Delivery', 'Pending', '2025-12-15 08:01:28'),
(13, 2, 2, 135.00, 'Online Banking', 'Doorstep Delivery', 'Pending', '2025-12-15 11:14:05'),
(14, 7, 3, 30015.00, 'Online Banking', 'Doorstep Delivery', 'Processing', '2025-12-16 00:55:24');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price_at_purchase` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price_at_purchase`) VALUES
(9, 4, 5, 1, 10500.00),
(10, 5, 2, 7, 45.99),
(11, 6, 4, 2, 65.00),
(12, 6, 5, 2, 10500.00),
(13, 7, 4, 2000, 65.00),
(14, 7, 5, 3, 10500.00),
(15, 8, 2, 3, 45.99),
(16, 9, 2, 1, 45.99),
(17, 10, 13, 1, 220.00),
(18, 10, 14, 1, 688.00),
(19, 11, 7, 1, 120.00),
(20, 12, 20, 1, 120.00),
(21, 13, 7, 1, 120.00),
(22, 14, 30, 1, 30000.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `category` varchar(50) NOT NULL COMMENT 'Performance or Maintenance',
  `image_url` varchar(512) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock`, `category`, `image_url`) VALUES
(1, 'HKS GTII 8267 Final Edition WG-TD Turbo Kit', 'Final Edition WG-TD Turbo Kit is a high-performance turbocharger system designed for enthusiasts seeking extreme power output with reliable boost control.', 14308.00, 9, 'Performance', 'https://encrypted-tbn1.gstatic.com/shopping?q=tbn:ANd9GcSW72wUwVqyuLcp1bIf7UB9wGN-ukwT8Xr2gUDJ35sy2HFxfpfGzhENT_gppvDktvDhY0H_QOCeLXB12opyS9R4lWSzY8OfyuOz6oftHJjAJV9r1H8_E666'),
(2, 'Valvoline Motor Oil', 'Full synthetic motor oil for 10,000-mile maintenance intervals.', 151.50, 69, 'Maintenance', 'https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcT412fXSuK7TB9Tq0fK2MTQUxTF1yQRIlqW4AK1LoKUsQtKTg8WavYYnklPrm8WR6Y2EEdloDEqbb5PVBarw0mlcqKj6Nym2ao7PT5aP25htwZLrsXzfKGl'),
(3, 'OHLINS BMS MR40S1 Road and Track Coilovers', 'Adjustable ride height and damping. Improves handling and lowers center of gravity.', 18730.00, 8, 'Performance', 'https://encrypted-tbn1.gstatic.com/shopping?q=tbn:ANd9GcQABokqiciBc7r7Vr-3roJNhvsQ6TcNlhGGPGPI7BK45Sa4HozrZxiTGFv5q8b3M_IcDJsdPDWIaJDpG2elpCbpO6O0EqFNtNBLDk-_9oGiVxNkOMk0iIi9TA'),
(4, 'PRL 4\" Inlet Short Cone Oiled Air Filter Performance Intake PRL', 'High-flow washable air filter. Replaces stock filter for better airflow.', 228.00, 36, 'Maintenance', 'https://encrypted-tbn2.gstatic.com/shopping?q=tbn:ANd9GcRtSFVPSyTzGcpW71TbFJA03RjFKiSTlF6rpDzpECWosX1lp_KGgGoUpoKnGjt2pRaxskuYx2h1-Uz0Hvl99uHYfT7g5oXIwM9O5fLxEcTC3W1NEOtOs4za'),
(5, 'AP RACING CP9560 RADICAL II BIG BRAKE KIT', 'The AP Racing CP9560 Radical II big brake kit features a 6-piston, forged aluminum caliper with a radial-mount design, built for performance road and track use.\r\n', 10500.00, 5, 'Performance', 'https://cdn1.npcdn.net/images/7cc47beceecc6113d15a1c100a0fc6f6_1761816509.webp?md5id=709732b52c5bf782d327f289404e5491&new_width=1000&new_height=1000&w=1758102365&from=jpeg&type=9'),
(7, 'Bosch Fuel Filter', 'Prevents fuel contaminants from damaging injectors and engine components.', 120.00, 8, 'Maintenance', 'https://www.autovaux.co.uk/media/catalog/product/cache/34e8ed24d9b758bb43d33d3948c3c6a6/b/o/bosch_fuel_filter_2.jpg'),
(8, 'MANN-FILTER HU 719/7 x Engine Oil Filter', 'OEM-grade oil filter designed to remove contaminants and ensure clean oil circulation.', 60.00, 10, 'Maintenance', 'https://i.ebayimg.com/images/g/ELEAAOSwsDxnc-xS/s-l1200.jpg'),
(9, 'Bosch Premium Air Filter 0986AF0051', 'High-efficiency air filter that improves engine airflow and filtration.', 80.00, 10, 'Maintenance', 'https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcT33fz-Z2KScY6YtnnDm9nX1NdNJPDcUqbapYcdJiyBsImcfIi4RpqnajOGi4RAnpwat8wesZNelDFMv4MUiegD8FA5Qny6jBI3J-_Nf7-lhGFiXfy17PlyfonbbmscstVrVphOa4U&usqp=CAc'),
(10, 'Denso Cabin Air Filter DCF100K', 'Improves cabin air quality by filtering dust, pollen, and pollutants.', 70.00, 10, 'Maintenance', 'https://www.denso.com/in/en/-/media/in/business/new02_am_products/cabin-air-filter-574-x-354.png?h=354&la=en&w=574&rev=5dc7cb6e2b47464fbcfbad1e1b72f469&hash=1F6E210C2275B096DA06CF05ECCAAD69'),
(11, 'NGK Laser Iridium Spark Plug IFR7G-11KS', 'Long-life spark plug delivering strong ignition and fuel efficiency.', 95.00, 100, 'Maintenance', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRWZi8386nKAtnKnLsD9r51FunxipVrQ_eSNA&s'),
(12, 'Denso Direct Ignition Coil', 'Ensures consistent spark energy for smooth engine performance.', 188.00, 130, 'Maintenance', 'https://encrypted-tbn2.gstatic.com/shopping?q=tbn:ANd9GcRQIPvMtEXatxxxRfmcbYc8PyPlTd63iBde5e6S3Hq2_5--ue0eJvoKq1TCbgmL2WUcIoFQjw8Q8VyXk0uh1dKf01gtFGPJ-mIrwv64kC0JcO1AoXpoxI2B'),
(13, 'Akebono ProACT Ceramic Brake Pads ACT1234', 'Quiet, low-dust brake pads suitable for daily driving.', 220.00, 69, 'Maintenance', 'https://www.akebonobrakes.com/wp-content/uploads/2025/01/proact-intro-placeholder-edited2-1.png'),
(14, 'Brembo OEM Replacement Brake Disc', 'High-quality brake rotor for stable and reliable braking.', 688.00, 19, 'Maintenance', 'https://encrypted-tbn0.gstatic.com/shopping?q=tbn:ANd9GcT4N5sB62juYgGfpYSHffE4mX-WPUsxZ-MsgVkXiap39NW9b2A1_sPQa3B33vgZAxWTbxz0rL19-DL5m7el4X4HQZNnq_6GKg5UZhgZpWA0WShGkmBjArY9p9zhTegijsCOsALs8w&usqp=CAc'),
(15, 'Motul DOT 4 LV High Performance Brake Fluid', 'High boiling-point brake fluid for consistent braking response.', 90.00, 50, 'Maintenance', 'https://cdn2.louis.de/dynamic/articles/o_resize,w_1800,h_1800,m_limit,c_fff::o_extension,e_webp/11.15.52.ART10060219MotulBremsfluessigkeitH1.JPG'),
(16, 'Honda Genuine Long Life Coolant Type-2', 'Factory coolant preventing overheating and corrosion.', 120.00, 35, 'Maintenance', 'https://www.honda.com.my/img/hondaParts/03_Maintenance/Long_Life_Coolant/longlifecoolant_top.png'),
(17, 'Gates Radiator Hose Upper', 'Heat-resistant hose designed for long-term coolant circulation.', 120.00, 60, 'Maintenance', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ7TpWkk8-3YTO6R3arkBrsL4UftcuTiySb9Q&s'),
(19, 'Gates PowerGrip Timing Belt Kit', 'Complete timing belt kit ensuring accurate engine timing.', 1200.00, 12, 'Maintenance', 'https://encrypted-tbn0.gstatic.com/shopping?q=tbn:ANd9GcTySv6bP-Uc6sxmAntlNbUChKRGu8Ezwu03bOBoRJb9zThtvHE3slzYm5U2zIgVFlNAwYYYJTBH4ZbfPUC4Nna6NKaioF42uilvNBBN_QvAuWXwCAGSkiNU'),
(20, 'Continental Elite Poly-V Serpentine Belt', 'Drives engine accessories smoothly and reliably.', 120.00, 34, 'Maintenance', 'https://encrypted-tbn1.gstatic.com/shopping?q=tbn:ANd9GcSSd2RNASAso30jpQs3Mm2A9taZkfzSyljKiG_DhN5jrqGBJ9Z1nLv_FpsW7eQ_3DlxzsgLKlUsqvH7sGsfSCrmjyLUr13Jr5haYmNS0i4LmvKbh_ClVVzd'),
(21, 'Bosch S4 Automotive Battery', 'Reliable battery with strong starting performance.', 450.00, 15, 'Maintenance', 'https://encrypted-tbn1.gstatic.com/shopping?q=tbn:ANd9GcTjZdvg0s44BhIzctvgJ60IPep8KVOXZ2d76-z2q3jS2rntVXcYd00FrZnmmFszwJq8eLmRvK21tgC-tjfft2Bml6GH1hRG2yVMOKE9AioiXVTqPm7OKS9TRQ'),
(22, 'Bosch Aerotwin Multi-Clip Wiper Blade', 'Frameless wiper providing clear visibility in all weather.', 70.00, 40, 'Maintenance', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTZxI86IZM_8Dr3N3G4UInbMmhX7spBkXjQ2w&s'),
(23, 'Motul Multi ATF Automatic Transmission Fluid', 'Ensures smooth gear shifts and transmission protection.', 130.00, 29, 'Maintenance', 'https://encrypted-tbn1.gstatic.com/shopping?q=tbn:ANd9GcQKbuwFHWxd39I-hqm3WQcMmWt2YhAT5NsFvULnYVVJMbov4-rzkxTGFFuaFNgALqMf8iceldWSmwZTqimDPdIiXE7yg3hW7lb8PBLEwgrKDRv_peV-JqIbjuWfpPqIxujyw_zwNQ&usqp=CAc'),
(24, 'Honda Genuine Power Steering Fluid', 'Maintains smooth and quiet steering operation.', 48.00, 20, 'Maintenance', 'https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcQaA8zzTiWIRNcK2eIc1Sqp55vJ0x-QKtovBpZBClpNrKunYulMCy_yeQOK4MHSAmHDlE28iq2vivSP_B1WaYKlzt_bUR6NKumyB81P9nrnuG9hjM0zwHOVLeGPQlSalv2L0Nkgxuc&usqp=CAc'),
(25, 'Castrol React Performance DOT 4 Brake & Clutch Fluid', 'High-performance hydraulic fluid for brakes and clutch systems', 85.00, 35, 'Maintenance', 'https://www.fc-moto.de/WebRoot/FCMotoDB/Shops/10207048/613B/2BAB/18DC/F118/FB3B/AC1E/140A/D582/Brake_Fluid_DOT4_1L_ml.jpg'),
(26, 'Michelin Energy XM2+ Passenger Car Tyre', 'Long-lasting tyre with good comfort and wet grip.', 308.00, 40, 'Maintenance', 'https://www.retail.sunlun.com.my/sites/retail.sunlun.com.my/files/michelin%20energy%20xm2%2B%20passenger%20pcr%20tyres-michelin%20tyre%20dealer%20workshop%20auto%20service%20centre%20car%20workshop-sibu%20kuching%20kota%20kinabalu-sarawak%20sabah-east%20malaysia-malaysia.jpg'),
(27, 'K&N Typhoon Cold Air Intake System', 'Improves airflow for better throttle response and power.', 2800.00, 25, 'Performance', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRWXfcsBJGvVNBaCrnMNxrDC0ffvQkyS1jbMg&s'),
(28, 'HKS Super Hybrid Panel Air Filter`', 'High-flow replacement air filter for improved intake efficiency.', 420.00, 48, 'Performance', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQnlQ8OwKKnZumXNHwaQtlof5bAGeEtO41gVw&s'),
(29, 'Garrett GTX3076R Gen II Turbocharger', 'High-performance turbo capable of significant horsepower gains.', 9000.00, 20, 'Performance', 'https://5150autosportsa.co.za/cdn/shop/files/GTX3076R-G2.jpg?v=1729554149'),
(30, 'HKS GT Supercharger System Pro Kit', 'Bolt-on supercharger delivering instant and linear power.', 30000.00, 9, 'Performance', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR4cfdZvngiln773QUNBNcIal2la-TkEM25vxGQB3R6og&s'),
(31, 'Mishimoto Performance Aluminum Intercooler Kit', 'Reduces intake air temperature for improved engine efficiency.', 3200.00, 25, 'Performance', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRIHmzcxjsEYhxHYi3_myJlv6L-WVhB-eozOQ&s'),
(32, 'HKS Hi-Power Spec-L Cat-Back Exhaust System', 'Lightweight exhaust improving flow, sound, and performance.', 7000.00, 15, 'Performance', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR9UYdLRk1q51NPaOLYkS5yyW1yeKTiRWaLpw&s'),
(33, 'MagnaFlow High-Flow Catalytic Converter', 'Improves exhaust flow while remaining emissions friendly.', 2200.00, 30, 'Performance', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT4QapEaaTr5IMzyHbgSeEU_VlsNqrvegbQxg&s'),
(34, 'Toda Racing Stainless Steel Exhaust Header', 'Enhances engine breathing and high-RPM performance.', 7500.00, 15, 'Performance', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTAtFdlfOMmc1G8awkjFlL3fqfYkhRUup6HXA&s'),
(35, 'Hondata FlashPro ECU Tuning System', 'ECU tuning tool for optimising engine performance and response.', 5500.00, 20, 'Performance', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQNjckwkjk1T4LNa81waake6G0AtnpiI4jiIg&s'),
(36, 'Injector Dynamics ID1050x Fuel Injectors', 'High-precision injectors for high-horsepower setups.', 5000.00, 45, 'Performance', 'https://cdn11.bigcommerce.com/s-pmoiephn7q/images/stencil/1280x1280/products/312/10968/Injector_Dynamics_1050X_Fuel_Injectors__99432.1654184633.jpg?c=1'),
(37, 'Exedy Hyper Single Clutch Kit', 'Performance clutch designed for high torque applications.', 8500.00, 25, 'Performance', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcShpmBB1UgO7YHOHHmrMI_G-Du9lu0sKfaJsQ&s'),
(38, 'ACT Prolite Lightweight Flywheel', 'Improves engine response by reducing rotational mass.', 3000.00, 37, 'Performance', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTRZdYiX93nWI9wolt1Xy43J7-Al-dj4DbJCg&s'),
(39, 'Cusco RS Type Limited Slip Differential', 'Improves traction and corner exit stability.', 7000.00, 35, 'Performance', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRi_aZEWl4SS9wcLb7-InY72sWlfTYX_YUMYA&s'),
(40, 'Skunk2 Alpha Series Short Shifter', 'Shortens gear throw for faster shifting.', 1200.00, 29, 'Performance', 'https://encrypted-tbn0.gstatic.com/shopping?q=tbn:ANd9GcQxqaiBzEVXYCx0E7v-0c90EVgRshwV3vsWkcCFrDV1ZC04MDoDJFQgnXVQss7Exi4G1DmOPtUhKKB9BblZoy9Om9pQYbx-GlglyUs_9eRHL8-le7h1XNYY8A'),
(41, 'Driveshaft Shop Level 2 Performance Axles', 'Reinforced axles for high-power and aggressive driving.', 6000.00, 70, 'Performance', 'https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcSaaBinuDwIqngPgabXtBKXsMJCAqj7cHn3MsCr1-FJYMPXRarRGYdgfywOwcH82UZUpKxATKIPBUQgik0TiUWe9yGZ-aO8jPQTm_pRsw5pUFtV67orZ4ca'),
(42, 'Tein Flex Z Adjustable Coilover Kit', 'Adjustable suspension improving handling and ride control.', 5500.00, 35, 'Performance', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSQmUiheaXACdZvdfo3GcPb-xWP_PARtUAsfA&s'),
(43, 'Eibach Pro-Kit Performance Springs', 'Lowers ride height and improves handling stability.', 1800.00, 45, 'Performance', 'https://www.kakimotor.com/image/kakimotor/image/cache/data/all_product_images/product-1742/L3aF9kwl1743742855-420x420.jpg'),
(44, 'Whiteline Adjustable Sway Bar Kit', 'Reduces body roll during cornering.', 1500.00, 15, 'Performance', 'https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcRcAVLELVn4encDR8I186euYK2KGCvS-w2fWbjZw5RXii4o1K2V4wOBw5EswgbGygtq8FAGbe8OeGqQWnhZ5Szx7tS12Qm22rVh91Z9wmA7EQ4PYo_EQb2C5w'),
(45, 'Cusco Type OS Front Strut Bar', 'Increases chassis rigidity and steering response.', 1200.00, 28, 'Performance', 'https://encrypted-tbn1.gstatic.com/shopping?q=tbn:ANd9GcRjLn_BQGqUA3ctqohQuZJPL0SByBptuLvWtOBkK0fPWwbWWdiH2BnXA5tUIBcAU_EQPrBXIBzkCl5a39piXZ-TvOFY3NK4g1_rvkZaB4sZF6yuXqIMp615'),
(46, 'Energy Suspension Polyurethane Bushing Kit', 'Improves handling precision and durability.', 2500.00, 25, 'Performance', 'https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcSZ4H3NBNu6ArToDzCihOp8DzYkGlHWzmfZWDgmnRluTRBM0PQIJD8uQYVUbsQ959cs1Bwq0fKKyLiXJi2XgtyfxJzaJkcntXJR56P9CRylb8IvarXxzRgd'),
(47, 'Brembo GT Big Brake Kit (4-Piston)', 'High-performance braking system with excellent stopping power.', 21000.00, 20, 'Performance', 'https://encrypted-tbn1.gstatic.com/shopping?q=tbn:ANd9GcSf_gNAxoqfWIprgKOLD1uYlKipQhK3Fe1HTFrmfKkFgyZpxAsPas3pTdCtafa80tZRZq2lb4y7jA4tHvy4ImHS2kgfM4P5-aG-PvfWiEU9sfVR_og6_tg7'),
(48, 'Project Mu HC+ Performance Brake Pads', 'High-friction pads suitable for street and track use.', 1500.00, 42, 'Performance', 'https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcTZo7E9iPpAgYnDwL-ASxRJQ5-axepDRpxD_Urwkzii4stGusofw3arZSUR7qfET8oNx9LQlMiZi9SKmk3Y-gN8DJN85ZPljXJMr85cJIU'),
(49, 'Rays Volk Racing TE37 Saga SL Forged Wheel', 'Lightweight forged wheel improving handling and aesthetics.', 19000.00, 18, 'Performance', 'https://encrypted-tbn1.gstatic.com/shopping?q=tbn:ANd9GcRbJkP8E8Rj6A6FQhCrGVLg0YqymAef7QEbO-kzspxuIaUeVWfnW7JhAbnEGrfdJ9_dNJZI-YbKlQitDdZQ5Tnh1zyIeuLjrJFAKJkdGpNwSzRM21Oe34hQ'),
(50, 'Michelin Pilot Sport 4S Performance Tyre', 'Premium tyre offering exceptional grip and control.', 1400.00, 57, 'Performance', 'https://encrypted-tbn0.gstatic.com/shopping?q=tbn:ANd9GcQWwTzhgFCzuLz-Cc1Fdu9SXk8Ubu7g_dHe_dzmfmmT5rXINLL09I18MYRaFTUQY_KqzM8v3vY2-m7-vNIYwR1WWgo3CQaGKhiQ3rHz9PQ'),
(51, 'MOMO MOD.78 Racing Steering Wheel', 'Compact racing wheel enhancing steering feedback.', 1600.00, 34, 'Performance', 'https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcRX00J97BQJbJWe3IUkQ3Vpfs2QqR-rvaZaIuXUE_n9F4Pk8hjxGlcd2iqrZDsgDSJSxiJQuEBKCvDp1kB1kqUPC5CyZhfCfCEZcyVL5JshaRR6wB0cViOfJQ'),
(52, 'HKS GTII Waste Gate 50mm', 'External wastegate designed to provide precise boost control, improved turbo efficiency, and stable pressure regulation in high-performance turbocharged engines.', 3450.00, 46, 'Performance', 'https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcQmeosNw99ZryB_XZEW7Uazqb7euwo-MZLhiSH5qmef22Y_ZDWjqNYsAbjZoqf9v-OIAVXpXzhInp0AcMblLyPunvBXFnwF5TxQuU6V-5_1DrYPLG9lnuWqEg'),
(53, 'TOMEI Exhaust for Honda Civic Type R FK8 FL5 - Type D Type R', 'Lightweight titanium exhaust system designed to improve exhaust flow, reduce back pressure, and deliver a distinctive high-performance sound while enhancing overall engine efficiency.', 11000.00, 15, 'Performance', 'https://encrypted-tbn0.gstatic.com/shopping?q=tbn:ANd9GcTsDfFhvDJW-OavjABxbC9APKon7GWQ9APGVIFNifGecIP8RC8vdVSDz_EqsbziIItx3EMuNj199j4wtiHrHfLHgBLvR1n8_tE1jN2bFRhSbh5ZeXzVmIKWMg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_type` varchar(20) NOT NULL DEFAULT 'customer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `user_type`) VALUES
(2, 'Shan2614', '$2y$10$vMgJ6F0Ho9M8BSQ4YqCIoOwqAOqM/gg2wy7DkULXP5fjvl4yIV3S.', 'customer'),
(4, 'SuperShan', '$2y$10$vN/cHb6fXGptxxpQTplbi.Hn7n8IyoI2iKytjrW8q0ObHmkNks7l6', 'super_admin'),
(5, 'Admin_02', '$2y$10$PIiYnJL5.mMYMfga/pdJf.nzaKSwn3IKcB9jP2Z474EEeNmhb/dJ6', 'admin'),
(6, 'Admin_01', '$2y$10$CgNNatyPrkuRVYAjOmfZ/uO3F//raygk.5.35nWD8nlord1mICs6G', 'admin'),
(7, 'shashi', '$2y$10$QPtkGi0.ODVF.Hpz4GPD6eU8A1aWAmhwlCPH3v.rX38k5pKF0U9w.', 'customer'),
(8, 'Admin_03', '$2y$10$QfiWj00cI0Af4ryFXQOR2.43pKti//dBfvGYwEZqDHY80ArrK9PqC', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `recipient_name` varchar(255) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `full_address` text NOT NULL,
  `address_label` varchar(50) NOT NULL COMMENT 'e.g., Home, Work'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_addresses`
--

INSERT INTO `user_addresses` (`id`, `user_id`, `recipient_name`, `phone_number`, `full_address`, `address_label`) VALUES
(2, 2, 'SHANMUGAPRIYAN A/L VIJAYAKUMAR', '01162253100', 'BF-2-30 JALAN PANDAN INDAH, 5/20 PANDAN INDAH, 55100 KUALA LUMPUR, SELANGOR', 'Home'),
(3, 7, 'shashi', '0127731211', 'NO38, putra heigh, Subang Jaya', 'Home');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `address_id` (`address_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_address_id` FOREIGN KEY (`address_id`) REFERENCES `user_addresses` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_orders_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order_id` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_items_product_id` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD CONSTRAINT `fk_user_addresses_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
