-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2026 at 11:51 AM
-- Server version: 8.0.30
-- PHP Version: 7.4.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `psbbd1_website`
--

-- --------------------------------------------------------

--
-- Table structure for table `abouts`
--

CREATE TABLE `abouts` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zip` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `page_content` json DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `abouts`
--

INSERT INTO `abouts` (`id`, `title`, `description`, `image`, `name`, `birth_date`, `address`, `zip`, `email`, `phone`, `is_active`, `created_at`, `updated_at`, `page_content`) VALUES
(1, 'Professionals Society of Bangladesh (PSB)', '<p>The Professionals Society of Bangladesh (PSB) is a dynamic network of Bangladeshi professionals from diverse sectors, united by a shared vision of advancing professionalism across the nation. PSB originated as an informal email-based group several years ago, spearheaded by the exceptional coordination and communication skills of Ms. Sumaya Rashid, one of the founding member. Her efforts were soon supported by Ms. Amina Afroz , founding member and other expert professionals who played a key role in fostering group cohesion and sustained collaboration.<br />PSB was officially established on May 8, 2009, marking the beginning of a formal journey toward promoting professional excellence in Bangladesh and beyond. Since its inception, PSB has served as a platform for knowledge-sharing, problem-solving, and skill development through digital collaboration.<br /><strong>Our Motto:</strong><br />Excellence in Professionalism<br /><strong>Our Vision:</strong><br />To become a strategic partner in the development and practice of professionalism and systems in Bangladesh.<br /><strong>Our Mission:</strong><br />To develop dynamic professionals and diversified systems through research, implementation, evaluation, and actionable recommendations.</p><p><strong>Core Objectives:</strong><br />1.&nbsp;&nbsp; &nbsp;Promote the dignity and recognition of professionals in all sectors<br />2.&nbsp;&nbsp; &nbsp;Provide legal support to the members as needed<br />3.&nbsp;&nbsp; &nbsp;Advocate for policies that emphasize the importance of professional resources<br />4.&nbsp;&nbsp; &nbsp;Develop human capital through trainings, workshops, seminars, and conferences<br />5.&nbsp;&nbsp; &nbsp;Offer headhunting and HR support services<br />6.&nbsp;&nbsp; &nbsp;Deliver organizational development (OD) consultancy<br />7.&nbsp;&nbsp; &nbsp;Conduct research aimed at professional growth<br />8.&nbsp;&nbsp; &nbsp;Publish educational content to enhance professional knowledge<br />9.&nbsp;&nbsp; &nbsp;Help members access better career opportunities<br />10.&nbsp;&nbsp; &nbsp;Foster collaboration and mutual support in career development<br />11.&nbsp;&nbsp; &nbsp;Assist organizations and individuals in managing change effectively<br />12.&nbsp;&nbsp; &nbsp;Promote and engage in CSR (Corporate Social Responsibility) initiatives<br />13.&nbsp;&nbsp; &nbsp;Develop a pool of skilled trainers and facilitators<br />______________<br />PSB continues to expand its impact by building a supportive, collaborative, and empowering professional community&mdash;locally and globally.</p>', '1761029042.jpg', NULL, NULL, NULL, NULL, NULL, NULL, 0, '2025-09-27 06:10:02', '2025-10-22 09:00:17', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_general_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-shimarozi373@gmail.com|103.152.107.113', 'i:1;', 1791725755),
('laravel-cache-shimarozi373@gmail.com|103.152.107.113:timer', 'i:1791725755;', 1791725755);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chats`
--

CREATE TABLE `chats` (
  `id` bigint UNSIGNED NOT NULL,
  `sender_id` bigint UNSIGNED NOT NULL,
  `receiver_id` bigint UNSIGNED DEFAULT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `subject`, `phone`, `message`, `created_at`, `updated_at`) VALUES
