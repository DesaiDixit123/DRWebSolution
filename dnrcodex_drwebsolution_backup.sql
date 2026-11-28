-- MySQL dump 10.13  Distrib 9.6.0, for macos15.7 (arm64)
--
-- Host: 127.0.0.1    Database: drwebsolution
-- ------------------------------------------------------
-- Server version	9.6.0

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admins` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admins_username_unique` (`username`),
  UNIQUE KEY `admins_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES (1,'admin','admin@gmail.com','$2y$12$dVJrOfp0eGdYWyrnx63QcO/fLHkK89Yi8mdKbKwqejD3z05K1LK.u','2025-08-29 05:44:35','2026-07-06 17:28:30');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blogs`
--

DROP TABLE IF EXISTS `blogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `blogs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `seo_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_description` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blogs_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blogs`
--

LOCK TABLES `blogs` WRITE;
/*!40000 ALTER TABLE `blogs` DISABLE KEYS */;
INSERT INTO `blogs` VALUES (1,'Building a 3-App Ride-Booking Ecosystem with Flutter: Lessons from BamBam Cabs','building-3-app-ride-booking-ecosystem-bambam-cabs','<p>Shipping a single mobile app is straightforward; orchestrating three synchronized production apps — User, Partner, and Driver — under one reliable backend is where real engineering discipline matters. For BamBam Cabs, DnrCodex designed a unified Flutter &amp; REST API architecture that handles intercity bookings, vendor fleet management, and live driver trip workflows cleanly.</p><p>By sharing core UI components, authentication layers, and real-time push notification pipelines across all three apps, we reduced maintenance overhead while keeping every role-specific screen fast and intuitive on everyday Android devices.</p>','https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_user_1.png',1,'Building a 3-App Ride-Booking Ecosystem with Flutter | DnrCodex','How DnrCodex engineered the BamBam Cabs User, Partner, and Driver Flutter apps.',1,'2026-11-24 19:52:48','2026-11-24 19:52:48',NULL),(2,'Real-Time Messaging & HD Calling in Flutter: Inside ChatNest Mobile App','real-time-messaging-hd-calling-flutter-chatnest','<p>Modern communication apps are judged within seconds by message delivery speed, call stability, and battery efficiency. While building ChatNest Mobile App, our team focused on low-latency messaging, reliable background push notifications, and frictionless OTP onboarding.</p><p>We paired an optimized Flutter frontend with scalable backend APIs so 1-to-1 chats, group rooms, and HD audio/video calls remain responsive even on fluctuating mobile networks.</p>','https://res.cloudinary.com/dvappeqip/image/upload/v1795760016/Project-Portfolio/flutter/chatnest_1.jpg',1,'Real-Time Messaging & HD Calling in Flutter | DnrCodex','Engineering architecture behind ChatNest Mobile App built by DnrCodex.',1,'2026-11-20 19:52:48','2026-11-20 19:52:48',NULL),(3,'Multilingual Digital Media at Scale: How We Engineered Khushi Times','multilingual-digital-media-flutter-khushi-times','<p>Publishing breaking news in Gujarati, Hindi, and English alongside video highlights and a Daily E-Paper requires careful typography, smart caching, and fast image delivery. For Khushi Times, DnrCodex built a clean Flutter reader experience with OTP sign-in, category feeds, and smooth E-Paper browsing.</p><p>Caching frequent headlines and optimizing media payloads cut load times dramatically, allowing readers to switch languages and read daily editions smoothly across devices.</p>','https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/khushitimes_1.png',1,'Multilingual News & E-Paper App Engineering | DnrCodex','How DnrCodex engineered the Khushi Times multilingual Flutter news app.',1,'2026-11-15 19:52:48','2026-11-15 19:52:48',NULL),(4,'Designing Dual-App Marketplaces: User & Partner Workflows in BookWithKhushi & Vedikvani','designing-dual-app-marketplaces-bookwithkhushi-vedikvani','<p>Service marketplaces thrive when both customers and partners get purpose-built tools. Across BookWithKhushi and Vedikvani, DnrCodex engineered dedicated User and Partner Flutter apps backed by shared booking, consultation, and payout APIs.</p><p>Separating customer discovery from vendor scheduling and availability controls prevents cluttered interfaces and helps partners respond to live inquiries faster.</p>','https://res.cloudinary.com/dvappeqip/image/upload/v1795760019/Project-Portfolio/flutter/bookwithkhushi_user_1.png',1,'Designing Dual-App Marketplaces in Flutter | DnrCodex','Lessons from building User & Partner apps for BookWithKhushi and Vedikvani.',1,'2026-11-09 19:52:48','2026-11-09 19:52:48',NULL),(5,'Modern HRMS & Enterprise Portals: Streamlining Teams with WorkNest Pro & Policy Expert','modern-hrms-enterprise-portals-worknest-policy-expert','<p>Growing companies lose hours every week to manual attendance sheets, scattered policy renewals, and disconnected spreadsheets. With WorkNest Pro (HRMS) and Policy Expert (User &amp; Agent Apps), DnrCodex delivered mobile-first internal tools that automate attendance tracking, leave approvals, and client portfolio management.</p><p>Clear role-based permissions, clean dashboards, and reliable API sync ensure teams adopt the software from day one.</p>','https://res.cloudinary.com/dvappeqip/image/upload/v1795760020/Project-Portfolio/flutter/worknest_pro_1.png',1,'Modern HRMS & Enterprise Software Engineering | DnrCodex','How DnrCodex builds custom HRMS, CRM, and enterprise apps like WorkNest Pro.',1,'2026-11-02 19:52:48','2026-11-02 19:52:48',NULL),(6,'Technical SEO & Performance Engineering for Growing Businesses in India','technical-seo-performance-engineering-indian-businesses','<p>A great website only drives revenue when customers can actually find it on Google and load it instantly on mobile. At DnrCodex, we combine clean Laravel, React, and Python Django engineering with technical SEO — semantic headings, fast Core Web Vitals, schema markup, local Ahmedabad &amp; Gujarat SEO, and conversion-focused landing pages.</p><p>When engineering and digital marketing work together from day one, businesses see stronger organic rankings, lower ad costs, and higher-quality inquiries.</p>','/images/hero-workstation.jpg',1,'Technical SEO & Digital Marketing Playbook | DnrCodex','How DnrCodex combines fast full-stack engineering with technical SEO and digital marketing.',1,'2026-10-27 19:52:48','2026-10-27 19:52:48',NULL);
/*!40000 ALTER TABLE `blogs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `client_project_histories`
--

DROP TABLE IF EXISTS `client_project_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `client_project_histories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `project_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `project_description` text COLLATE utf8mb4_unicode_ci,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('Pending','Ongoing','Completed','On Hold') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `budget` decimal(10,2) DEFAULT NULL,
  `amount_received` decimal(10,2) DEFAULT NULL,
  `assigned_team` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `technologies_used` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `feedback` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `client_project_histories_client_id_foreign` (`client_id`),
  CONSTRAINT `client_project_histories_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `client_project_histories`
--

