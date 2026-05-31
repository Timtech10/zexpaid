-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 18, 2025 at 12:06 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `zexpaids`
--

-- --------------------------------------------------------

--
-- Table structure for table `blog_post`
--

CREATE TABLE `blog_post` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `category` enum('bitcoin','ethereum','altcoins','decentralized finance','nft','trading','other') DEFAULT 'other',
  `tags` text DEFAULT NULL,
  `images` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_post`
--

INSERT INTO `blog_post` (`id`, `title`, `content`, `category`, `tags`, `images`, `created_at`, `updated_at`) VALUES
(1, 'Binance Token prediction:', 'As of June 2025, Binance Coin (BNB) is showing strong potential in the cryptocurrency market. Current forecasts suggest it could average around $872 by the end of the year, with bullish projections reaching approximately $1,525 by 2030. This optimistic outlook is driven by BNB\'s strong fundamentalS_ increased adoption, and Binance\'s ongoing innovations. Analysts believe that as the ecosystem expands, BNB\'s value will continue to rise, making it an attractive investment opportunity for both new and seasoned investors.', '', 'Price Prediction Data', '[\"uploads\\/bnb.jpeg\"]', '2025-06-15 14:24:09', '2025-06-17 13:03:44'),
(2, 'Etherium investment pool:', 'Join our Ethereum investment pool today and tap into the potential of one of the most promising cryptocurrencies! With Ethereum\'s innovative smart contract capabilities and growing adoption, our pool offers a unique opportunity for investors to diversify their portfolios. Benefit from expert management and strategic insights while enjoying the advantages of collective investment. Don\'t miss out on the chance to be part of the future of finance. Invest in Ethereum with us and watch your assets grow..', '', 'Eth Fortune call.', '[\"uploads\\/eth.jpeg\"]', '2025-06-15 14:51:08', '2025-06-17 13:20:07'),
(3, 'United State Fiat News:', 'Fiat continues to make waves in the automotive industry with its latest concept, the Grande Panda 4x4, which pays homage to the classic Panda of the 1980s. This new model showcases Fiat\'s commitment to innovation while embracing its rich heritage. As the brand evolves, it remains dedicated to delivering vehicles that resonate with American consumers, blending style, functionality, and a nod to its storied past. Stay tuned for more updates on Fiat\'s exciting developments in the U.S. market', '', 'Usdc Chronicles', '[\"uploads\\/usdt.jpeg\"]', '2025-06-15 15:43:24', '2025-06-17 13:20:36');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `phone`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Zexpaid~Admin', '18483602772', 'zexpaidadmin@gmail.com', 'admin@zexpaid.com', '$2y$10$9MImHmiB6ckYo78ICqfgre./HfDtIqvlRYwdnUstq/w9XB9e9X3wm', 'admin', '2025-06-12 23:40:05'),
(2, 'Chibueze Timothy', '09042921320', 'Timcodes', 'Timtech746@gmail.com', '$2y$10$VDrGi3nNZ1kwGjUJBuOTiOo9ZyLiORSIT633V50mHeHmyaEj.jiDe', 'user', '2025-06-12 23:46:49'),
(3, 'Test user1', '09045679876', 'Test_user(I)', 'Test_user1@gmail.com', '$2y$10$nsIj6AAe4kjQF5Gqj9OPQ.wleRjY/n.jGj.CIZsFxP.JESY5w8LFy', 'user', '2025-06-13 00:15:46'),
(4, 'Test user2', '08123435687', 'Test-user2', 'Testuser2@gmail.com', '$2y$10$nyc7AstSGiaQdNPPMGZsuuZhIO6tsylic5InRXQNflO40sAx1OR4S', 'user', '2025-06-14 03:08:51'),
(5, 'Test user5', '09056497645', 'Test-user5', 'Testuser5@gmail.com', '$2y$10$SHOaGxZA0xuMVLGVVIz79urKM1ERuNPTmL4X23zoyTE.sCVV91JzW', 'user', '2025-06-16 20:59:16'),
(6, 'Nwankwo Somto', '09134567409', 'somto1', 'somto123@gmail.com', '$2y$10$zMQ3vsNrhIdMRJCPnQCtBOkvl2fOaeNXhsMSx63t3noJZIPy.9p7y', 'user', '2025-06-17 07:16:17'),
(9, 'Nwankwo Prince', '09134563354', 'prince1', 'prince1@gmail.com', '$2y$10$9WFfOpTI89ECmkX7CRs94.LPhmoQuFoZoTU1VkpnS923DswRLLAJy', 'user', '2025-06-17 07:37:54'),
(10, 'Obeh kelvin', '09067432450', 'kelvin1', 'kelvin1@gmail.com', '$2y$10$1Hby4ccj.QDDEhw0Y67eNOT.iQpOsXvzKfMndXMLs80qhThxFG0Ne', 'user', '2025-06-17 07:49:51'),
(11, 'Umesie Tochukwu', '08104943012', 'Tochi1', 'Tochi123@gmail.com', '$2y$10$yFCV1SQefI7/fftArHLkUO5I0dQ0tEpKXHn7CcspLKrKopE3Z.TbS', 'user', '2025-06-17 12:35:39');

-- --------------------------------------------------------

--
-- Table structure for table `wallet_addresses`
--

CREATE TABLE `wallet_addresses` (
  `id` int(11) NOT NULL,
  `address_usdt` varchar(255) NOT NULL,
  `address_btc` varchar(255) NOT NULL,
  `address_eth` varchar(255) NOT NULL,
  `address_bnb` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wallet_addresses`
--

INSERT INTO `wallet_addresses` (`id`, `address_usdt`, `address_btc`, `address_eth`, `address_bnb`, `created_at`, `updated_at`) VALUES
(1, '0xd5980af33e975d10fcaa94a58b5b4ba01f3fd6a9', '18fNdNfupuzE9ywcEYU2FpRfLGNQU7NHyo', '0xd5980af33e975d10fcaa94a58b5b4ba01f3fd6a9', '0xd5980af33e975d10fcaa94a58b5b4ba01f3fd6a9', '2025-06-16 20:21:50', '2025-06-16 20:44:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blog_post`
--
ALTER TABLE `blog_post`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wallet_addresses`
--
ALTER TABLE `wallet_addresses`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blog_post`
--
ALTER TABLE `blog_post`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `wallet_addresses`
--
ALTER TABLE `wallet_addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