(5, 'Omar Faruk', 'admin@gmail.com', 'dsrghd', '0043493490', 'aaa a', '2025-10-09 03:50:00', '2025-10-09 03:50:00'),
(6, 'Marny Hammond', 'dexal@mailinator.com', 'Cupiditate in ut fug', '+1 (191) 356-3346', 'Exercitation dolore', '2025-10-22 02:04:48', '2025-10-22 02:04:48'),
(7, 'Joel Pierce', 'qolap@mailinator.com', 'Earum obcaecati dele', '+1 (882) 574-7156', 'Sed ad itaque do est', '2025-10-22 02:05:06', '2025-10-22 02:05:06'),
(8, 'Gloria Pace', 'musyxelyc@mailinator.com', 'Consectetur animi a', '+1 (631) 762-1567', 'Dolorum autem dolor', '2025-10-22 02:05:50', '2025-10-22 02:05:50'),
(9, '1win_skst', 'qemziyiryst@igurant1.online', '1win app', '86463517895', 'Regular updates to the app ensure that it remains user-friendly and efficient. \r\n1win site [url=https://1win-app-apk.com/ar/]1win site[/url]', '2025-10-25 14:22:31', '2025-10-25 14:22:31'),
(10, 'gxfkpfmkyn', 'mjehupmr@testform.xyz', 'hojlmiyvkj', '+1-724-346-8164', 'pyiuyotuowgfvxqkjqfkyiqprrzxhk', '2025-11-09 02:05:54', '2025-11-09 02:05:54'),
(11, 'NATREGTEGH1429160NERTYTRY', 'mmlcpwtm@vargosmail.com', 'TORTYT1429160TIRSRWETRG', '84859454252', 'MEKYUJTYJ1429160MAWRERGTRH', '2025-11-13 23:13:11', '2025-11-13 23:13:11'),
(12, 'Pleawenab', 'pvpyxwby@hotmail.com', 'I promised.', '82445426729', 'Photos for my escort application are uploaded.   \r\nLet me know if the quality is good.   \r\nPreview: https://tinyurl.com/3cpteke7', '2026-01-11 02:57:03', '2026-01-11 02:57:03'),
(13, 'Pleawenab', 'hfk5tfrp@gmail.com', 'I promised.', '84295361965', 'Photos for my escort application are uploaded.   \r\nLet me know if the quality is good.   \r\nPreview: https://tinyurl.com/phzr4f25', '2026-01-12 23:13:23', '2026-01-12 23:13:23'),
(14, 'Pleawenab', '77i2gtk2@icloud.com', 'I promised.', '86849171782', 'Photos for my escort application are uploaded.   \r\nLet me know if the quality is good.   \r\nPreview: https://tinyurl.com/2y97f2k7', '2026-01-13 13:01:32', '2026-01-13 13:01:32'),
(15, 'Pleawenab', '7ws0d7m5@icloud.com', 'I promised.', '89253144928', 'Photos for my escort application are uploaded.   \r\nLet me know if the quality is good.   \r\nPreview: https://tinyurl.com/swajzmz2', '2026-01-13 15:25:48', '2026-01-13 15:25:48'),
(16, 'Pleawenab', 'xxaf9u5u@hotmail.com', 'I promised.', '88272656981', 'Photos for my escort application are uploaded.   \r\nLet me know if the quality is good.   \r\nPreview: https://tinyurl.com/48h4w389', '2026-01-14 18:13:52', '2026-01-14 18:13:52'),
(17, 'Williamskita', 'jacksrenome@gmx.com', 'Derefhefjwdkifhgijfkwoddjeifj jiwdokdiwfheijfwjdiw jidjwksaodjegfijwokdaijdfe', '89144445985', 'Vertyowdiwjodko kofkosfjwgojfsjf oijwfwsfjowehgewjiofwj jewfkwkfdoeguhrfkadwknfew ijedkaoaswnfeugjfkadcajsfn psb-bd.org', '2026-02-08 03:34:41', '2026-02-08 03:34:41'),
(18, 'Pleawenab', 'bny17r41@icloud.com', 'Lost your spark? It\'s not gone forever', '83841319546', 'Tired of waking up feeling empty? Many find their spark returns with the right support. Discreet, trusted products delivered straight to you. No judgment, just results. Check it out today. \r\nhttps://tinyurl.com/yh6ch5j5', '2026-03-19 11:44:17', '2026-03-19 11:44:17'),
(19, 'Pleawenab', '3yzke46o@yahoo.com', 'I promised.', '81252954574', 'Photos for my escort application are uploaded.   \r\nLet me know if the quality is good.   \r\nPreview: https://tinyurl.com/4kcyzz26', '2026-03-29 06:48:45', '2026-03-29 06:48:45'),
(20, 'NAERTREGE1781976NERTHRRTH', 'obmnxjsm@tacoblastmail.com', 'TOHHRT1781976TIGHTRTG', '86211281911', 'MEYJTJ1781976MAVNGHJTH', '2026-03-31 07:34:54', '2026-03-31 07:34:54'),
(21, 'NATREGTEGH1659382NEYHRTGE', 'alcislll@polosmail.com', 'TORHTYHTH1659382TIGFHFGER', '84184865816', 'MERYTRH1659382MARETRYTR', '2026-04-01 04:39:02', '2026-04-01 04:39:02'),
(22, 'NAERTREGE1924044NERTYTRY', 'imqxswtz@tacoblastmail.com', 'TORTYT1924044TIGHTRTG', '89377174913', 'MERTYHRTHYHT1924044MARETRYTR', '2026-04-11 01:28:37', '2026-04-11 01:28:37'),
(23, 'Pleawenab', 'wr3s53fc@hotmail.com', 'I promised.', '84598616383', 'Photos for my escort application are uploaded.   \r\nLet me know if the quality is good.   \r\nPreview: https://tinyurl.com/ys2ucp8f', '2026-04-11 05:13:57', '2026-04-11 05:13:57'),
(24, 'Williamvig', 'jacksrenome@gmx.com', 'Aaaqfjfwkdjifiefowkd foekdwdeoghiejijgero jojfw', '86398687534', 'YyErjcwdkdjwjjwjjdwjddjwsjf ndsaKAqwdweihduncbbwebidaa iudwnishqwuvdwqihbfvweuiojsqjqioqdefiw dwqsqwijbfiewdncbhvdifqhioqsjnqw psb-bd.org', '2026-05-09 15:54:23', '2026-05-09 15:54:23'),
(25, 'Donnellenlix', 'benjaminakor99@gmail.com', '$27,000,000 for psb-bd.org', '83363658746', 'The $27,000,000 Jackpot Is an Assembly of Advantages https://shorti.uk/pDqUK \r\n \r\n \r\n \r\n \r\n \r\nID: e3yl7a3n3i3t8l7gd9el0q3p8c5d0i5tz4vq5t0v4a4t0q7wk6zt9r3z1k5r0c3dy2zd7k2k9m0k9b2lp8sn7b5z7r7d5t0rg7xq9g0k0r3y5u3b', '2026-05-18 16:53:40', '2026-05-18 16:53:40'),
(26, 'Donnellenlix', 'smartkitchen68@gmail.com', 'URGENT MESSAGE! YOU’VE EARNED 1.3426 BTC WITHDRAW BEFORE RECLAIM', '83749543985', 'URGENT! 1.3426 BTC IS SITTING IN YOUR ACCOUNT https://shortmylink.co/mztuB \r\n \r\n \r\n \r\n \r\n \r\nSERIAL: x4dt1l1n4d9u1l8xc4sf6n6l9r4l3b0bm5wr2p8p0y0v8l9nu3dk4n8f0a6n6c7gj9bc1g2q7k8q6s5eq5yu9c8l9c0o9b6tl0du4y8h5f5m8z2x', '2026-05-19 08:17:18', '2026-05-19 08:17:18'),
(27, 'IsaacBlurl', 'shawnterichardson@gmail.com', 'THE $27,000,000 JACKPOT IS A FLAME OF FORTUNE', '86441327272', 'TRANSFORM YOUR EVENING WITH A SHOT AT THE $27,000,000 JACKPOT https://1.g9.yt/3ohx', '2026-06-13 03:17:46', '2026-06-13 03:17:46'),
(28, 'NARETGR1417113NEHTYHYHTR', 'ingvar369666@notboxletters.com', 'TORTYT1417113TIGHTRTG', '86539549235', 'MERTYHRTHYHT1417113MAVNGHJTH', '2026-06-15 23:31:49', '2026-06-15 23:31:49'),
(29, 'IsaacBlurl', 'spent.sd@gmail.com', 'THE $27,000,000 JACKPOT IS A TOKEN OF GOOD THINGS AHEAD', '87385368991', 'WHY THE $27,000,000 JACKPOT IS THE PERFECT WAY TO TREAT YOURSELF https://gnosis.link/RgmLn', '2026-06-16 10:49:28', '2026-06-16 10:49:28'),
(30, 'IsaacBlurl', 'jlady2687@gmail.com', 'ONE CLICK SEPARATES YOU FROM THIS $27,000,000 JACKPOT', '88961664734', 'The $27,000,000 Jackpot Is a Strike for Success https://s.ubyt.es/rwpZq9', '2026-06-18 13:59:38', '2026-06-18 13:59:38'),
(31, 'IsaacBlurl', 'sammiepagel2425@gmail.com', 'THE $27,000,000 JACKPOT IS A SKIP TO SATISFACTION', '81477684849', 'THE $27,000,000 JACKPOT IS A STORY TO TELL http://freeurlredirect.com/d67dp', '2026-06-20 17:33:01', '2026-06-20 17:33:01'),
(32, 'IsaacBlurl', 'mikepaige31@hotmail.com', 'The $27,000,000 Jackpot Is Within Reach Right Now', '85489334577', 'SECURE YOUR ENTRY TO THE $27,000,000 JACKPOT DRAW https://qrlinkgenerator.com/bhodT', '2026-06-25 23:06:01', '2026-06-25 23:06:01'),
(33, 'ragImdqUjdsClVCYZaLJw', 'a.kasoni.z.a.68@gmail.com', 'vfkizpocKxWkBqYLURgEtt', '6863454481', 'IRTyFWcGVbAapiPOQ', '2026-06-29 11:07:51', '2026-06-29 11:07:51'),
(34, 'IsaacBlurl', 'bu3aqeel@gmail.com', 'SOMEONE WINS THE $27,000,000 JACKPOT EVERY HOUR', '88948986623', 'A SINGLE CLICK COULD SECURE THE $27,000,000 JACKPOT https://myip.kr/SANPB', '2026-07-04 18:23:00', '2026-07-04 18:23:00'),
(35, 'Robertaspix', 'kennethkoonce64@gmail.com', 'Build a routine to collect $1,500 per day or more from crypto rewards', '89464922528', 'GENERATE $1,500 PER DAY OR MORE FROM CRYPTO-POWERED ECOMMERCE https://telegra.ph/Collect-cryptocurrency-automatically-every-day-over-1500-Message-ID-108954-07-23', '2026-07-25 20:01:29', '2026-07-25 20:01:29'),
(36, 'Robertaspix', 'manueldiperna2023@gmail.com', 'GET $1,500 PER DAY OR MORE BY CREATING CRYPTO TUTORIAL VIDEOS', '86582628612', 'ROLLUPS COMPRESSING $1,500 PER DAY OR MORE TRANSACTIONS https://telegra.ph/Collect-cryptocurrency-automatically-every-day-over-1500-Message-ID-608815-07-23', '2026-07-29 12:30:18', '2026-07-29 12:30:18'),
(37, 'Robertaspix', 'mary.gandy@bigpond.com', 'YOUR $25,000 PROMO CODE IS YOUR SPARK', '85175459578', 'A $25,000 promo code for the ultimate player https://myip.kr/axEdk', '2026-08-02 01:40:02', '2026-08-02 01:40:02'),
(38, 'Robertaspix', 'youare@dumb.ass', 'Take a chance on a $25,000 promo code', '88711487911', 'A $25,000 promo code for the legend https://i8.ae/QJMdl', '2026-08-03 17:03:19', '2026-08-03 17:03:19'),
(39, 'EdwinMor', 'dylan-wood32pjfj@gmx.us', 'Gfdhwuwfeeu fhefuwhdwijduwfeu huwhfduewfhuwijdwuhfwu', '89998283541', 'Egjnjmfnefjwdifj fkmdkdwdwkdwjj fkmfkengjkfmsdnfejfk mkfmkdmwjefnejfem psb-bd.org', '2026-08-17 12:28:53', '2026-08-17 12:28:53'),
(40, 'Robertaspix', 'tamikahead33@gmail.com', 'YOUR FUTURE WINS START WITH A $25,000 PROMO CODE', '85151662627', 'YOUR $25,000 PROMO CODE IS READY TO REDEEM https://telegra.ph/Win-the-1000000-jackpot-today-Message-ID-746602-08-30', '2026-09-04 07:42:53', '2026-09-04 07:42:53'),
(41, 'Robertaspix', 'jessicarupnik@live.com.au', 'YOUR $25,000 PROMO CODE FOR A NIGHT OUT', '87272973751', 'Your $25,000 promo code for a frenzy https://telegra.ph/Win-the-1000000-jackpot-today-Message-ID-524247-08-30', '2026-09-06 19:25:12', '2026-09-06 19:25:12'),
(42, 'Robertaspix', 'guary408@fmail.com', 'Be the fight winner of the PlayStation 5 Pro 2TB', '87279369465', 'THE PLAYSTATION 5 PRO 2TB IS THE HOT TICKET ITEM https://telegra.ph/Win-a-Sony-PlayStation-5-Pro-today-Message-ID-381626-09-09', '2026-09-11 02:43:23', '2026-09-11 02:43:23'),
(43, 'Robertaspix', 'trudygehrke@hotmail.com', 'Be the resolute winner of the PlayStation 5 Pro 2TB', '88767213853', 'You are a heartbeat from winning PlayStation 5 Pro 2TB https://telegra.ph/Win-a-Sony-PlayStation-5-Pro-today-Message-ID-545026-09-11', '2026-09-13 15:00:42', '2026-09-13 15:00:42'),
(44, 'Robertaspix', 'dariondbradley@icloud.com', 'The Lamborghini Aventador is the brilliant premium', '83734632184', 'You are a jiffy away from an Lamborghini Aventador https://telegra.ph/Win-a-new-Lamborghini-Aventador-today-Message-ID-105745-09-14', '2026-09-16 04:08:06', '2026-09-16 04:08:06'),
(45, 'Robertaspix', 'zavierr_jones@icloud.com', 'YOU ARE MOMENTS FROM WINNING AN LAMBORGHINI AVENTADOR', '81772988597', 'BE THE ASSURED WINNER OF THE LAMBORGHINI AVENTADOR https://telegra.ph/Win-a-new-Lamborghini-Aventador-today-Message-ID-262489-09-14', '2026-09-18 20:14:33', '2026-09-18 20:14:33'),
(46, 'Robertaspix', 'jraaapril@gmail.com', 'Be the awarded winner of the Lamborghini Aventador', '85296994624', 'YOUR LAMBORGHINI AVENTADOR IS READY FOR PICKUP https://telegra.ph/Win-a-new-Lamborghini-Aventador-today-Message-ID-284878-09-14', '2026-09-22 11:18:33', '2026-09-22 11:18:33'),
(47, 'Robertaspix', 'zithamncwa@gmail.com', 'You are a minute away from winning Lamborghini Aventador', '81454128722', 'THE LAMBORGHINI AVENTADOR JACKPOT IS READY TO HIT https://telegra.ph/Win-a-new-Lamborghini-Aventador-today-Message-ID-107905-09-14', '2026-09-26 06:37:12', '2026-09-26 06:37:12'),
(48, 'NAEWTRER947793NERTYTRY', 'kosta_5049@belettersmail.com', 'TORTYT947793TIGHTRTG', '89416366943', 'METRYTRH947793MAMYJRTH', '2026-09-28 02:20:13', '2026-09-28 02:20:13'),
(49, 'Robertaspix', 'fuckoff@fbi.gov', 'EXPERIENCE DOUBLE-GLAZED WINDOWS IN A 2026 ROLLS-ROYCE PHANTOM FOR $15,000', '84457718353', 'A 2026 ROLLS-ROYCE PHANTOM FOR $15,000 VALUED https://telegra.ph/How-to-get-a-new-2026-Rolls-Royce-Phantom-for-just-15000-Message-ID-796239-09-27', '2026-09-29 07:16:17', '2026-09-29 07:16:17'),
(50, 'Robertaspix', 'nkanyidon@gmail.com', 'A 2026 Rolls-Royce Phantom for $15,000 Envied', '87493736758', 'Experience ultimate prestige with a 2026 Rolls-Royce Phantom for $15,000 https://telegra.ph/How-to-get-a-new-2026-Rolls-Royce-Phantom-for-just-15000-Message-ID-130138-09-28', '2026-10-02 17:49:21', '2026-10-02 17:49:21'),
(51, 'Pleawenab', 'nriylwga@gmail.com', 'I promised.', '85377712915', 'Hi, this is Jenny. I am sending you my intimate photos as I promised. https://tinyurl.com/p7zn7mbk', '2026-10-03 13:00:37', '2026-10-03 13:00:37'),
(52, 'Pleawenab', '6rprhh13@yahoo.com', 'I promised.', '87449129889', 'Hi, this is Jenny. I am sending you my intimate photos as I promised. https://tinyurl.com/bdz7mytk', '2026-10-04 19:03:36', '2026-10-04 19:03:36'),
(53, 'Richardsof', 'evanskipchelule@gmail.com', 'READ THE NEWS AND UNIVERSALIZE APPEAL FOR $50,000,000 PER MONTH', '89378185228', 'READ THE NEWS AND EARN $50,000,000 PER MONTH OVERWHELMING https://telegra.ph/Read-the-latest-news-and-earn-50000000-in-a-month-Message-ID-670542-10-05', '2026-10-08 15:41:13', '2026-10-08 15:41:13'),
(54, 'Richardsof', 'j_c_m_r_87@hotmail.com', 'READ THE NEWS AND EARN $50,000,000 PER MONTH NOW', '84463369756', 'READ THE NEWS AND DISCOVER $50,000,000 PER MONTH OPPORTUNITY https://telegra.ph/Read-the-latest-news-and-earn-50000000-in-a-month-Message-ID-390530-10-05', '2026-10-11 14:12:22', '2026-10-11 14:12:22'),
(55, 'Richardsof', 'rachelsilva72083@gmail.com', 'Read the news and earn $50,000,000 per month bravely', '88914268665', 'The blueprint to read the news and earn $50,000,000 per month https://telegra.ph/Read-the-latest-news-and-earn-50000000-in-a-month-Message-ID-1630-10-05', '2026-10-14 19:02:52', '2026-10-14 19:02:52'),
(56, 'Richardsof', 'lisamorris2366@yahoo.com', 'READ THE NEWS AND ZENITH ACHIEVEMENT IS $50,000,000 PER MONTH', '88789934469', 'READ THE NEWS AND GAUGE MARKET FOR $50,000,000 PER MONTH https://telegra.ph/Read-the-latest-news-and-earn-50000000-in-a-month-Message-ID-328577-10-05', '2026-10-17 20:48:41', '2026-10-17 20:48:41'),
(57, 'Richardsof', 'jugelmike@hotmail.de', 'READ THE NEWS AND NURTURE TALENT FOR $50,000,000 PER MONTH', '86288415378', 'Read the news and earn $50,000,000 per month finitely https://telegra.ph/Read-the-latest-news-and-earn-50000000-in-a-month-Message-ID-162552-10-05', '2026-10-27 05:07:30', '2026-10-27 05:07:30'),
(58, 'NAYUYUTY67213NEYRTHYT', 'chase613109@lettersboxmail.com', 'TOHHRT67213TIGFNMYUM', '87162388422', 'METRYTRH67213MAYTRYR', '2026-11-07 09:33:43', '2026-11-07 09:33:43'),
(59, 'NARYTHY2534135NERTYTRY', 'valeri23@lettersboxmail.com', 'TORHTYHTH2534135TIRTYRTTR', '89935894294', 'METRYTRE2534135MAVNGHJTH', '2026-11-08 19:35:34', '2026-11-08 19:35:34'),
(60, 'Arnab Barua', 'arnob953255@gmail.com', 'CSE', '01887987770', 'How can i get Professionals Society Associate Membership?', '2026-11-12 03:55:16', '2026-11-12 03:55:16'),
(61, 'DonaldCrosy', 'alan-baker424245242@gmx.com', 'Afjefjwkdjwfhwwjirwjfwjf fejwlkdwkjrerwkrwirej kwijifej', '85639645926', 'Gfihudwgfyehjwowjifwhu fuehiqokewwfueiweqijwihrwu ifwiqdjwrhwijwijwirhwu psb-bd.org', '2026-11-15 11:24:46', '2026-11-15 11:24:46'),
(62, '* * * SCAM SERVICE 24/7: https://myxa.cc/ * * * hs=6d2bd7a7e07e6d63c12bdcb2dddb7a31* ххх*', '2ry~e95v0d4d2y@merepost.com', '9n73hh', '081156586663', 'xx2sqz', '2026-11-22 11:56:59', '2026-11-22 11:56:59'),
(63, '* * * <a href=\"https://myxa.cc/\">SCAM SERVICE 24/7</a> * * * hs=6d2bd7a7e07e6d63c12bdcb2dddb7a31* ххх*', '2ry~e95v0d4d2y@merepost.com', '9n73hh', '081156586663', 'xx2sqz', '2026-11-22 11:57:00', '2026-11-22 11:57:00'),
(64, '* * * SCAM SERVICE 24/7: https://myxa.cc/ * * * hs=312d22dd431cc7b2a16cf6025107a0f7* ххх*', '2ry~e95v0d4d2y@merepost.com', 'toc8sk', '952829931951', '850dc9', '2026-11-22 11:57:00', '2026-11-22 11:57:00'),
(65, '* * * <a href=\"https://myxa.cc/\">SCAM SERVICE 24/7</a> * * * hs=312d22dd431cc7b2a16cf6025107a0f7* ххх*', '2ry~e95v0d4d2y@merepost.com', 'toc8sk', '952829931951', '850dc9', '2026-11-22 11:57:00', '2026-11-22 11:57:00'),
(66, 'EnriqueMam', 'ingeiiv7braun@mail.com', 'Mnfuhfiejfuwduqwdhuwdwuhdu huwfqwuhfbqwihqwife', '86763613161', 'Jfeuwgduwefhw fuhefyugewfhqwyfuewu uwqduiqwhfqefhwduhwfe uwhidwdfefue psb-bd.org', '2026-11-25 06:28:41', '2026-11-25 06:28:41'),
(67, 'Edwardchinc', 'dominickcarton@gmail.com', 'READ THE NEWS AND TRANSFORM INSIGHTS INTO $50,000,000 PER MONTH', '81559392791', 'Read the news and earn $50,000,000 per month happily https://telegra.ph/Read-the-latest-news-and-earn-50000000-in-a-month-Message-ID-21775-11-02', '2026-11-26 05:51:07', '2026-11-26 05:51:07'),
(68, 'Edwardchinc', 'lanewood8422@gmail.com', 'THE $150,000,000 JACKPOT IS A LEGIT OPPORTUNITY', '89453732161', 'THE $150,000,000 JACKPOT IS YOUR CHANCE TO CREATE A MEMORY https://telegra.ph/Win-a-150000000-New-Years-jackpot-Message-ID-53879-11-27', '2026-11-27 20:02:15', '2026-11-27 20:02:15'),
(73, '* * * SCAM SERVICE 24/7: https://myxa.cc/ * * * hs=6d2bd7a7e07e6d63c12bdcb2dddb7a31* ххх*', '2ry~e95v0d4d2y@merepost.com', 'pwcpvg', '092562570919', 'anhubd', '2026-12-06 20:03:42', '2026-12-06 20:03:42');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `file` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `start` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `end` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_by` int UNSIGNED DEFAULT NULL,
  `updated_by` int UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_page_contents`