LOCK TABLES `client_project_histories` WRITE;
/*!40000 ALTER TABLE `client_project_histories` DISABLE KEYS */;
INSERT INTO `client_project_histories` VALUES (1,2,'dfjkekmn','dsfvjsdfvjn','2025-10-25','2025-10-31','Pending',40000.00,40000.00,'esdfsscv','dsfvvvfqefv','wrrfwrfw','2025-10-24 18:55:33','2025-10-24 18:55:33');
/*!40000 ALTER TABLE `client_project_histories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clients`
--

DROP TABLE IF EXISTS `clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alternate_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gst_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'India',
  `pincode` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `industry` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_person` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `designation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `client_photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clients_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clients`
--

LOCK TABLES `clients` WRITE;
/*!40000 ALTER TABLE `clients` DISABLE KEYS */;
INSERT INTO `clients` VALUES (1,'Mehul Parmar','fgfvhgfg@gmail.com','9737080195',NULL,NULL,NULL,'rfvghjmk,l.;,ihuytredrgtbjk,lihyu6tr54`','Ahmedabad','Gujarat','IN','382350',NULL,NULL,NULL,NULL,1,NULL,NULL,NULL,NULL,'2025-08-29 06:11:22','2025-08-29 06:11:22',NULL),(2,'Abhishek','Abheshek@gmail.com','7485965263',NULL,NULL,NULL,'Delhi','Delhi','Delhi','India','382350',NULL,NULL,NULL,NULL,1,NULL,'clients/Us7pOPJVWAKR1WGZm58A5MjIEiDW0eCJBztNwQLw.png',NULL,NULL,'2025-10-24 18:40:11','2025-10-24 18:40:11',NULL),(3,'sadgchbsc','gqhaefcghhb@gmail.com','4152637485',NULL,NULL,NULL,'sfcd','addscad','wfvwdvsc`','India','382350',NULL,NULL,NULL,NULL,1,NULL,'clients/x9PYAMi6uSGIp6XXR3QBCS2ZUDYEwANloheJtdwj.jpg',NULL,NULL,'2025-10-24 18:42:35','2025-10-24 18:42:35',NULL),(4,'webhdchbh','qwhbdcbhbh@gmail.com','7485965263',NULL,NULL,NULL,'sbsndvbncb','sbadcbb','sbdjvbnbn','India','748596',NULL,NULL,NULL,NULL,1,NULL,'storage/clients/1761351528.jpeg',NULL,NULL,'2025-10-24 18:48:48','2025-10-24 18:48:48',NULL),(5,'Dixihbbsd','sjdavnj@gmail.com','7485964152',NULL,'njasdcjn',NULL,'asghdchbaschbd',NULL,NULL,'India',NULL,NULL,NULL,NULL,NULL,1,'wabhSCAhbcahb','storage/clients/1770546277.png',NULL,NULL,'2026-02-08 04:54:37','2026-02-08 04:54:37',NULL);
/*!40000 ALTER TABLE `clients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `completedProjects`
--

DROP TABLE IF EXISTS `completedProjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `completedProjects` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `service_id` bigint unsigned DEFAULT NULL,
  `sub_service_id` bigint unsigned DEFAULT NULL,
  `client_id` bigint unsigned DEFAULT NULL,
  `project_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `github_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gallery_images` json DEFAULT NULL,
  `apps_data` json DEFAULT NULL,
  `video` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `technologies` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `status` enum('completed','ongoing','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'completed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `completedprojects_slug_unique` (`slug`),
  KEY `completedprojects_service_id_foreign` (`service_id`),
  KEY `completedprojects_sub_service_id_foreign` (`sub_service_id`),
  KEY `completedprojects_client_id_foreign` (`client_id`),
  CONSTRAINT `completedprojects_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE SET NULL,
  CONSTRAINT `completedprojects_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL,
  CONSTRAINT `completedprojects_sub_service_id_foreign` FOREIGN KEY (`sub_service_id`) REFERENCES `subservices` (`id`) ON DELETE SET NULL,
  CONSTRAINT `completedprojects_chk_1` CHECK (json_valid(`technologies`))
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `completedProjects`
--

LOCK TABLES `completedProjects` WRITE;
/*!40000 ALTER TABLE `completedProjects` DISABLE KEYS */;
INSERT INTO `completedProjects` VALUES (1,'ChatNest Mobile App','chatnest-mobile-app',2,NULL,NULL,'https://play.google.com/store/apps/details?id=com.festumevento.cochat',NULL,'https://res.cloudinary.com/dvappeqip/image/upload/v1795760016/Project-Portfolio/flutter/chatnest_1.jpg','[\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760016/Project-Portfolio/flutter/chatnest_1.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760016/Project-Portfolio/flutter/chatnest_2.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760016/Project-Portfolio/flutter/chatnest_3.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760016/Project-Portfolio/flutter/chatnest_4.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760016/Project-Portfolio/flutter/chatnest_5.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760016/Project-Portfolio/flutter/chatnest_6.jpg\"]','[{\"name\": \"ChatNest App\", \"screenshots\": [\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760016/Project-Portfolio/flutter/chatnest_1.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760016/Project-Portfolio/flutter/chatnest_2.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760016/Project-Portfolio/flutter/chatnest_3.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760016/Project-Portfolio/flutter/chatnest_4.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760016/Project-Portfolio/flutter/chatnest_5.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760016/Project-Portfolio/flutter/chatnest_6.jpg\"], \"playStoreUrl\": \"https://play.google.com/store/apps/details?id=com.festumevento.cochat\"}]',NULL,'Cross-platform Flutter messaging and calling app built for instant 1-to-1 chat, group chat, HD audio & video calling, group calls, and secure multimedia sharing.','<p><strong>ChatNest</strong> is a high-performance cross-platform mobile communication app built with <strong>Flutter &amp; Dart</strong> and published on Google Play. Designed for fast, secure, and expressive conversations, it delivers real-time messaging, crystal-clear voice/video calling, and rich group collaboration on Android and iOS.</p><h3>Core Mobile Features</h3><ul><li><strong>Real-Time 1-on-1 &amp; Group Chat:</strong> Instant messaging with typing status, read receipts, push notifications, and scalable group rooms.</li><li><strong>HD Audio, Video &amp; Group Calls:</strong> Low-latency 1-on-1 and multi-participant audio/video calls optimized for mobile networks.</li><li><strong>Rich Media &amp; Privacy:</strong> Seamless photo/video/document sharing, interactive polls, and privacy-first encrypted communication.</li></ul><h3>Tech Stack</h3><ul><li><strong>Mobile:</strong> Flutter, Dart, WebSockets / Socket.IO, WebRTC, Firebase Push Notifications, and REST APIs.</li></ul>','[\"Flutter\",\"Android & iOS\",\"REST API\"]','completed','2026-11-27 07:35:43','2026-11-27 19:33:27'),(2,'Khushi Times','khushi-times',2,NULL,NULL,'https://play.google.com/store/apps/details?id=com.khushitimes',NULL,'https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/khushitimes_1.png','[\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/khushitimes_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/khushitimes_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/khushitimes_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/khushitimes_4.png\"]','[{\"name\": \"Khushi Times App\", \"screenshots\": [\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/khushitimes_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/khushitimes_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/khushitimes_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/khushitimes_4.png\"], \"playStoreUrl\": \"https://play.google.com/store/apps/details?id=com.khushitimes\"}]',NULL,'Multilingual Flutter news and digital media app delivering breaking Gujarati, Hindi, and English news, video highlights, and a Daily E-Paper reading experience.','<p><strong>Khushi Times</strong> is a fast, clean digital news and e-paper mobile application built with <strong>Flutter</strong> and live on Google Play. Tailored for modern readers, it brings regional and national news in <strong>Gujarati, Hindi, and English</strong> alongside curated video highlights and an interactive Daily E-Paper reader.</p><h3>Key Capabilities</h3><ul><li><strong>Multilingual News Feed:</strong> Switch effortlessly across Gujarati, Hindi, and English editions with categorized local, national, and trending coverage.</li><li><strong>Daily E-Paper Reader:</strong> Smooth digital newspaper browsing with zoomable edition pages directly inside the mobile app.</li><li><strong>Video Highlights &amp; Alerts:</strong> Short video news digests, bookmarking, and instant breaking-news push alerts.</li></ul><h3>Tech Stack</h3><ul><li><strong>Mobile:</strong> Flutter, Dart, RESTful News CMS APIs, Video Streaming Player, and Firebase Cloud Messaging.</li></ul>','[\"Flutter\",\"Android & iOS\",\"REST API\"]','completed','2026-11-27 07:35:43','2026-11-27 19:33:27'),(3,'Vedikvani (User & Partner Apps)','vedikvani-user-partner-apps',2,NULL,NULL,'https://play.google.com/store/apps/details?id=com.vadikvani',NULL,'https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/vedikvani_user_1.jpg','[\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/vedikvani_user_1.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/vedikvani_user_2.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/vedikvani_user_3.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/vedikvani_user_4.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/vedikvani_user_5.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/vedikvani_partner_1.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760018/Project-Portfolio/flutter/vedikvani_partner_2.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760018/Project-Portfolio/flutter/vedikvani_partner_3.jpg\"]','[{\"name\": \"Vedikvani User\", \"screenshots\": [\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/vedikvani_user_1.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/vedikvani_user_2.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/vedikvani_user_3.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/vedikvani_user_4.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/vedikvani_user_5.jpg\"], \"playStoreUrl\": \"https://play.google.com/store/apps/details?id=com.vadikvani\"}, {\"name\": \"Vedikvani Partner\", \"screenshots\": [\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/vedikvani_partner_1.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760018/Project-Portfolio/flutter/vedikvani_partner_2.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760018/Project-Portfolio/flutter/vedikvani_partner_3.jpg\"], \"playStoreUrl\": \"https://play.google.com/store/apps/details?id=com.vadikvanipartner\"}]',NULL,'Dual-app Flutter Vedic astrology & spiritual companion suite featuring dedicated User App (live astrologer chat/call, Kundali, Panchang, Shop) and Partner App (astrologer consultation & earnings management).','<p><strong>Vedikvani</strong> is a dual-application <strong>Flutter</strong> mobile ecosystem published on Google Play, powering both seekers and verified astrologers in real time. Built as two tightly integrated companion apps — <strong>Vedikvani User</strong> and <strong>Vedikvani Partner</strong> — it delivers live consultations, Vedic astrology tools, and spiritual e-commerce.</p><h3>Two-App Mobile Suite</h3><ul><li><strong>Vedikvani User App:</strong> Instant chat &amp; call consultations with verified astrologers, wallet recharge &amp; per-minute billing, Kundali &amp; Daily Panchang, 12-sign Horoscopes, Puja bookings, and Astro Shop.</li><li><strong>Vedikvani Partner App:</strong> Dedicated astrologer console for toggling online/offline availability, accepting live chat/call consultation requests, reviewing client birth charts, and tracking earnings &amp; payouts.</li></ul><h3>Tech Stack</h3><ul><li><strong>Mobile:</strong> Flutter, Dart, Real-Time Chat &amp; Call SDKs, Wallet &amp; Payment Gateway, Push Notifications, and Multilingual Localization.</li></ul>','[\"Flutter\",\"Android & iOS\",\"REST API\"]','completed','2026-11-27 07:35:43','2026-11-27 19:33:27'),(4,'BookWithKhushi (User & Partner Apps)','bookwithkhushi-user-partner-apps',2,NULL,NULL,'https://play.google.com/store/apps/details?id=com.bookwithkhushi',NULL,'https://res.cloudinary.com/dvappeqip/image/upload/v1795760019/Project-Portfolio/flutter/bookwithkhushi_user_1.png','[\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760019/Project-Portfolio/flutter/bookwithkhushi_user_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760018/Project-Portfolio/flutter/bookwithkhushi_user_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760018/Project-Portfolio/flutter/bookwithkhushi_user_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760018/Project-Portfolio/flutter/bookwithkhushi_user_4.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760018/Project-Portfolio/flutter/bookwithkhushi_user_5.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760018/Project-Portfolio/flutter/bookwithkhushi_user_6.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760020/Project-Portfolio/flutter/bookwithkhushi_partner_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760019/Project-Portfolio/flutter/bookwithkhushi_partner_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760021/Project-Portfolio/flutter/bookwithkhushi_partner_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760020/Project-Portfolio/flutter/bookwithkhushi_partner_4.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760019/Project-Portfolio/flutter/bookwithkhushi_partner_5.png\"]','[{\"name\": \"BookWithKhushi User\", \"screenshots\": [\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760019/Project-Portfolio/flutter/bookwithkhushi_user_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760018/Project-Portfolio/flutter/bookwithkhushi_user_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760018/Project-Portfolio/flutter/bookwithkhushi_user_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760018/Project-Portfolio/flutter/bookwithkhushi_user_4.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760018/Project-Portfolio/flutter/bookwithkhushi_user_5.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760018/Project-Portfolio/flutter/bookwithkhushi_user_6.png\"], \"playStoreUrl\": \"https://play.google.com/store/apps/details?id=com.bookwithkhushi\"}, {\"name\": \"BookWithKhushi Partner\", \"screenshots\": [\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760020/Project-Portfolio/flutter/bookwithkhushi_partner_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760019/Project-Portfolio/flutter/bookwithkhushi_partner_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760021/Project-Portfolio/flutter/bookwithkhushi_partner_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760020/Project-Portfolio/flutter/bookwithkhushi_partner_4.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760019/Project-Portfolio/flutter/bookwithkhushi_partner_5.png\"], \"playStoreUrl\": \"https://play.google.com/store/apps/details?id=com.bookwithkhushipartner\"}]',NULL,'Dual-app Flutter event venue & vendor booking suite featuring a User App for discovering and booking hotels, banquet halls, photographers & event services, and a Partner App for vendors to manage bookings and listings.','<p><strong>BookWithKhushi</strong> is a complete two-app <strong>Flutter</strong> event &amp; venue booking mobile suite live on Google Play. Designed to streamline wedding and event planning on mobile, it pairs a customer-facing booking app with a dedicated partner management app.</p><h3>Two-App Mobile Suite</h3><ul><li><strong>BookWithKhushi User App:</strong> Browse 18+ event categories (Banquet Halls, Resorts, Hotels, Photographers, Decorators, DJs, Makeup Artists, Caterers), filter by location &amp; budget, view packages, and book seamlessly.</li><li><strong>BookWithKhushi Partner App:</strong> Dedicated vendor dashboard to manage venue/service listings, update pricing &amp; availability, receive real-time booking inquiries, and manage customer orders.</li></ul><h3>Tech Stack</h3><ul><li><strong>Mobile:</strong> Flutter, Dart, RESTful Laravel Backend Integration, Push Notifications, and Smooth Multi-Category Filtering.</li></ul>','[\"Flutter\",\"Android & iOS\",\"REST API\"]','completed','2026-11-27 07:35:43','2026-11-27 19:33:27'),(5,'Policy Expert (User & Agent Apps)','policy-expert-user-agent-apps',2,NULL,NULL,'https://play.google.com/store/apps/details?id=com.policyexpert.customerapp',NULL,'https://res.cloudinary.com/dvappeqip/image/upload/v1795760019/Project-Portfolio/flutter/policyexpert_user_1.png','[\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760019/Project-Portfolio/flutter/policyexpert_user_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760019/Project-Portfolio/flutter/policyexpert_user_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760019/Project-Portfolio/flutter/policyexpert_user_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760021/Project-Portfolio/flutter/policyexpert_khushi_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760020/Project-Portfolio/flutter/policyexpert_khushi_2.png\"]','[{\"name\": \"Policy Expert User\", \"screenshots\": [\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760019/Project-Portfolio/flutter/policyexpert_user_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760019/Project-Portfolio/flutter/policyexpert_user_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760019/Project-Portfolio/flutter/policyexpert_user_3.png\"], \"playStoreUrl\": \"https://play.google.com/store/apps/details?id=com.policyexpert.customerapp\"}, {\"name\": \"Khushi Investment Agent\", \"screenshots\": [\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760021/Project-Portfolio/flutter/policyexpert_khushi_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760020/Project-Portfolio/flutter/policyexpert_khushi_2.png\"], \"playStoreUrl\": \"https://play.google.com/store/apps/details?id=com.policyexpert.khushiinvestment\"}]',NULL,'Dual-app Flutter insurance & investment management suite featuring the Policy Expert Customer App for policy tracking & renewals and the Khushi Investment Agent App for advisors.','<p><strong>Policy Expert</strong> is a dual-application <strong>Flutter</strong> insurance and investment suite published on Google Play, simplifying policy management for policyholders and insurance advisors alike.</p><h3>Two-App Mobile Suite</h3><ul><li><strong>Policy Expert User App:</strong> View active Health, Life, Motor, and Travel policies in one place, track upcoming renewal reminders, download policy documents, and request claim assistance directly from mobile.</li><li><strong>Khushi Investment (Agent App):</strong> Purpose-built advisor app enabling agents to manage client policy portfolios, track renewals &amp; leads, and deliver faster customer service on the move.</li></ul><h3>Tech Stack</h3><ul><li><strong>Mobile:</strong> Flutter, Dart, Secure JWT Auth, Document Viewer, Renewal Push Alerts, and REST APIs.</li></ul>','[\"Flutter\",\"Android & iOS\",\"REST API\"]','completed','2026-11-27 07:35:43','2026-11-27 19:33:27'),(6,'WorkNest Pro (HRMS App)','worknest-pro-hrms-app',2,NULL,NULL,'https://play.google.com/store/apps/details?id=com.hrms123.hrmsapp',NULL,'https://res.cloudinary.com/dvappeqip/image/upload/v1795760020/Project-Portfolio/flutter/worknest_pro_1.png','[\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760020/Project-Portfolio/flutter/worknest_pro_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760020/Project-Portfolio/flutter/worknest_pro_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760020/Project-Portfolio/flutter/worknest_pro_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760020/Project-Portfolio/flutter/worknest_pro_4.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760021/Project-Portfolio/flutter/worknest_pro_5.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760021/Project-Portfolio/flutter/worknest_pro_6.png\"]','[{\"name\": \"WorkNest Pro App\", \"screenshots\": [\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760020/Project-Portfolio/flutter/worknest_pro_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760020/Project-Portfolio/flutter/worknest_pro_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760020/Project-Portfolio/flutter/worknest_pro_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760020/Project-Portfolio/flutter/worknest_pro_4.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760021/Project-Portfolio/flutter/worknest_pro_5.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760021/Project-Portfolio/flutter/worknest_pro_6.png\"], \"playStoreUrl\": \"https://play.google.com/store/apps/details?id=com.hrms123.hrmsapp\"}]',NULL,'Complete Flutter HRMS mobile platform simplifying employee attendance tracking, leave requests & approvals, shift schedules, and day-to-day HR management for modern teams.','<p><strong>WorkNest Pro</strong> is an end-to-end <strong>HRMS (Human Resource Management System)</strong> mobile application engineered with <strong>Flutter</strong> and published on Google Play. Built to digitize workforce operations, it gives employees and HR teams instant mobile access to attendance, leave management, and HR records.</p><h3>Core HRMS Capabilities</h3><ul><li><strong>Smart Attendance Tracking:</strong> Daily punch-in / punch-out, attendance logs, monthly summaries, and shift status visibility.</li><li><strong>Leave &amp; Approval Workflows:</strong> Apply for leaves in seconds, check real-time leave balances, and streamline manager approvals with instant notifications.</li><li><strong>Employee Self-Service:</strong> Centralized employee profiles, company announcements, holiday calendars, and transparent HR workflows.</li></ul><h3>Tech Stack</h3><ul><li><strong>Mobile:</strong> Flutter, Dart, Geolocation Attendance, RESTful HRMS APIs, Role-Based Access, and Push Notifications.</li></ul>','[\"Flutter\",\"Android & iOS\",\"REST API\"]','completed','2026-11-27 07:35:43','2026-11-27 19:33:27'),(7,'BamBam Cabs (User, Partner & Driver Apps)','bambam-cabs-user-partner-driver-apps',2,NULL,NULL,'https://play.google.com/store/apps/details?id=com.bambam.user',NULL,'https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_user_1.png','[\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_user_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760021/Project-Portfolio/flutter/bambam_user_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760021/Project-Portfolio/flutter/bambam_user_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_user_4.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760021/Project-Portfolio/flutter/bambam_user_5.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760021/Project-Portfolio/flutter/bambam_user_6.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_partner_1.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_partner_2.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760023/Project-Portfolio/flutter/bambam_partner_3.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_partner_4.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_partner_5.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_partner_6.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_driver_1.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_driver_2.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760023/Project-Portfolio/flutter/bambam_driver_3.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760023/Project-Portfolio/flutter/bambam_driver_4.jpg\"]','[{\"name\": \"BamBam User\", \"screenshots\": [\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_user_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760021/Project-Portfolio/flutter/bambam_user_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760021/Project-Portfolio/flutter/bambam_user_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_user_4.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760021/Project-Portfolio/flutter/bambam_user_5.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760021/Project-Portfolio/flutter/bambam_user_6.png\"], \"playStoreUrl\": \"https://play.google.com/store/apps/details?id=com.bambam.user\"}, {\"name\": \"BamBam Partner\", \"screenshots\": [\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_partner_1.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_partner_2.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760023/Project-Portfolio/flutter/bambam_partner_3.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_partner_4.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_partner_5.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_partner_6.jpg\"], \"playStoreUrl\": \"https://play.google.com/store/apps/details?id=com.bambam.vendor\"}, {\"name\": \"BamBam Driver\", \"screenshots\": [\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_driver_1.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_driver_2.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760023/Project-Portfolio/flutter/bambam_driver_3.jpg\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760023/Project-Portfolio/flutter/bambam_driver_4.jpg\"], \"playStoreUrl\": \"https://play.google.com/store/apps/details?id=com.bambam.driver\"}]',NULL,'Complete 3-app Flutter mobility suite powering BamBam Cabs — dedicated User App for booking rides, Partner (Vendor) App for fleet & booking management, and Driver App for live trip acceptance & navigation.','<p><strong>BamBam Cabs Mobile Suite</strong> is a full-scale <strong>three-application Flutter ecosystem</strong> live on Google Play, coordinating passengers, fleet partners, and drivers seamlessly across India.</p><h3>Three-App Flutter Ecosystem</h3><ul><li><strong>BamBam Cabs User App:</strong> Book One-Way, Round-Trip, Local Rental, and Airport cabs with live route search, transparent pricing, booking history, and instant ride confirmation.</li><li><strong>BamBam Cabs Partner (Vendor) App:</strong> Fleet owners and travel partners can manage vehicles, assign drivers, accept intercity booking requests, and track payouts &amp; trip earnings.</li><li><strong>BamBam Cabs Driver App:</strong> Real-time ride alerts, trip acceptance, pickup/drop navigation, ride status updates, and daily earnings dashboard for drivers on the road.</li></ul><h3>Tech Stack</h3><ul><li><strong>Mobile:</strong> Flutter, Dart, Live Location &amp; Maps Integration, Real-Time Notifications, and Scalable MERN Backend APIs.</li></ul>','[\"Flutter\",\"Android & iOS\",\"REST API\"]','completed','2026-11-27 07:35:43','2026-11-27 19:33:27'),(8,'BamBam Cabs','bambam-cabs',1,NULL,NULL,'https://bambamcabs.com/',NULL,'https://res.cloudinary.com/dvappeqip/image/upload/v1795760023/Project-Portfolio/web/bambamcabs_1.png','[\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760023/Project-Portfolio/web/bambamcabs_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760023/Project-Portfolio/web/bambamcabs_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760023/Project-Portfolio/web/bambamcabs_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760023/Project-Portfolio/web/bambamcabs_4.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760024/Project-Portfolio/web/bambamcabs_5.png\"]',NULL,NULL,'Full-scale pan-India cab booking and car rental ecosystem engineered with 3 dedicated panels — User, Partner (Vendor), and Admin — supporting One-Way, Round-Trip, Local Rental, and Airport transfers across 2,000+ cities.','<p><strong>BamBam Cabs</strong> is a comprehensive intercity and local mobility platform built on the <strong>MERN Stack</strong> (MongoDB, Express.js, React, Node.js). Engineered with a scalable <strong>three-panel architecture (User, Partner/Vendor, and Admin)</strong>, the platform streamlines chauffeur-driven and self-drive cab bookings across 2,000+ cities and 1.5M+ one-way routes with live location detection, transparent fare breakdowns, and instant booking confirmations.</p><h3>Three-Panel Architecture</h3><ul><li><strong>User Panel:</strong> Multi-mode cab search widget (One Way, Round Trip, Local Hourly Rental, Airport Transfers) with From/To autocomplete, pickup date &amp; time selection, transparent pricing, booking history, and verified customer reviews.</li><li><strong>Partner / Vendor Panel:</strong> Dedicated fleet &amp; driver onboarding workflow (<em>Become a Vendor</em>), vehicle &amp; driver profile management, real-time ride allocation tracking, and transparent earnings/payout overview.</li><li><strong>Admin Panel:</strong> Centralized operational control over cities, intercity routes, dynamic fare rules, partner verification &amp; approvals, active trip monitoring, FAQ &amp; content management, and customer inquiry resolution.</li></ul><h3>Key Highlights &amp; Tech Stack</h3><ul><li><strong>Live Location &amp; Route Discovery:</strong> Automatic city detection with popular intercity route shortcuts and instant fare estimation.</li><li><strong>Booking &amp; Support Ecosystem:</strong> Captcha-protected inquiry forms, FAQ accordion, corporate &amp; event rental packages, and mobile app companion links.</li><li><strong>Tech Stack:</strong> React.js, Node.js, Express.js, MongoDB, Tailwind CSS, RESTful APIs, and Role-Based Access Control (RBAC).</li></ul>','[\"React.js\",\"Node.js\",\"Express\",\"MongoDB\"]','completed','2026-11-27 07:35:43','2026-11-27 19:27:58'),(9,'Vedikvani','vedikvani',1,NULL,NULL,'https://vedikvani.com/',NULL,'https://res.cloudinary.com/dvappeqip/image/upload/v1795760024/Project-Portfolio/web/vedikvani_1.png','[\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760024/Project-Portfolio/web/vedikvani_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760024/Project-Portfolio/web/vedikvani_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760024/Project-Portfolio/web/vedikvani_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760024/Project-Portfolio/web/vedikvani_4.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760024/Project-Portfolio/web/vedikvani_5.png\"]',NULL,NULL,'Multilingual Vedic astrology consultation marketplace and spiritual e-commerce platform with dedicated User and Partner (Astrologer) panels for live chat/call consultations, Kundali, Daily Panchang, Puja bookings, and Astro Shop.','<p><strong>Vedikvani</strong> is an end-to-end <strong>Vedic Astrology &amp; Spiritual Consultation Marketplace</strong> built with the <strong>MERN Stack</strong>. Designed around dedicated <strong>User and Partner (Astrologer) panels</strong>, the platform connects seekers with verified astrologers for real-time voice and chat consultations while offering rich Vedic tools, multilingual content, and a spiritual e-commerce storefront.</p><h3>Platform Panels &amp; Core Capabilities</h3><ul><li><strong>User Platform:</strong> Instant <em>Talk to Astrologer</em> and <em>Chat with Astrologer</em> flows with per-minute consultation rates, Kundali analysis, Daily Panchang (Sunrise, Sunset, Moonrise, Tithi, Nakshatra, Yoga, Karan), and 12-sign Horoscope predictions.</li><li><strong>Partner / Astrologer Panel:</strong> Dedicated onboarding and dashboard for astrologers to manage online/offline availability, live consultation queues, per-minute pricing, consultation history, and earnings reports.</li><li><strong>Astro Shop &amp; Puja Bookings:</strong> Integrated e-commerce catalog for certified gemstones, rudraksha, and spiritual items alongside online Puja &amp; report booking workflows.</li></ul><h3>Key Highlights &amp; Tech Stack</h3><ul><li><strong>Multilingual Support:</strong> Seamless switching across English, Hindi, and Gujarati for accessibility across diverse audiences.</li><li><strong>Advisory Categories &amp; Content:</strong> Curated guidance across Marital Life, Career &amp; Job, Finance &amp; Business, Education, and Kids, backed by multilingual astrology blogs and video content.</li><li><strong>Tech Stack:</strong> React.js, Node.js, Express.js, MongoDB, Real-Time Consultation APIs, Wallet &amp; E-Commerce Checkout.</li></ul>','[\"React.js\",\"Node.js\",\"Express\",\"MongoDB\"]','completed','2026-11-27 07:35:43','2026-11-27 19:27:58'),(10,'ChatNest','chatnest',1,NULL,NULL,'https://www.chatnest.co.in/',NULL,'https://res.cloudinary.com/dvappeqip/image/upload/v1795760024/Project-Portfolio/web/chatnest_1.png','[\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760024/Project-Portfolio/web/chatnest_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760024/Project-Portfolio/web/chatnest_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760024/Project-Portfolio/web/chatnest_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760024/Project-Portfolio/web/chatnest_4.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760025/Project-Portfolio/web/chatnest_5.png\"]',NULL,NULL,'Real-time communication and social collaboration platform featuring instant 1-to-1 chat, group chat, HD audio & video calling, group audio/video calls, multimedia sharing, and interactive live polls.','<p><strong>ChatNest</strong> is a modern, privacy-focused real-time communication platform built on the <strong>MERN Stack</strong> with WebSocket and WebRTC technology. Crafted for everyday social users, business professionals, and creative talent, ChatNest brings together instant messaging, group collaboration, and crystal-clear audio/video calling across desktop, tablet, and mobile devices.</p><h3>Core Communication Features</h3><ul><li><strong>Real-Time 1-on-1 &amp; Group Chat:</strong> Instant low-latency text messaging, typing indicators, read receipts, and scalable group chat rooms for teams and communities.</li><li><strong>HD Audio &amp; Video Calling:</strong> Seamless 1-to-1 voice and video calls plus <strong>multi-participant Group Audio &amp; Group Video Calls</strong> engineered for crisp quality and stability.</li><li><strong>Multimedia &amp; Interactive Polls:</strong> Lossless photo/video/file sharing alongside real-time interactive polls inside group conversations.</li></ul><h3>Multi-Persona Experience &amp; Tech Stack</h3><ul><li><strong>Tailored User Modes:</strong> Dedicated experiences for <em>Social Butterfly</em> (chat &amp; short reels), <em>Business Pro</em> (business profiles &amp; product showcases), and <em>Creative Talent</em> (audience engagement).</li><li><strong>Privacy-First Architecture:</strong> End-to-end encrypted messaging workflows, secure session management, and responsive cross-device UI.</li><li><strong>Tech Stack:</strong> React.js, Node.js, Express.js, MongoDB, Socket.IO (WebSockets), WebRTC, and Tailwind CSS.</li></ul>','[\"React.js\",\"Node.js\",\"Express\",\"MongoDB\"]','completed','2026-11-27 07:35:43','2026-11-27 19:27:58'),(11,'Kratos Club','kratos-club',1,NULL,NULL,'https://kratosclub.com/',NULL,'https://res.cloudinary.com/dvappeqip/image/upload/v1795760025/Project-Portfolio/web/kratosclub_1.png','[\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760025/Project-Portfolio/web/kratosclub_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760025/Project-Portfolio/web/kratosclub_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760025/Project-Portfolio/web/kratosclub_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760025/Project-Portfolio/web/kratosclub_4.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760025/Project-Portfolio/web/kratosclub_5.png\"]',NULL,NULL,'Luxury hotel, social club, and lifestyle venue web platform showcasing premium hotel stays, 21+ indoor/outdoor sports & wellness amenities, banquet/event bookings, and club memberships.','<p><strong>Kratos Club</strong> is a premier digital portal for <strong>Kratos LifeStyle Club (Surat)</strong> built with the <strong>MERN Stack</strong>. Combining luxury hotel hospitality with an expansive private lifestyle club, the platform presents hotel accommodations, exclusive memberships, 21+ sports &amp; wellness facilities, and grand event venues in a sleek, interactive experience.</p><h3>Hospitality &amp; Club Modules</h3><ul><li><strong>Hotel &amp; Event Venues:</strong> Dedicated showcases for luxury hotel stays, <em>Weddings &amp; Functions</em>, <em>Food &amp; Beverages</em>, <em>Business Meets</em>, private <em>Theater</em>, and <em>Disco</em> spaces.</li><li><strong>21+ Interactive Amenities Explorer:</strong> Rich visual carousel highlighting Swimming Pool, Gym, Steam &amp; Sauna, Jacuzzi, Badminton, Squash, Lawn Tennis, Box Cricket &amp; Football, Billiards, Pickle Ball, Air Gun Shooting, Yoga, and Kids Play Area.</li><li><strong>Membership, Gallery &amp; Portal:</strong> Animated club milestones (3,000+ Kratos Family members, 59+ Events), curated Events Photo Gallery, Announcements feed, Member Login portal, and inquiry request workflows.</li></ul><h3>Key Highlights &amp; Tech Stack</h3><ul><li><strong>Premium Visual Presentation:</strong> Smooth preloader transitions, dark/light theme support, and responsive layouts optimized for desktop and mobile visitors.</li><li><strong>Tech Stack:</strong> React.js, Node.js, Express.js, MongoDB, Interactive Carousels, and Modern CSS/Tailwind.</li></ul>','[\"React.js\",\"Node.js\",\"Express\",\"MongoDB\"]','completed','2026-11-27 07:35:43','2026-11-27 19:27:58'),(12,'Yokredd','yokredd',1,NULL,NULL,'https://yokredd.com/',NULL,'https://res.cloudinary.com/dvappeqip/image/upload/v1795760026/Project-Portfolio/web/yokredd_1.png','[\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760026/Project-Portfolio/web/yokredd_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760026/Project-Portfolio/web/yokredd_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760025/Project-Portfolio/web/yokredd_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760026/Project-Portfolio/web/yokredd_4.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760026/Project-Portfolio/web/yokredd_5.png\"]',NULL,NULL,'MakeMyTrip-style multi-vendor hotel booking marketplace where hotel owners list and manage properties while travelers search, compare, and book curated stays across 130+ Indian destinations with member-exclusive pricing.','<p><strong>Yokredd (Plan • Book • Save)</strong> is a full-featured, multi-vendor hotel booking and hospitality marketplace built on the <strong>MERN Stack</strong>. Similar in concept to MakeMyTrip, Yokredd allows multiple independent hoteliers and hospitality partners to list and manage their properties on the platform while travelers discover, compare, and book stays across <strong>230+ partner hotels and 130+ destinations</strong> in India.</p><h3>Multi-Vendor &amp; Booking Capabilities</h3><ul><li><strong>Hotel Partner Onboarding:</strong> Dedicated <em>List Your Property</em> workflow and B2B Partner Portal (<em>YoKredd Business</em>) enabling hotel owners to manage room categories, pricing, availability, and bookings.</li><li><strong>Smart Hotel Search Engine:</strong> Real-time destination autocomplete, check-in/check-out date pickers, flexible guests &amp; rooms selector, and single/multi-city booking architecture.</li><li><strong>Membership &amp; Rewards Ecosystem:</strong> Tiered Membership Plans unlocking member-exclusive hotel rates, loyalty rewards, corporate travel solutions, gift cards, and 24x7 priority booking support.</li></ul><h3>Key Highlights &amp; Tech Stack</h3><ul><li><strong>Destination Discovery:</strong> Curated showcases across top Indian leisure and pilgrimage hubs including Manali, Rishikesh, Nainital, Jim Corbett, Somnath, Dwarka, Sasan Gir, Saputara, and Statue of Unity.</li><li><strong>Tech Stack:</strong> React.js, Node.js, Express.js, MongoDB, Channel Manager API architecture, and Secure Payment &amp; Booking Engine.</li></ul>','[\"React.js\",\"Node.js\",\"Express\",\"MongoDB\"]','completed','2026-11-27 07:35:43','2026-11-27 19:27:58'),(13,'Fixify Home Services','fixify-home-services',1,NULL,NULL,'https://fixifyhomeservices.com/',NULL,'https://res.cloudinary.com/dvappeqip/image/upload/v1795760026/Project-Portfolio/web/fixify_1.png','[\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760026/Project-Portfolio/web/fixify_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760026/Project-Portfolio/web/fixify_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760026/Project-Portfolio/web/fixify_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760026/Project-Portfolio/web/fixify_4.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760026/Project-Portfolio/web/fixify_5.png\"]',NULL,NULL,'On-demand home repair and commercial maintenance marketplace connecting users with 500+ verified professionals across 12+ repair categories with upfront pricing, live location detection, and contractor onboarding.','<p><strong>Fixify Home Services</strong> is an on-demand home repair, handyman, and commercial maintenance marketplace built on the <strong>MERN Stack</strong>. Operating across 80+ cities with 500+ verified professionals and 50+ specialized services, Fixify makes booking trusted home repairs effortless with transparent pricing and same-day scheduling.</p><h3>Marketplace &amp; Repair Workflows</h3><ul><li><strong>12+ Repair &amp; Service Categories:</strong> Full coverage across Appliances, Plumbing, Electrical, HVAC, Handyman &amp; Repairs, Cleaning, Commercial &amp; Office Setup, Lawn/Yard &amp; Snow, Moving &amp; Hauling, Outdoor &amp; Installations, Renovations, and Specialty Services.</li><li><strong>Location-Aware Discovery:</strong> Automatic geolocation detection, instant service search, trending &amp; recommended repair cards, and clear hourly or quote-based booking flows.</li><li><strong>Contractor / Partner Portal:</strong> Dedicated <em>Join as Contractor</em> onboarding system for background-verified and insured technicians to receive job requests and manage schedules.</li></ul><h3>Key Highlights &amp; Tech Stack</h3><ul><li><strong>Trust &amp; Transparency:</strong> Verified &amp; insured pros, upfront pricing, workmanship warranty, interactive coverage map, clear <em>How It Works</em> step guide, and secure online payments.</li><li><strong>Tech Stack:</strong> React.js, Node.js, Express.js, MongoDB, Geolocation APIs, and Responsive Marketplace UI.</li></ul>','[\"React.js\",\"Node.js\",\"Express\",\"MongoDB\"]','completed','2026-11-27 07:35:43','2026-11-27 19:27:58'),(14,'Book With Khushi','book-with-khushi',1,NULL,NULL,'https://bookwithkhushi.com/',NULL,'https://res.cloudinary.com/dvappeqip/image/upload/v1795760028/Project-Portfolio/web/bookwithkhushi_1.png','[\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760028/Project-Portfolio/web/bookwithkhushi_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760026/Project-Portfolio/web/bookwithkhushi_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760027/Project-Portfolio/web/bookwithkhushi_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760027/Project-Portfolio/web/bookwithkhushi_4.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760027/Project-Portfolio/web/bookwithkhushi_5.png\"]',NULL,NULL,'Multi-vendor event venue and vendor booking e-commerce marketplace built with PHP Laravel, featuring separate Customer and Vendor portals across 18+ wedding and event service categories.','<p><strong>Book With Khushi</strong> is a scalable multi-vendor event space and wedding vendor booking e-commerce marketplace engineered with <strong>PHP Laravel</strong>. Built to simplify event planning from start to finish, the platform connects customers with verified venues and event professionals across <strong>18+ specialized categories</strong> in one unified marketplace.</p><h3>Marketplace &amp; E-Commerce Features</h3><ul><li><strong>18+ Event &amp; Wedding Categories:</strong> Browse and book Banquet Halls, Resorts, Hotels, Farms, Photographers, Decorators, Event Planners, DJ &amp; Sound, Makeup Artists, Mehndi Artists, Caterers, Cake Shops, Designers, Jewellery Shops, Invitation Cards, Car &amp; Buggy, Anchors, and Pandits.</li><li><strong>Customer &amp; Vendor Portals:</strong> Dedicated authentication and dashboards allowing customers to search, shortlist, and book services while vendors manage listings, pricing packages, photos, and booking inquiries.</li><li><strong>Smart Filtering &amp; Support:</strong> Multi-criteria hero search by Space Title, Category, and Location, comprehensive FAQ knowledge base, contact &amp; inquiry portal, and floating WhatsApp instant chat.</li></ul><h3>Tech Stack</h3><ul><li><strong>Backend &amp; Frontend:</strong> PHP Laravel, MySQL, Blade/Modern JS, Responsive Bootstrap/Tailwind UI, and Role-Based Multi-Vendor Architecture.</li></ul>','[\"Laravel\",\"PHP\",\"MySQL\",\"Tailwind CSS\"]','completed','2026-11-27 07:35:43','2026-11-27 19:27:58'),(15,'Sky Gazers Studio','sky-gazers-studio',1,NULL,NULL,'https://skygazers.in/',NULL,'https://res.cloudinary.com/dvappeqip/image/upload/v1795760027/Project-Portfolio/web/skygazers_1.png','[\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760027/Project-Portfolio/web/skygazers_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760028/Project-Portfolio/web/skygazers_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760027/Project-Portfolio/web/skygazers_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760028/Project-Portfolio/web/skygazers_4.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760027/Project-Portfolio/web/skygazers_5.png\"]',NULL,NULL,'Global creative production, UGC content, and talent representation studio platform built with PHP Laravel for brands, creators, and models across India, UK, Brazil, Australia, and Europe.','<p><strong>Sky Gazers Studio</strong> is a sleek digital platform for a global creative production, UGC studio, and talent representation agency built with <strong>PHP Laravel</strong>. Operating across India, Brazil, UK, Australia, Germany, France, Portugal, and Slovenia, the platform showcases studio services, international talent rosters, and brand campaign onboarding.</p><h3>Studio Modules &amp; Features</h3><ul><li><strong>6 Core Studio Services:</strong> Dedicated service showcases for Brand Shoots &amp; Content, UGC Content Creation, Talent Representation, Social Media Strategy, Event Management &amp; PR, and Digital Advertising.</li><li><strong>Talent &amp; Team Showcase:</strong> Curated <em>Our Talent</em> and <em>Our Team</em> sections highlighting the creative roster and leadership behind global campaigns.</li><li><strong>Become a Model Application Portal:</strong> Interactive onboarding form allowing aspiring models and content creators to submit portfolios and join the studio roster.</li></ul><h3>Key Highlights &amp; Tech Stack</h3><ul><li><strong>Modern Studio Navigation:</strong> Fixed left sidebar layout, global campaign inquiry CTAs, embedded studio location map, and instant Call, Email, and WhatsApp action buttons.</li><li><strong>Tech Stack:</strong> PHP Laravel, MySQL, Responsive Frontend UI, and Dynamic CMS Management.</li></ul>','[\"Laravel\",\"PHP\",\"MySQL\",\"Tailwind CSS\"]','completed','2026-11-27 07:35:43','2026-11-27 19:27:58'),(16,'Sree Chemical','sree-chemical',5,NULL,NULL,'https://sreechemical.com/',NULL,'https://res.cloudinary.com/dvappeqip/image/upload/v1795760031/Project-Portfolio/web/sreechemical_1.png','[\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760031/Project-Portfolio/web/sreechemical_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760027/Project-Portfolio/web/sreechemical_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760029/Project-Portfolio/web/sreechemical_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760028/Project-Portfolio/web/sreechemical_4.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760028/Project-Portfolio/web/sreechemical_5.png\"]',NULL,NULL,'B2B/B2C corporate website and Orvin cleaning products catalog built with PHP Laravel for an ISO 9001:2015 certified manufacturer with 500+ dealers across India, featuring dealer/distributor portals and brochure downloads.','<p><strong>Sree Chemical (Sree Chemicals LLP)</strong> is a comprehensive B2B and B2C corporate web platform built with <strong>PHP Laravel</strong> for an ISO 9001:2015 certified manufacturer of the <strong>Orvin</strong> range of industrial and household cleaning products, serving 500+ active dealers across India with 25+ years of manufacturing excellence.</p><h3>Catalog &amp; B2B Distribution Features</h3><ul><li><strong>Orvin Product Catalog:</strong> Filterable product catalog showcasing laundry liquids, hand washes, floor cleaners, and dishwashing solutions with detailed product cards, eco-safe highlights, and downloadable PDF Brochure.</li><li><strong>Dealer &amp; Distributor Registration Portals:</strong> Dedicated online onboarding workflows (<em>Retail Dealer Registration</em> and <em>Distributor Registration</em>) to expand the nationwide distribution network.</li><li><strong>Corporate Identity &amp; Lead Generation:</strong> Automated production highlights, Mission &amp; Vision story, instant <em>Request Free Quote</em> forms, and direct WhatsApp business inquiry integration.</li></ul><h3>Tech Stack</h3><ul><li><strong>Platform Architecture:</strong> PHP Laravel, MySQL, Dynamic Product Catalog Management, Lead Capture Forms, and SEO-Optimized Responsive UI.</li></ul>','[\"Laravel\",\"PHP\",\"MySQL\",\"Tailwind CSS\"]','completed','2026-11-27 07:35:43','2026-11-27 19:27:58'),(17,'Policy Experts','policy-experts',5,NULL,NULL,'https://policyexperts.co.in/',NULL,'https://res.cloudinary.com/dvappeqip/image/upload/v1795760028/Project-Portfolio/web/policyexperts_1.png','[\"https://res.cloudinary.com/dvappeqip/image/upload/v1795760028/Project-Portfolio/web/policyexperts_1.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760028/Project-Portfolio/web/policyexperts_2.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760028/Project-Portfolio/web/policyexperts_3.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760028/Project-Portfolio/web/policyexperts_4.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1795760029/Project-Portfolio/web/policyexperts_5.png\"]',NULL,NULL,'Full-featured insurance, investment, and tax advisory web platform built with PHP CodeIgniter covering Health, Motor, Life, Travel, and SME/MSME insurance alongside Income Tax, GST, and Mutual Fund services.','<p><strong>Policy Experts</strong> is a robust insurance, investment, and chartered accountancy advisory platform engineered with <strong>PHP CodeIgniter</strong>. Serving individuals and corporate clients across Gujarat and India, the platform simplifies policy discovery, insurance claim support, tax filing, and wealth advisory in a clean, trustworthy web portal.</p><h3>Insurance &amp; Financial Advisory Modules</h3><ul><li><strong>Quick Policy &amp; Service Search:</strong> Instant search input and categorized insurance pills covering Health, Motor, Life, Travel, Fire, Marine, Home, and Commercial Insurance.</li><li><strong>Comprehensive Advisory Suite:</strong> Tabbed service explorer covering Life &amp; Health Insurance, Motor Insurance, Income Tax Filing, GST Registration &amp; Compliance, Mutual Fund Advisory, Cash Credit Loans, and Udyam/MSME Registration.</li><li><strong>Claims, Insights &amp; Client Portal:</strong> Dedicated health insurance claim assistance highlights, corporate client showcase (Nestle, Dabur, Marico, Cadbury, Shell, L&amp;T), financial insights blog, <em>Ask Question</em> consultation form, and client login portal.</li></ul><h3>Tech Stack</h3><ul><li><strong>Architecture:</strong> PHP CodeIgniter (MVC), MySQL, Dynamic Content &amp; Blog Management, Lead/Quote Capture Engine, and Responsive UI.</li></ul>','[\"PHP\",\"CodeIgniter\",\"MySQL\",\"Bootstrap\"]','completed','2026-11-27 07:35:43','2026-11-27 19:27:58'),(18,'Ecommerce Website --Python Django','ecommerce-website-python-django',6,NULL,NULL,'https://dixit12345.pythonanywhere.com/','https://github.com/DesaiDixit123/Ecommerce-Python-Web','https://res.cloudinary.com/dvappeqip/image/upload/v1738027035/Project-Portfolio/pjuutvk1dta3ncun1qhi.png','[\"https://res.cloudinary.com/dvappeqip/image/upload/v1738027035/Project-Portfolio/pjuutvk1dta3ncun1qhi.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1738027037/Project-Portfolio/wxdexqzoycnm59r9w4od.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1738027041/Project-Portfolio/i3kmmwh4vx6m7ybaf0cc.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1738027041/Project-Portfolio/i2mnxbli4zdvouubzpqm.png\", \"https://res.cloudinary.com/dvappeqip/image/upload/v1738027041/Project-Portfolio/i82uwd5ca3ftn8rhcihg.png\"]',NULL,NULL,'Feature-rich e-commerce web application built with Python Django featuring product browsing, search, user authentication, cart & wishlist management, admin dashboard, and Stripe/PayPal payment integration.','<p>A full-featured e-commerce web application built with <strong>Python Django</strong> designed to deliver a seamless online shopping experience from catalog browsing to secure checkout.</p><h3>Key Features</h3><ul><li><strong>Product Catalog &amp; Search:</strong> Category-based browsing, detailed product pages, and customer reviews.</li><li><strong>Cart, Wishlist &amp; Checkout:</strong> Persistent shopping cart, wishlist management, and Stripe/PayPal payment gateway integration.</li><li><strong>Admin Dashboard:</strong> Complete Django admin panel for managing products, inventory, orders, and users.</li></ul>','[\"Python\",\"Django\",\"PostgreSQL\",\"HTML\\/CSS\"]','completed','2026-11-27 07:35:43','2026-11-27 19:27:58');
/*!40000 ALTER TABLE `completedProjects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inquiries`
--

DROP TABLE IF EXISTS `inquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inquiries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `converted_client_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inquiries_converted_client_id_foreign` (`converted_client_id`),
  CONSTRAINT `inquiries_converted_client_id_foreign` FOREIGN KEY (`converted_client_id`) REFERENCES `clients` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inquiries`
--

LOCK TABLES `inquiries` WRITE;
/*!40000 ALTER TABLE `inquiries` DISABLE KEYS */;
INSERT INTO `inquiries` VALUES (1,'Dixit Desai','dixitdesai809@gmail.com','Web Development','Phone / Link: 9737080195\nRole / Service: Web Development\n\nMessage:\ntest','pending',NULL,'2026-11-27 20:08:27','2026-11-27 20:08:27');
/*!40000 ALTER TABLE `inquiries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `media` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` bigint unsigned NOT NULL,
  `folder` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `related_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `related_id` bigint unsigned DEFAULT NULL,
  `uploaded_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media`
--

LOCK TABLES `media` WRITE;
/*!40000 ALTER TABLE `media` DISABLE KEYS */;
/*!40000 ALTER TABLE `media` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2025_08_02_035813_create_admins_table',1),(5,'2025_08_05_054531_create_services_table',1),(6,'2025_08_15_073607_create_subservices_table',1),(7,'2025_08_25_111630_create_clients_table',1),(8,'2025_08_25_111826_create_projects_table',1),(9,'2025_08_26_081840_add_deleted_at_to_clients_table',1),(10,'2025_08_27_072455_create_client_project_histories_table',1),(11,'2025_08_27_075002_create_technologies_table',1),(12,'2025_08_27_081838_create_project_payments_table',1),(13,'2025_08_27_081915_create_project_updates_table',1),(14,'2025_08_29_104955_create_completed_projects_table',2),(15,'2026_02_08_094257_create_inquiries_table',3),(16,'2026_02_08_095428_add_notes_to_clients_table',4),(17,'2026_02_12_000000_update_admin_tables',5),(18,'2026_02_12_000001_unify_projects_table',6),(19,'2026_02_12_005801_create_blogs_table',7),(20,'2026_02_12_010006_create_testimonials_table',8),(21,'2026_02_12_010136_create_teams_table',9),(22,'2026_02_12_010316_create_settings_table',10),(23,'2026_02_12_010516_create_notifications_table',11),(24,'2026_02_12_012825_create_media_table',12),(25,'2026_11_28_000001_add_gallery_images_to_completed_projects_table',13),(26,'2026_11_28_000002_add_apps_data_to_completed_projects_table',14);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_payments`
--

DROP TABLE IF EXISTS `project_payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` bigint unsigned DEFAULT NULL,
  `payment_date` date NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `mode` enum('Cash','UPI','Bank','Card','Other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `project_payments_real_project_id_foreign` (`project_id`),
  CONSTRAINT `project_payments_real_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_payments`
--

LOCK TABLES `project_payments` WRITE;
/*!40000 ALTER TABLE `project_payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_updates`
--

DROP TABLE IF EXISTS `project_updates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_updates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` bigint unsigned NOT NULL,
  `status` enum('Pending','Ongoing','Completed','On Hold') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Ongoing',
  `progress_percent` tinyint unsigned NOT NULL DEFAULT '0',
  `expected_end_date` date DEFAULT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `project_updates_project_id_foreign` (`project_id`),
  CONSTRAINT `project_updates_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `client_project_histories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_updates`
--

LOCK TABLES `project_updates` WRITE;
/*!40000 ALTER TABLE `project_updates` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_updates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `projects` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `service_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `budget` decimal(15,2) DEFAULT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `feedback` text COLLATE utf8mb4_unicode_ci,
  `technologies` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `projects_client_id_foreign` (`client_id`),
  KEY `projects_service_id_foreign` (`service_id`),
  CONSTRAINT `projects_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `projects_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `projects`
--

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` VALUES (1,2,NULL,'dfjkekmn','dsfvjsdfvjn','Pending','2025-10-25','2025-10-31',40000.00,NULL,NULL,NULL,NULL,'2025-10-24 18:55:33','2025-10-24 18:55:33',NULL,'wrrfwrfw','dsfvvvfqefv'),(2,1,1,'E-Commerce Cloud','High performance headless commerce system.','Completed','2026-01-01','2026-03-01',50000.00,'img/project-1.jpg',NULL,NULL,NULL,'2026-07-08 12:19:41','2026-07-08 12:19:41',NULL,NULL,NULL),(3,2,1,'FinTech Platform','Secure digital assets processing platform.','Completed','2026-02-01','2026-04-15',75000.00,'img/project-2.jpg',NULL,NULL,NULL,'2026-07-08 12:19:41','2026-07-08 12:19:41',NULL,NULL,NULL),(4,1,1,'AI Analytics Dashboard','Minimalist metrics visualization system.','Completed','2026-03-01','2026-05-20',35000.00,'img/project-3.jpg',NULL,NULL,NULL,'2026-07-08 12:19:41','2026-07-08 12:19:41',NULL,NULL,NULL);
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `service_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `order_index` int NOT NULL DEFAULT '0',
  `status` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `seo_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,'Web Development','web-development','Full-stack custom web applications, scalable SaaS platforms, corporate portals, and high-concurrency APIs engineered with Laravel, MERN Stack, React, Next.js, and Python Django.',NULL,'fas fa-laptop-code',NULL,1,'1','Web Development — DnrCodex IT Solutions','Full-stack custom web applications, scalable SaaS platforms, corporate portals, and high-concurrency APIs engineered with Laravel, MERN Stack, React, Next.js, and Python Django.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(2,'Mobile App Development','mobile-app-development','Cross-platform iOS and Android mobile applications built with Flutter and React Native — including multi-app User, Partner, and Driver ecosystems published on Google Play and the App Store.',NULL,'fas fa-mobile-alt',NULL,2,'1','Mobile App Development — DnrCodex IT Solutions','Cross-platform iOS and Android mobile applications built with Flutter and React Native — including multi-app User, Partner, and Driver ecosystems published on Google Play and the App Store.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(3,'Digital Marketing & SEO','digital-marketing-seo','Data-driven digital growth strategies combining technical SEO, Google Ads (PPC), social media marketing, and conversion optimization to bring qualified leads and measurable ROI.',NULL,'fas fa-bullhorn',NULL,3,'1','Digital Marketing & SEO — DnrCodex IT Solutions','Data-driven digital growth strategies combining technical SEO, Google Ads (PPC), social media marketing, and conversion optimization to bring qualified leads and measurable ROI.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(4,'UI/UX & Product Design','uiux-product-design','Research-led user interfaces, interactive Figma prototypes, and scalable design systems crafted for web apps, SaaS dashboards, and mobile experiences.',NULL,'fas fa-pen-nib',NULL,4,'1','UI/UX & Product Design — DnrCodex IT Solutions','Research-led user interfaces, interactive Figma prototypes, and scalable design systems crafted for web apps, SaaS dashboards, and mobile experiences.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(5,'Custom Software, CRM & ERP','custom-software-crm-erp','Tailored business automation software including custom CRMs, ERP inventory systems, HRMS attendance platforms, and role-based management portals.',NULL,'fas fa-cubes',NULL,5,'1','Custom Software, CRM & ERP — DnrCodex IT Solutions','Tailored business automation software including custom CRMs, ERP inventory systems, HRMS attendance platforms, and role-based management portals.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(6,'E-Commerce & Marketplaces','e-commerce-marketplaces','High-converting online stores and multi-vendor marketplaces with real-time inventory sync, Razorpay/Stripe payments, and automated order logistics.',NULL,'fas fa-shopping-cart',NULL,6,'1','E-Commerce & Marketplaces — DnrCodex IT Solutions','High-converting online stores and multi-vendor marketplaces with real-time inventory sync, Razorpay/Stripe payments, and automated order logistics.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(7,'Cloud & DevOps Engineering','cloud-devops-engineering','Resilient cloud infrastructure on AWS, Docker containerization, automated CI/CD pipelines, Cloudflare security, and high-availability database scaling.',NULL,'fas fa-cloud-upload-alt',NULL,7,'1','Cloud & DevOps Engineering — DnrCodex IT Solutions','Resilient cloud infrastructure on AWS, Docker containerization, automated CI/CD pipelines, Cloudflare security, and high-availability database scaling.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(8,'AI & Automation Solutions','ai-automation-solutions','Practical AI integrations, intelligent customer support chatbots, WhatsApp business automation, and workflow orchestration to save hours of manual work.',NULL,'fas fa-robot',NULL,8,'1','AI & Automation Solutions — DnrCodex IT Solutions','Practical AI integrations, intelligent customer support chatbots, WhatsApp business automation, and workflow orchestration to save hours of manual work.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(9,'IT Consulting & Maintenance','it-consulting-maintenance','Dedicated technical advisory, codebase audits, legacy modernization, security hardening, and 24/7 SLA maintenance to keep your systems running smoothly.',NULL,'fas fa-headset',NULL,9,'1','IT Consulting & Maintenance — DnrCodex IT Solutions','Dedicated technical advisory, codebase audits, legacy modernization, security hardening, and 24/7 SLA maintenance to keep your systems running smoothly.','2026-11-27 07:35:43','2026-11-27 07:35:43');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('HnoUkY33iE4Jwo2UKG9rEKL9IoaeDTyxv4WKy2Q8',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiZlp3aUtidkNobHl5MnRIN0hkVFc2MjhuVTRkMTFBNzFuVE9JdnBWayI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9jb250YWN0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1795829381),('tUaHGYo9bsyuGVi0DjHGpSNY2shxZX9oituF6Or1',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiVnEzUW4waGhiZTdNMVZ4bXhaWTZ3NUxuekpCbm95d1pQTVpIQThoUCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1795830527);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'years_experience','2.5+','2026-11-27 19:49:51','2026-11-27 19:49:51'),(2,'site_title','DnrCodex','2026-11-27 19:49:51','2026-11-27 19:49:51'),(3,'site_email','info@dnrcodex.in','2026-11-27 19:49:51','2026-11-27 19:49:51'),(4,'site_phone','+91 97370 80195','2026-11-27 19:49:51','2026-11-27 19:49:51'),(5,'site_address','Nikol Naroda Road, Ahmedabad, Gujarat, India','2026-11-27 19:49:51','2026-11-27 19:49:51');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subservices`
--

DROP TABLE IF EXISTS `subservices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subservices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `service_id` bigint unsigned NOT NULL,
  `subservice_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(10,2) DEFAULT NULL,
  `order_index` int NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `seo_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subservices_service_id_foreign` (`service_id`),
  CONSTRAINT `subservices_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subservices`
--

LOCK TABLES `subservices` WRITE;
/*!40000 ALTER TABLE `subservices` DISABLE KEYS */;
INSERT INTO `subservices` VALUES (1,1,'Full-Stack MERN & React Applications','full-stack-mern-react-applications',NULL,'High-speed single-page and server-rendered web applications built with React.js, Next.js, Node.js, and MongoDB for modern businesses.',NULL,1,1,'Full-Stack MERN & React Applications — DnrCodex','High-speed single-page and server-rendered web applications built with React.js, Next.js, Node.js, and MongoDB for modern businesses.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(2,1,'Laravel & PHP Enterprise Portals','laravel-php-enterprise-portals',NULL,'Robust, secure business portals, booking platforms, and multi-role admin systems engineered on Laravel 12 and PHP 8.3+.',NULL,2,1,'Laravel & PHP Enterprise Portals — DnrCodex','Robust, secure business portals, booking platforms, and multi-role admin systems engineered on Laravel 12 and PHP 8.3+.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(3,1,'Python Django Web Systems','python-django-web-systems',NULL,'Data-driven web platforms, e-commerce engines, and automation backends built with Django and PostgreSQL.',NULL,3,1,'Python Django Web Systems — DnrCodex','Data-driven web platforms, e-commerce engines, and automation backends built with Django and PostgreSQL.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(4,1,'REST & GraphQL API Architecture','rest-graphql-api-architecture',NULL,'Decoupled, well-documented API layers with OAuth2/JWT security, webhook orchestration, and third-party integrations.',NULL,4,1,'REST & GraphQL API Architecture — DnrCodex','Decoupled, well-documented API layers with OAuth2/JWT security, webhook orchestration, and third-party integrations.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(5,2,'Flutter Cross-Platform Apps','flutter-cross-platform-apps',NULL,'Single-codebase Android & iOS applications delivering native 60fps performance, real-time chat, and clean UI.',NULL,1,1,'Flutter Cross-Platform Apps — DnrCodex','Single-codebase Android & iOS applications delivering native 60fps performance, real-time chat, and clean UI.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(6,2,'React Native Mobile Engineering','react-native-mobile-engineering',NULL,'Scalable mobile apps sharing business logic with your React web platform for faster feature releases.',NULL,2,1,'React Native Mobile Engineering — DnrCodex','Scalable mobile apps sharing business logic with your React web platform for faster feature releases.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(7,2,'Multi-App Business Ecosystems','multi-app-business-ecosystems',NULL,'Connected User, Partner/Vendor, Agent, and Driver mobile apps synced in real time with a centralized admin dashboard.',NULL,3,1,'Multi-App Business Ecosystems — DnrCodex','Connected User, Partner/Vendor, Agent, and Driver mobile apps synced in real time with a centralized admin dashboard.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(8,2,'Play Store & App Store Publishing','play-store-app-store-publishing',NULL,'End-to-end app signing, store listing optimization, compliance checks, and zero-hassle production releases.',NULL,4,1,'Play Store & App Store Publishing — DnrCodex','End-to-end app signing, store listing optimization, compliance checks, and zero-hassle production releases.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(9,3,'Technical & On-Page SEO','technical-on-page-seo',NULL,'Core Web Vitals optimization, schema markup, XML sitemaps, keyword architecture, and Google Search Console ranking growth.',NULL,1,1,'Technical & On-Page SEO — DnrCodex','Core Web Vitals optimization, schema markup, XML sitemaps, keyword architecture, and Google Search Console ranking growth.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(10,3,'Google Ads & Performance PPC','google-ads-performance-ppc',NULL,'High-ROI search, display, and remarketing campaigns engineered to lower cost-per-lead and scale revenue.',NULL,2,1,'Google Ads & Performance PPC — DnrCodex','High-ROI search, display, and remarketing campaigns engineered to lower cost-per-lead and scale revenue.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(11,3,'Social Media Marketing (Meta & LinkedIn)','social-media-marketing-meta-linkedin',NULL,'Targeted brand awareness, lead-generation creatives, and audience funnels across Instagram, Facebook, and LinkedIn.',NULL,3,1,'Social Media Marketing (Meta & LinkedIn) — DnrCodex','Targeted brand awareness, lead-generation creatives, and audience funnels across Instagram, Facebook, and LinkedIn.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(12,3,'Local SEO & Content Growth','local-seo-content-growth',NULL,'Google Business Profile optimization, local Ahmedabad/pan-India search visibility, and authority content marketing.',NULL,4,1,'Local SEO & Content Growth — DnrCodex','Google Business Profile optimization, local Ahmedabad/pan-India search visibility, and authority content marketing.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(13,4,'Figma Wireframing & Prototyping','figma-wireframing-prototyping',NULL,'Interactive user flows and clickable product prototypes validated before a single line of code is written.',NULL,1,1,'Figma Wireframing & Prototyping — DnrCodex','Interactive user flows and clickable product prototypes validated before a single line of code is written.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(14,4,'SaaS & Admin Dashboard Design','saas-admin-dashboard-design',NULL,'Information-dense enterprise dashboards structured for clarity, speed, and effortless daily team workflows.',NULL,2,1,'SaaS & Admin Dashboard Design — DnrCodex','Information-dense enterprise dashboards structured for clarity, speed, and effortless daily team workflows.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(15,4,'Mobile App UI/UX Systems','mobile-app-uiux-systems',NULL,'Thumb-friendly iOS and Android interface designs following Human Interface and Material Design standards.',NULL,3,1,'Mobile App UI/UX Systems — DnrCodex','Thumb-friendly iOS and Android interface designs following Human Interface and Material Design standards.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(16,4,'Design Systems & Brand Identity','design-systems-brand-identity',NULL,'Reusable component libraries, typography scales, and cohesive visual guidelines across all digital touchpoints.',NULL,4,1,'Design Systems & Brand Identity — DnrCodex','Reusable component libraries, typography scales, and cohesive visual guidelines across all digital touchpoints.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(17,5,'Custom CRM Platforms','custom-crm-platforms',NULL,'Lead pipelines, automated follow-ups, quotation builders, and sales analytics tailored to your exact sales workflow.',NULL,1,1,'Custom CRM Platforms — DnrCodex','Lead pipelines, automated follow-ups, quotation builders, and sales analytics tailored to your exact sales workflow.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(18,5,'ERP & Inventory Management','erp-inventory-management',NULL,'Multi-branch stock tracking, vendor billing, purchase orders, and automated financial reporting dashboards.',NULL,2,1,'ERP & Inventory Management — DnrCodex','Multi-branch stock tracking, vendor billing, purchase orders, and automated financial reporting dashboards.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(19,5,'HRMS & Workforce Portals','hrms-workforce-portals',NULL,'Attendance tracking, geo-fenced check-ins, leave approvals, payroll automation, and employee self-service apps.',NULL,3,1,'HRMS & Workforce Portals — DnrCodex','Attendance tracking, geo-fenced check-ins, leave approvals, payroll automation, and employee self-service apps.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(20,5,'Custom CMS & Admin Panels','custom-cms-admin-panels',NULL,'Intuitive content and operations dashboards giving your team complete control without developer bottlenecks.',NULL,4,1,'Custom CMS & Admin Panels — DnrCodex','Intuitive content and operations dashboards giving your team complete control without developer bottlenecks.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(21,6,'Multi-Vendor Marketplaces','multi-vendor-marketplaces',NULL,'Vendor onboarding, commission splits, independent seller dashboards, and unified customer checkout flows.',NULL,1,1,'Multi-Vendor Marketplaces — DnrCodex','Vendor onboarding, commission splits, independent seller dashboards, and unified customer checkout flows.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(22,6,'Custom Online Storefronts','custom-online-storefronts',NULL,'Lightning-fast custom e-commerce websites built with Laravel, Django, or headless React for maximum conversion.',NULL,2,1,'Custom Online Storefronts — DnrCodex','Lightning-fast custom e-commerce websites built with Laravel, Django, or headless React for maximum conversion.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(23,6,'Payment & Shipping Integrations','payment-shipping-integrations',NULL,'Seamless integration with Razorpay, Stripe, UPI, Shiprocket, Delhivery, and automated GST invoicing.',NULL,3,1,'Payment & Shipping Integrations — DnrCodex','Seamless integration with Razorpay, Stripe, UPI, Shiprocket, Delhivery, and automated GST invoicing.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(24,6,'Catalog & Cart Optimization','catalog-cart-optimization',NULL,'Faceted search, wishlist sync, coupon engines, and abandoned-cart recovery to maximize order value.',NULL,4,1,'Catalog & Cart Optimization — DnrCodex','Faceted search, wishlist sync, coupon engines, and abandoned-cart recovery to maximize order value.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(25,7,'AWS & Cloud Architecture','aws-cloud-architecture',NULL,'Production-grade EC2, ECS, S3, RDS, and auto-scaling server setups optimized for cost and uptime.',NULL,1,1,'AWS & Cloud Architecture — DnrCodex','Production-grade EC2, ECS, S3, RDS, and auto-scaling server setups optimized for cost and uptime.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(26,7,'Docker & CI/CD Automation','docker-cicd-automation',NULL,'Containerized deployments with GitHub Actions pipelines for zero-downtime staging and production releases.',NULL,2,1,'Docker & CI/CD Automation — DnrCodex','Containerized deployments with GitHub Actions pipelines for zero-downtime staging and production releases.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(27,7,'Cloudflare CDN & Security','cloudflare-cdn-security',NULL,'Global edge caching, DDoS protection, WAF rules, and SSL hardening for sub-second worldwide load times.',NULL,3,1,'Cloudflare CDN & Security — DnrCodex','Global edge caching, DDoS protection, WAF rules, and SSL hardening for sub-second worldwide load times.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(28,7,'Database Scaling & Backups','database-scaling-backups',NULL,'MySQL, PostgreSQL, MongoDB, and Redis tuning with automated encrypted daily backups and failover plans.',NULL,4,1,'Database Scaling & Backups — DnrCodex','MySQL, PostgreSQL, MongoDB, and Redis tuning with automated encrypted daily backups and failover plans.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(29,8,'AI Chatbots & Support Assistants','ai-chatbots-support-assistants',NULL,'Context-aware conversational assistants trained on your business knowledge base for 24/7 lead capture.',NULL,1,1,'AI Chatbots & Support Assistants — DnrCodex','Context-aware conversational assistants trained on your business knowledge base for 24/7 lead capture.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(30,8,'WhatsApp & Lead Automation','whatsapp-lead-automation',NULL,'Automated WhatsApp notifications, booking confirmations, and CRM lead routing triggered in real time.',NULL,2,1,'WhatsApp & Lead Automation — DnrCodex','Automated WhatsApp notifications, booking confirmations, and CRM lead routing triggered in real time.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(31,8,'Business Process Automation','business-process-automation',NULL,'Eliminating repetitive spreadsheet and data-entry tasks with custom APIs, webhooks, and scheduled jobs.',NULL,3,1,'Business Process Automation — DnrCodex','Eliminating repetitive spreadsheet and data-entry tasks with custom APIs, webhooks, and scheduled jobs.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(32,8,'Smart Analytics & Reporting','smart-analytics-reporting',NULL,'Automated executive KPI summaries, forecasting dashboards, and real-time anomaly alerts.',NULL,4,1,'Smart Analytics & Reporting — DnrCodex','Automated executive KPI summaries, forecasting dashboards, and real-time anomaly alerts.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(33,9,'Architecture & Code Audits','architecture-code-audits',NULL,'Comprehensive review of performance bottlenecks, database queries, and security vulnerabilities with an action roadmap.',NULL,1,1,'Architecture & Code Audits — DnrCodex','Comprehensive review of performance bottlenecks, database queries, and security vulnerabilities with an action roadmap.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(34,9,'Legacy System Modernization','legacy-system-modernization',NULL,'Smooth migration of outdated monolithic apps to modern Laravel, React, or cloud-native architectures.',NULL,2,1,'Legacy System Modernization — DnrCodex','Smooth migration of outdated monolithic apps to modern Laravel, React, or cloud-native architectures.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(35,9,'24/7 SLA Monitoring & Support','247-sla-monitoring-support',NULL,'Proactive uptime monitoring, dependency patching, server health checks, and rapid issue resolution.',NULL,3,1,'24/7 SLA Monitoring & Support — DnrCodex','Proactive uptime monitoring, dependency patching, server health checks, and rapid issue resolution.','2026-11-27 07:35:43','2026-11-27 07:35:43'),(36,9,'QA & Automated Testing','qa-automated-testing',NULL,'End-to-end functional testing, cross-device verification, and load testing before every major release.',NULL,4,1,'QA & Automated Testing — DnrCodex','End-to-end functional testing, cross-device verification, and load testing before every major release.','2026-11-27 07:35:43','2026-11-27 07:35:43');
/*!40000 ALTER TABLE `subservices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `teams`
--

DROP TABLE IF EXISTS `teams`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `teams` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `social_links` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `order_index` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `teams_chk_1` CHECK (json_valid(`social_links`))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `teams`
--

LOCK TABLES `teams` WRITE;
/*!40000 ALTER TABLE `teams` DISABLE KEYS */;
INSERT INTO `teams` VALUES (1,'Rushabh Desai','CEO & Founder',NULL,NULL,1,1,'2026-07-08 10:13:30','2026-07-08 10:13:30',NULL),(2,'Dixit Patel','Co-Founder & Technical Lead',NULL,NULL,1,2,'2026-07-08 10:13:30','2026-07-08 10:13:30',NULL),(3,'Jane Doe','Project Manager',NULL,NULL,1,3,'2026-07-08 10:13:30','2026-07-08 10:13:30',NULL);
/*!40000 ALTER TABLE `teams` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `technologies`
--

DROP TABLE IF EXISTS `technologies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `technologies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `technologies`
--

LOCK TABLES `technologies` WRITE;
/*!40000 ALTER TABLE `technologies` DISABLE KEYS */;
/*!40000 ALTER TABLE `technologies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `review` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint unsigned NOT NULL DEFAULT '5',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `order_index` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,'Rajesh Patel','Founder & Director, BamBam Cabs','DnrCodex engineered our entire BamBam Cabs ecosystem — web platform plus User, Partner, and Driver Flutter apps. Bookings, vendor onboarding, and live trip workflows run smoothly across cities.',5,'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=160&q=80',1,1,'2026-11-27 07:35:43','2026-11-27 07:35:43',NULL),(2,'Vikram Shah','Co-Founder, Yokredd Hospitality','Building a multi-vendor hotel booking marketplace like MakeMyTrip required clean architecture. DnrCodex delivered our partner onboarding, smart search, and membership system ahead of schedule.',5,'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=160&q=80',1,2,'2026-11-27 07:35:43','2026-11-27 07:35:43',NULL),(3,'Nikhil Mehta','Product Lead, Vedikvani','From multilingual Vedic astrology tools and Astro Shop on the web to both Vedikvani User and Partner Flutter apps, DnrCodex handled real-time consultations and UI polish exceptionally well.',5,'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=160&q=80',1,3,'2026-11-27 07:35:43','2026-11-27 07:35:43',NULL),(4,'Khushi Desai','Director, Book With Khushi','Our Laravel event marketplace and both Customer & Partner mobile apps transformed how venues and vendors connect with clients. Reliable backend, clean design, and quick support.',5,'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=160&q=80',1,4,'2026-11-27 07:35:43','2026-11-27 07:35:43',NULL),(5,'Sureshbhai Patel','Managing Partner, Sree Chemicals LLP','DnrCodex built a professional digital catalog for our Orvin cleaning range along with dealer and distributor registration portals. Our B2B inquiries and brochure downloads grew noticeably.',5,'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=160&q=80',1,5,'2026-11-27 07:35:43','2026-11-27 07:35:43',NULL),(6,'Amit Joshi','Founder, Policy Experts','Both our CodeIgniter advisory portal and the Policy Expert User & Khushi Investment Agent Flutter apps made policy tracking, renewals, and client advisory effortless for our team.',5,'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=160&q=80',1,6,'2026-11-27 07:35:43','2026-11-27 07:35:43',NULL);
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-28  7:21:19