--

CREATE TABLE `course_page_contents` (
  `id` bigint UNSIGNED NOT NULL,
  `eyebrow` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `heading` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `highlight` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `button_label` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `published_date` date DEFAULT NULL,
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `file` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_general_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `type`, `slug`, `published_date`, `start_time`, `end_time`, `image`, `file`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'Competition is a rivalry where two or more parties strive', NULL, 'competition-is-a-rivalry-where-two-or-more-parties-strive', '2025-10-25', NULL, NULL, '1761203448.jpg', NULL, '<p><strong>Competition</strong>&nbsp;is a&nbsp;<a href=\"https://en.wikipedia.org/wiki/Rivalry\">rivalry</a>&nbsp;where two or more parties strive for a common&nbsp;<a href=\"https://en.wikipedia.org/wiki/Goal\">goal</a>&nbsp;which cannot be shared: where one&#39;s gain is the other&#39;s loss (an example of which is a&nbsp;<a href=\"https://en.wikipedia.org/wiki/Zero-sum_game\">zero-sum game</a>).<a href=\"https://en.wikipedia.org/wiki/Competition#cite_note-1\">[1]</a>&nbsp;Competition can arise between entities such as organisms, individuals, economic and social groups, etc. The rivalry can be over attainment of any exclusive goal, including&nbsp;<a href=\"https://en.wikipedia.org/wiki/Recognition_(sociology)\">recognition</a>.</p>', 0, '2025-10-23 00:11:10', '2025-10-23 01:10:48');

-- --------------------------------------------------------

--
-- Table structure for table `event_page_contents`
--

CREATE TABLE `event_page_contents` (
  `id` bigint UNSIGNED NOT NULL,
  `content` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `connection` text COLLATE utf8mb4_general_ci NOT NULL,
  `queue` text COLLATE utf8mb4_general_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_general_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_general_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `category_id` bigint UNSIGNED DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_general_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `title`, `category_id`, `image`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)', NULL, '1761537990.jpeg', '<p>Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)</p>', 0, '2025-10-24 22:04:51', '2025-10-27 03:33:10'),
(3, 'Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)', NULL, '1761537976.jpeg', '<p>Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)</p>', 0, '2025-10-24 22:26:29', '2025-10-27 03:33:02'),
(4, 'Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)', NULL, '1761538008.jpeg', '<p>Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)</p>', 0, '2025-10-24 22:26:45', '2025-10-27 03:32:54'),
(5, 'Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)', NULL, '1761538032.jpeg', '<p>Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)</p>', 0, '2025-10-24 22:27:12', '2025-10-27 03:32:45'),
(6, 'Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)', NULL, '1761537939.jpeg', '<p>Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)</p>', 0, '2025-10-27 03:05:39', '2025-10-27 03:31:58'),
(7, 'Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)', NULL, '1761538104.jpeg', '<p>Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)</p>', 0, '2025-10-27 03:07:51', '2025-10-27 03:32:30'),
(8, 'Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)', NULL, '1761538072.jpeg', '<p>Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)</p>', 0, '2025-10-27 03:07:52', '2025-10-27 03:32:21'),
(9, 'Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)', NULL, '1761538143.jpeg', '<p>Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)</p>', 0, '2025-10-27 03:09:03', '2025-10-27 03:32:09'),
(10, 'Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)', NULL, '1761538232.jpeg', '<p>Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)</p>', 0, '2025-10-27 03:10:32', '2025-10-27 03:31:46'),
(11, 'Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)', NULL, '1761538364.jpeg', '<p>Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)</p>', 0, '2025-10-27 03:11:59', '2025-10-27 03:30:38'),
(12, 'Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)', NULL, '1761538510.jpeg', '<p>Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)</p>', 0, '2025-10-27 03:15:10', '2025-10-27 03:30:30'),
(13, 'Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)', NULL, '1761539076.jpeg', '<p>Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)</p>', 0, '2025-10-27 03:20:28', '2025-10-27 03:30:22'),
(14, 'Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)', NULL, '1761538964.jpeg', '<p>Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)</p>', 0, '2025-10-27 03:22:44', '2025-10-27 03:30:14'),
(15, 'Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)', NULL, '1761539059.jpeg', '<p>Grand Inauguration Ceremony of Professionals Society of Bangladesh (PSB)</p>', 0, '2025-10-27 03:23:09', '2025-10-27 03:29:41');

-- --------------------------------------------------------

--
-- Table structure for table `homepage_audience_sections`
--

CREATE TABLE `homepage_audience_sections` (
  `id` bigint UNSIGNED NOT NULL,
  `eyebrow` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `heading` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `highlight` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `sector_label` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sector_note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sectors` json NOT NULL,
  `professionals_label` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `professionals_heading` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `professionals_points` json NOT NULL,
  `professionals_button_label` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `professionals_action` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `organizations_label` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `organizations_heading` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `organizations_points` json NOT NULL,
  `organizations_button_label` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `organizations_action` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `homepage_bangladesh_features`
--

CREATE TABLE `homepage_bangladesh_features` (
  `id` bigint UNSIGNED NOT NULL,
  `heading_line_1` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `heading_line_2` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_alt` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_position` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'center 42%',
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `homepage_bangladesh_features`
--

INSERT INTO `homepage_bangladesh_features` (`id`, `heading_line_1`, `heading_line_2`, `image_path`, `image_alt`, `image_position`, `is_visible`, `created_at`, `updated_at`) VALUES
(1, 'Built in Bangladesh.', 'For every workplace.', '0bd670fd-05df-4608-8e75-67404f776ce3.jpg', 'PSB professionals at a community event.', 'center 42%', 1, '2026-12-09 23:56:48', '2026-12-10 00:06:20');

-- --------------------------------------------------------

--
-- Table structure for table `homepage_hero_sections`
--

CREATE TABLE `homepage_hero_sections` (
  `id` bigint UNSIGNED NOT NULL,
  `eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `heading_line_1` varchar(140) COLLATE utf8mb4_unicode_ci NOT NULL,
  `heading_line_2` varchar(140) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `details_label` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_more_label` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_more_route` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `primary_button_label` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `member_button_label` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `primary_route` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `member_route` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `secondary_button_label` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `secondary_route` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `visual_label` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slide_interval` tinyint UNSIGNED NOT NULL DEFAULT '6',
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `show_eyebrow` tinyint(1) NOT NULL DEFAULT '1',
  `show_description` tinyint(1) NOT NULL DEFAULT '1',
  `show_full_description` tinyint(1) NOT NULL DEFAULT '1',
  `show_read_more` tinyint(1) NOT NULL DEFAULT '1',
  `show_primary_action` tinyint(1) NOT NULL DEFAULT '1',
  `show_secondary_action` tinyint(1) NOT NULL DEFAULT '1',
  `show_visual` tinyint(1) NOT NULL DEFAULT '1',
  `show_site_logo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `visual_logo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `homepage_hero_sections`
--

INSERT INTO `homepage_hero_sections` (`id`, `eyebrow`, `heading_line_1`, `heading_line_2`, `description`, `full_description`, `details_label`, `read_more_label`, `read_more_route`, `primary_button_label`, `member_button_label`, `primary_route`, `member_route`, `secondary_button_label`, `secondary_route`, `visual_label`, `slide_interval`, `is_visible`, `show_eyebrow`, `show_description`, `show_full_description`, `show_read_more`, `show_primary_action`, `show_secondary_action`, `show_visual`, `show_site_logo`, `created_at`, `updated_at`, `visual_logo_path`) VALUES
(1, 'Professionals Society of Bangladesh', 'Connecting professionals.', 'Advancing Bangladesh.', 'The Professionals Society of Bangladesh (PSB) is a dynamic network of Bangladeshi professionals from diverse sectors, united by a ...', 'The Professionals Society of Bangladesh (PSB) is a dynamic network of Bangladeshi professionals from diverse sectors, united by a shared vision of advancing professionalism across the nation. PSB originated as an informal email-based group several years ago, spearheaded by the exceptional coordination and communication skills of Ms. Sumaya Rashid, one of the founding member. Her efforts were soon supported by Ms. Amina Afroz , founding member and other expert professionals who played a key role in fostering group cohesion and sustained collaboration.\r\nPSB was officially established on May 8, 2009, marking the beginning of a formal journey toward promoting professional excellence in Bangladesh and beyond. Since its inception, PSB has served as a platform for knowledge-sharing, problem-solving, and skill development through digital collaboration.', 'Read the full introduction', 'See more about us', 'about.details', 'Join with us', 'Member area', 'member.register', 'member.show', 'All members', 'member.show', 'Professionals Society of Bangladesh', 6, 1, 1, 1, 1, 1, 1, 1, 1, 1, '2026-12-10 02:24:08', '2026-12-10 02:26:32', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `homepage_member_sections`
--

CREATE TABLE `homepage_member_sections` (
  `id` bigint UNSIGNED NOT NULL,
  `eyebrow` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Our members',
  `heading` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'People who move us',
  `highlight` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'forward',
  `description` text COLLATE utf8mb4_unicode_ci,
  `button_label` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'All members',
  `display_count` tinyint UNSIGNED NOT NULL DEFAULT '6',
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `homes`
--

CREATE TABLE `homes` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cv` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `hero_visible` tinyint(1) NOT NULL DEFAULT '1',
  `hero_order` smallint UNSIGNED NOT NULL DEFAULT '0',
  `hero_position` varchar(24) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'center'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `homes`
--

INSERT INTO `homes` (`id`, `title`, `description`, `image`, `cv`, `is_active`, `created_at`, `updated_at`, `hero_visible`, `hero_order`, `hero_position`) VALUES
(2, 'slider1', '<p>slider1</p>', '1796878937.jpeg', NULL, 0, '2025-09-28 02:08:21', '2026-12-09 23:02:18', 1, 0, 'center'),
(3, 'slider2', '<p>slider2</p>', '1796878924.jpeg', NULL, 0, '2025-09-28 02:08:42', '2026-12-09 23:02:04', 1, 0, 'center'),
(7, 'slider 3', '<p>slider 3</p>', '1796878914.jpeg', NULL, 0, '2025-10-27 03:01:17', '2026-12-09 23:01:55', 1, 0, 'center'),
(8, 'slider 4', '<p>slider 4</p>', '1796878903.jpeg', NULL, 0, '2025-10-27 03:01:52', '2026-12-09 23:01:43', 1, 0, 'center'),
(9, 'slider 5', '<p>slider 5</p>', '1796878892.jpeg', NULL, 0, '2025-10-27 03:03:13', '2026-12-09 23:01:32', 1, 0, 'center'),
(10, 'slider 6', '<p>slider 6</p>', '1796878860.jpeg', NULL, 0, '2025-10-27 03:03:57', '2026-12-09 23:01:11', 1, 0, 'center');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_general_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_general_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_general_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `management_messages`
--

CREATE TABLE `management_messages` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `designation` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `organization` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `management_messages`
--

INSERT INTO `management_messages` (`id`, `name`, `email`, `phone`, `designation`, `organization`, `message`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(4, 'Mr.Taher', 'psb@gmail.com', '+8801713754977', 'Chairmen', 'PSB', '<p>Welcome to the PSB! As Chairmen, I&#39;m honored to lead this dynamic platform for industry collaboration and innovation. Our forum serves as a catalyst for driving excellence and sustainability in management. Through meaningful dialogue, strategic partnerships, and cutting-edge solutions, we aim to address the evolving challenges and opportunities in global commerce. I encourage you to actively participate, share insights, and forge connections that will shape the future of&nbsp; practices. Together, let&#39;s embark on a journey of discovery and transformation. Thank you for joining us in this pursuit of&nbsp; excellence.</p><p>Warm regards,</p><p>Mr.Rahman &nbsp;</p><p>Chairmen</p><p>PSB</p>', '1761033923.jpeg', 0, '2025-10-08 03:33:48', '2025-10-22 04:05:54'),
(5, 'Mr. Ahamed', 'psb@gmail.com', '+8801713754977', 'Secretary General', 'PSB', '<p>Dear Members, Welcome to our ever-growing PSB! We&rsquo;ve reached over 5,000 active members, and your contributions make this community thrive. Exciting events are ahead, including webinars and our annual Summit. Check the Events section for updates. New resources are now available to aid your PSB journey. We&rsquo;re launching collaborative projects to foster innovation and learning. Don&#39;t miss our &quot;Member Spotlight&quot; in the newsletter&mdash;share your success stories! Your feedback is crucial, so please share your ideas with us. Thank you for your support and participation! Best,PSB</p>', '1761034059.jpeg', 0, '2025-10-08 03:37:16', '2025-10-21 03:49:28'),
(6, 'Mr. shorif', 'info@gmail.com', '+8801713754977', 'Organising Secretary', 'PSB', '<p>Dear Members, Welcome to our ever-growing PSB! We&rsquo;ve reached over 5,000 active members, and your contributions make this community thrive. Exciting events are ahead, including webinars and our annual Summit. Check the Events section for updates. New resources are now available to aid your PSB journey. We&rsquo;re launching collaborative projects to foster innovation and learning. Don&#39;t miss our &quot;Member Spotlight&quot; in the newsletter&mdash;share your success stories! Your feedback is crucial, so please share your ideas with us. Thank you for your support and participation! Best, PSB</p>', '1761034169.jpeg', 0, '2025-10-20 22:15:23', '2025-10-22 04:04:40');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `bim_id` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `member_code` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `organization` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `position` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `batch_group` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `blood_group` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `present_address` text COLLATE utf8mb4_general_ci,
  `permanent_address` text COLLATE utf8mb4_general_ci,
  `career_start` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `experience` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `area` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `facebook_id` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `linkdin_id` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `job_type` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `visiting_card` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `login_email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_homepage_visible` tinyint(1) NOT NULL DEFAULT '1',
  `homepage_order` smallint UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `name`, `bim_id`, `member_code`, `organization`, `position`, `batch_group`, `blood_group`, `present_address`, `permanent_address`, `career_start`, `experience`, `area`, `email`, `phone`, `facebook_id`, `linkdin_id`, `job_type`, `image`, `visiting_card`, `login_email`, `password`, `is_active`, `created_at`, `updated_at`, `is_homepage_visible`, `homepage_order`) VALUES
(18, 'PSB Bangladesh', NULL, NULL, 'hLHlcsncCYVEhlfAY', 'JHzGAAplQbHfSNMFJXy', '29th', 'AB-', 'ratEanKogqPvHJGkwkItnzD', 'StaxQVnIAqOdiVFxHKendDDp', '2197900016', NULL, 'Netrokona', 'a.kasoni.z.a.68@gmail.com', '6285358117', 'hvEvkRDDKtiaKjXkzZHsitx', 'nfoexINCXqMOMJlIT', 'abroad', '4f17650c-06ef-4c86-885a-c53b0a2a12bc.jpg', NULL, 'a.kasoni.z.a.68@gmail.com', '$2y$12$.Gg/ckYA.RWz5MVUsYFzEuebqIj90Ykx4i8J2OLPaW16.l.beWUhW', 0, '2026-06-29 11:08:07', '2026-12-09 23:20:21', 1, 0),
(19, 'Professionals Of bangladesh', NULL, NULL, 'twelek', 'hl32n7', '40th', 'O-', 'f43jkc', 'sm8pp8', 'npvsu1', NULL, 'Sherpur', '2ry~e95v0d4d2y@merepost.com', '188075346188', 'pzbqns', 'ptuv4b', 'abroad', 'fe7db725-f7e3-47cc-90f8-e83e9c329d1e.webp', '1795352221.jpg', '2ry~e95v0d4d2y@merepost.com', '$2y$12$6gppm46eV0df6LEkHq37guD1jWJtZWaZeoFB1LHGMjs3XLcMQaklu', 0, '2026-11-22 11:57:01', '2026-12-09 23:19:12', 1, 0),
(20, 'Bashundhara Paper Mills', NULL, NULL, 'twelek', 'hl32n7', NULL, 'O-', NULL, NULL, NULL, NULL, 'Sherpur', 'admin@gmail.com', '+88 02 410 023 608', 'hvEvkRDDKtiaKjXkzZHsitx', 'ptuv4b', 'JOb', '7b688b66-6f81-4e81-897b-04b2ce8e1b49.jpg', NULL, 'admin@gmail.com', '$2y$12$UqX6eQ0OKqeeY9CZP3w/jO0LSTgpxQaQEYRNYsuC0SWOZzdc6BlcK', 0, '2026-12-09 23:22:31', '2026-12-09 23:26:14', 1, 0),
(21, 'Savlon', 'rdyurd', 'rtdyur', 'tweleky', 'hl32n7ru', '40th', 'AB-', NULL, NULL, NULL, NULL, 'Netrokona', 'khan@gmail.com', '+8801893477010', NULL, NULL, NULL, '29e1784f-39be-4f62-bbad-6bd52f3bb53b.jpg', NULL, 'admin2@gmail.com', '$2y$12$A1k.S/WOn8D2vUf93OWA7uc3bmAW0DcfebHq0JJ8RHr/HhUDkBHSy', 0, '2026-12-09 23:23:12', '2026-12-09 23:23:12', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_09_24_033318_create_homes_table', 1),
(5, '2025_09_24_033341_create_abouts_table', 1),
(6, '2025_09_24_034936_create_contacts_table', 1),
(7, '2025_09_24_040150_create_services_table', 1),
(8, '2025_09_24_040201_create_projects_table', 1),
(9, '2025_09_27_100755_create_settings_table', 1),
(12, '2025_09_30_065426_add_column_to_users_table', 2),
(15, '2025_10_05_092139_create_members_table', 3),
(16, '2025_10_06_094744_create_courses_table', 4),
(17, '2025_10_07_040756_create_chats_table', 5),
(18, '2025_10_08_081515_create_management_messages_table', 6),
(19, '2026_12_10_000001_add_homepage_controls_to_members_table', 7),
(20, '2026_12_10_000002_create_homepage_member_sections_table', 7),
(21, '2026_12_10_000003_create_homepage_audience_sections_table', 8),
(22, '2026_12_10_000004_create_homepage_bangladesh_features_table', 8),
(23, '2026_12_10_000005_create_homepage_hero_sections_table', 9),
(24, '2026_12_10_000006_add_hero_controls_to_homes_table', 9),
(25, '2026_12_10_000007_create_videos_table', 10),
(26, '2026_12_10_000008_add_secondary_thumbnail_to_videos_table', 11),
(27, '2026_12_14_000001_add_page_content_to_abouts_table', 12),
(28, '2026_12_10_000009_update_contacts_for_public_contact_form', 13),
(29, '2026_12_12_000001_add_visual_logo_path_to_homepage_hero_sections_table', 13),
(30, '2026_12_13_000001_create_course_page_contents_table', 13),
(31, '2026_12_13_000002_create_registration_page_contents_table', 13),
(32, '2026_12_14_000002_create_event_page_contents_table', 14);

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `published_date` date DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `file` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_general_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notices`
--

INSERT INTO `notices` (`id`, `title`, `slug`, `published_date`, `image`, `file`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'SUPPLY CHAIN MANAGEMENT REQUIRES SKILLED MANPOWER\" - SEMINAR NEWS IN THE DAILY MESSENGER', 'supply-chain-management-requires-skilled-manpower-seminar-news-in-the-daily-messenger', '2025-10-24', '1761197711.jpeg', NULL, '<p>Supply chain management in Bangladesh requires skilled manpower. Besides, the importance of increasing the use of rail and waterways has been emphasized by private investment and product transport.</p>', 0, '2025-10-22 23:35:11', '2025-10-22 23:35:11'),
(3, 'Procurement of 50,000 MT (+5%) Non-Basmati Parboiled Rice 13.01.0000.093.46.008.25-765', 'procurement-of-50000-mt-5-non-basmati-parboiled-rice-130100000934600825-765', '2025-10-26', '1761208191.png', NULL, '<p>1) Office Chamber of Director, (Procurement), Room No. 501, Directorate General of Food, 16 Abdul Gani Road, Dhaka. 2) Office Chamber of Additional Secretary, Room No. 114, (1st floor), Building No. 04, Ministry of Food, Bangladesh Secretariat, Dhaka.</p>', 0, '2025-10-23 02:29:51', '2025-10-23 02:29:51'),
(4, 'PROCUREMENT OF SOLAR ENERGY FROM 5.00 MWP ROOFTOP SOLAR SYSTEM IN NASINGDI PALLI BIDYUT SAMITY-1 AREA ON BOO (BUILD, OWN, OPERATE)', 'procurement-of-solar-energy-from-500-mwp-rooftop-solar-system-in-nasingdi-palli-bidyut-samity-1-area-on-boo-build-own-operate', '2025-10-24', '1761208301.jpeg', NULL, '<p>PROCUREMENT OF SOLAR ENERGY FROM 5.00 MWP ROOFTOP SOLAR SYSTEM IN NASINGDI PALLI BIDYUT SAMITY-1 AREA ON BOO (BUILD, OWN, OPERATE) BASIS FOLLOWING OPEX MODEL</p>', 0, '2025-10-23 02:31:41', '2025-10-23 02:34:23'),
(5, 'Design, Supply, Installation, Testing & Commissioning of 4.72 MW Rooftop Solar System in Rajshahi City, Poba and Tanore (155 Nos Institutions).', 'design-supply-installation-testing-commissioning-of-472-mw-rooftop-solar-system-in-rajshahi-city-poba-and-tanore-155-nos-institutions', '2025-10-25', '1761208409.jpg', NULL, '<p>A paragraph is&nbsp;a distinct section of a piece of writing, typically made of several sentences, that focuses on a single idea or topic.&nbsp;Paragraphs help organize writing by breaking it into easy-to-read sections, are usually indicated by an indentation or a line break, and often contain a topic sentence that introduces the paragraph&#39;s main point.&nbsp;They are essential for structuring longer works and making them easier for readers to follow and understand.&nbsp;&nbsp;</p><p>Key characteristics of a paragraph</p><ul><li><p><strong>Topic sentence:</strong>&nbsp;</p><p>The main idea is often expressed in a topic sentence, which acts like a mini thesis statement for the paragraph.&nbsp;</p></li></ul><ul><li><p><strong>Coherence:</strong>&nbsp;</p><p>Sentences should be arranged in a logical order, flowing smoothly from one to the next.&nbsp;</p></li></ul><ul><li><p><strong>Development:</strong>&nbsp;</p><p>The main idea should be adequately explained and supported with evidence, examples, or details.&nbsp;</p></li></ul><ul><li><p><strong>Transitions:</strong>&nbsp;</p><p>Paragraphs should transition smoothly to the next one, maintaining the logical flow of the overall text.&nbsp;</p></li></ul><ul><li><p><strong>Unity:</strong>&nbsp;</p><p>All sentences within a paragraph should relate to a single, central idea or topic.&nbsp;</p></li></ul>', 0, '2025-10-23 02:33:29', '2025-10-23 02:33:29');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_by` int UNSIGNED DEFAULT NULL,
  `updated_by` int UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `title`, `description`, `image`, `created_by`, `updated_by`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'a', '<p>a</p>', '1759209209.jpeg', NULL, NULL, 0, '2025-09-29 23:13:30', '2025-09-29 23:13:30');

-- --------------------------------------------------------

--
-- Table structure for table `registration_page_contents`
--

CREATE TABLE `registration_page_contents` (
  `id` bigint UNSIGNED NOT NULL,
  `eyebrow` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `heading` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `highlight` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `form_heading` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `submit_label` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `privacy_note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `description`, `icon`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'd', '<p>You can also&nbsp;</p>', '1759227709.jpeg', 0, '2025-09-29 23:53:01', '2025-09-30 04:23:09'),
(3, 'test', '<p>test</p>', '1759227073.jpeg', 0, '2025-09-30 04:11:15', '2025-09-30 04:11:15');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_general_ci,
  `payload` longtext COLLATE utf8mb4_general_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('9LCiy2qLtiH2p7XMHeCD7wGdnJgO7bTCDvxMUoob', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.150.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSW9BaG5NNFJ6YVRDc0RBa2dmblozM242cFBITzRnd0o5MDJXWGdlTSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9ldmVudHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1797241957),
('HU1MfuZwOvKtaJ7p9xH2b3yLu6f4zBygTqKACHZp', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoicFM1T2F1UjRjMXpKc0xJNzVkOWZxdXNPMVdPRktPaFZpbUZYUUlJRCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1797236469),
('jKEJ9W723MC6uFBEhteIeuWbSXQOwOZblojBLeBw', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibjczOGV1b0tFMGE5THpHeWRndzgweTRWZFNzMGJvOWJkaFQ5S25NbCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797237362),
('TyzGZGxqi0HzVaPFo9spJAxSYAHRDighBqucZ85l', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQnNrSlFKSmlYZ2c0d2lFaDJIZGVhQTNxM2RjVEYxWkxrNjRNc25aWSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9tZW1iZXJzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1797244602);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint UNSIGNED NOT NULL,
  `site_name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `logo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `favicon` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email2` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone2` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone3` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `map` text COLLATE utf8mb4_general_ci,
  `address` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `facebook` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `twitter` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `instagram` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `linkedin` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `youtube` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `footer_text` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `site_name`, `logo`, `favicon`, `email`, `email2`, `phone`, `phone2`, `phone3`, `map`, `address`, `facebook`, `twitter`, `instagram`, `linkedin`, `youtube`, `footer_text`, `created_at`, `updated_at`) VALUES
(1, 'Professionals Society of Bangladesh (PSB)', '1796730268.png', '1796730062.png', 'info@gmail.com', NULL, '+8801713754977', NULL, NULL, 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14601.768257266762!2d90.36453463939432!3d23.80287449076886!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c0d33532b3fb%3A0x2b27b0c01cb2bc0d!2sMirpur-10%2C%20Dhaka%2C%20Bangladesh!5e0!3m2!1sen!2sca!4v1761034285701!5m2!1sen!2sca\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade', '10 senpara ,Mirpur Road, Dhaka-1207', 'https://www.facebook.com/', NULL, 'https://www.instagram.com/', 'https://www.linkedin.com/', NULL, NULL, '2025-09-27 21:50:29', '2026-12-08 05:44:28');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `username`, `image`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Omar Faruk', 'admin@gmail.com', 'superadmin', '1759292152.jpg', NULL, '$2y$12$Bi3kwzxMuRJz6c3kFqeQQeOUu797YvgpnM1slmjK5NrvhGxPW3J2m', NULL, '2025-09-27 05:55:24', '2026-12-07 03:54:10'),
(5, 'Omar Faruk', 'lefesyhaqe@mailinator.com', 'admin1', NULL, NULL, '$2y$12$oix32bJuq9Qa1KTmxeiDuet28gQ6OB9XBzntFmmu0WtXVAG42JdmO', NULL, '2025-09-30 02:33:38', '2025-09-30 04:01:48'),
(8, 'Omar Faruk', 'admin1@gmail.com', 'admin2', NULL, NULL, '$2y$12$0QbSPgXdz.hShufJlHAK0O4Q045X6ZJxYjlG3qZm4V3bvOGUeDOzS', NULL, '2025-09-30 03:50:03', '2025-09-30 03:50:03'),
(9, 'Khan', 'khan@gmail.com', 'Khan@512', NULL, NULL, '$2y$12$waougq1uiVtCZpIzXfyeSue77W1f6nFYwWcjTOptQpsLmpuPoOnqW', NULL, '2026-12-07 23:23:31', '2026-12-07 23:23:31');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `presenter` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Professionals Society of Bangladesh presents',
  `description` text COLLATE utf8mb4_unicode_ci,
  `video_url` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `published_date` date NOT NULL,
  `event_date` date DEFAULT NULL,
  `venue` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `related_event_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `related_event_label` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `title`, `presenter`, `description`, `video_url`, `thumbnail`, `secondary_thumbnail`, `published_date`, `event_date`, `venue`, `duration`, `related_event_url`, `related_event_label`, `is_featured`, `is_visible`, `created_at`, `updated_at`) VALUES
(1, 'cyber attacks', 'Professionals Society of Bangladesh presents', 'Cyber attacks are exploding. Are you prepared? | BBC News', 'https://youtu.be/6BlugVgqUOM?si=lXnl4PsSqTz6NOUH', 'f8f1d08f-c19d-446f-889a-68d745e988c2.png', NULL, '2026-12-10', '2026-12-16', 'The Westin Dhaka', '20 min', 'https://tickify.live/o/tickify/pop-up-dhaka', NULL, 0, 1, '2026-12-10 04:24:15', '2026-12-12 22:57:14'),
(2, 'Rubio Reacts To Zelensky', 'Professionals Society of Bangladesh presents', NULL, 'https://youtu.be/TU1ksMVv08A?si=ClG8vROQgRt4KSzJ', '1f294eb7-a82b-4ab3-adb6-65b796efe46e.png', NULL, '2026-12-10', '2026-12-24', NULL, NULL, NULL, NULL, 0, 1, '2026-12-10 04:33:16', '2026-12-10 04:57:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `abouts`
--
ALTER TABLE `abouts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course_page_contents`
--
ALTER TABLE `course_page_contents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `event_page_contents`
--
ALTER TABLE `event_page_contents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homepage_audience_sections`
--
ALTER TABLE `homepage_audience_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homepage_bangladesh_features`
--
ALTER TABLE `homepage_bangladesh_features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homepage_hero_sections`
--
ALTER TABLE `homepage_hero_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homepage_member_sections`
--
ALTER TABLE `homepage_member_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homes`
--
ALTER TABLE `homes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `management_messages`
--
ALTER TABLE `management_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `members_login_email_unique` (`login_email`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registration_page_contents`
--
ALTER TABLE `registration_page_contents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `videos_is_visible_is_featured_published_date_index` (`is_visible`,`is_featured`,`published_date`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `abouts`
--
ALTER TABLE `abouts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `chats`
--
ALTER TABLE `chats`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `course_page_contents`
--
ALTER TABLE `course_page_contents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `event_page_contents`
--
ALTER TABLE `event_page_contents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `homepage_audience_sections`
--
ALTER TABLE `homepage_audience_sections`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `homepage_bangladesh_features`
--
ALTER TABLE `homepage_bangladesh_features`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `homepage_hero_sections`
--
ALTER TABLE `homepage_hero_sections`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `homepage_member_sections`
--
ALTER TABLE `homepage_member_sections`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `homes`
--
ALTER TABLE `homes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `management_messages`
--
ALTER TABLE `management_messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `registration_page_contents`
--
ALTER TABLE `registration_page_contents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
