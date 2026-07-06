-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: peev_db
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `announcements`
--

DROP TABLE IF EXISTS `announcements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `announcements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `date` timestamp NULL DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL,
  `likes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`likes`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `announcements_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `announcements_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `announcements`
--

LOCK TABLES `announcements` WRITE;
/*!40000 ALTER TABLE `announcements` DISABLE KEYS */;
/*!40000 ALTER TABLE `announcements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `apartments`
--

DROP TABLE IF EXISTS `apartments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `apartments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Available',
  `amenities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`amenities`)),
  `imageUrl` varchar(255) DEFAULT NULL,
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  PRIMARY KEY (`id`),
  KEY `apartments_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `apartments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `apartments`
--

LOCK TABLES `apartments` WRITE;
/*!40000 ALTER TABLE `apartments` DISABLE KEYS */;
INSERT INTO `apartments` VALUES (1,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45','01','Executive Single Bedroom',2,200000.00,'A premium single bedroom with executive finishing for guests who want extra comfort. Featuring a dedicated work desk, kitchen access, and premium interior designed for the modern professional.','Available','[\"Wi-Fi\",\"Breakfast Included\",\"Kitchen Access\",\"Work Desk\",\"Premium Interior\",\"Air Conditioning\",\"Smart TV\"]','/assets/single (1).jpeg','[\"\\/assets\\/single (1).jpeg\",\"\\/assets\\/single (2).jpeg\",\"\\/assets\\/single (3).jpeg\",\"\\/assets\\/single (4).jpeg\",\"\\/assets\\/single (5).jpeg\",\"\\/assets\\/single (6).jpeg\",\"\\/assets\\/single (7).jpeg\",\"\\/assets\\/single (8).jpeg\",\"\\/assets\\/single (9).jpeg\"]'),(2,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45','11','Executive Single Bedroom',2,200000.00,'A premium single bedroom with executive finishing for guests who want extra comfort. Featuring a dedicated work desk, kitchen access, and premium interior designed for the modern professional.','Available','[\"Wi-Fi\",\"Breakfast Included\",\"Kitchen Access\",\"Work Desk\",\"Premium Interior\",\"Air Conditioning\",\"Smart TV\"]','/assets/single (1).jpeg','[\"\\/assets\\/single (1).jpeg\",\"\\/assets\\/single (2).jpeg\",\"\\/assets\\/single (3).jpeg\",\"\\/assets\\/single (4).jpeg\",\"\\/assets\\/single (5).jpeg\",\"\\/assets\\/single (6).jpeg\",\"\\/assets\\/single (7).jpeg\",\"\\/assets\\/single (8).jpeg\",\"\\/assets\\/single (9).jpeg\"]'),(3,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45','12','Deluxe Room- 1 King Bed',2,150000.00,'A premium deluxe room designed for comfort and relaxation, featuring a luxurious king-sized bed, sleek finishes, and a cozy setup.','Available','[\"Wi-Fi\",\"Breakfast Included\",\"Air Conditioning\",\"Smart TV\",\"Clean Bathroom\",\"24\\/7 Power\",\"Kitchenette\",\"Daily Housekeeping\"]','/assets/Deluxe room- 1king bed (1).jpeg','[\"\\/assets\\/Deluxe room- 1king bed (1).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (2).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (3).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (4).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (5).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (6).jpeg\"]'),(4,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45','13','Deluxe Room- 1 King Bed',2,150000.00,'A premium deluxe room designed for comfort and relaxation, featuring a luxurious king-sized bed, sleek finishes, and a cozy setup.','Available','[\"Wi-Fi\",\"Breakfast Included\",\"Air Conditioning\",\"Smart TV\",\"Clean Bathroom\",\"24\\/7 Power\",\"Kitchenette\",\"Daily Housekeeping\"]','/assets/Deluxe room- 1king bed (1).jpeg','[\"\\/assets\\/Deluxe room- 1king bed (1).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (2).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (3).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (4).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (5).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (6).jpeg\"]'),(5,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45','21','Royal Executive One Bedroom Suite',2,250000.00,'Experience unmatched premium comfort and elegance in the Royal Executive One Bedroom Suite. It features a spacious layout with a separate living room, dining room, fully-equipped kitchen.','Available','[\"1 Bedroom\",\"1 Bathroom\",\"Living Room\",\"Dining Room\",\"Full Kitchen\",\"Wi-Fi\",\"Breakfast Included\",\"Smart TV\",\"Air Conditioning\"]','/assets/First floor royal executive 1 bedroom suite (1).jpeg','[\"\\/assets\\/First floor royal executive 1 bedroom suite (1).jpeg\",\"\\/assets\\/First floor royal executive 1 bedroom suite (2).jpeg\",\"\\/assets\\/First floor royal executive 1 bedroom suite (3).jpeg\",\"\\/assets\\/First floor royal executive 1 bedroom suite (4).jpeg\",\"\\/assets\\/First floor royal executive 1 bedroom suite (5).jpeg\",\"\\/assets\\/First floor royal executive 1 bedroom suite (6).jpeg\",\"\\/assets\\/3rd floor royal executive 1 bedroom suite (1).jpeg\",\"\\/assets\\/3rd floor royal executive 1 bedroom suite (2).jpeg\",\"\\/assets\\/3rd floor royal executive 1 bedroom suite (3).jpeg\",\"\\/assets\\/3rd floor royal executive 1 bedroom suite (4).jpeg\",\"\\/assets\\/3rd floor royal executive 1 bedroom suite (5).jpeg\",\"\\/assets\\/3rd floor royal executive 1 bedroom suite (6).jpeg\"]'),(6,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45','22','Royal Executive One Bedroom Suite',2,250000.00,'Experience unmatched premium comfort and elegance in the Royal Executive One Bedroom Suite. It features a spacious layout with a separate living room, dining room, fully-equipped kitchen.','Available','[\"1 Bedroom\",\"1 Bathroom\",\"Living Room\",\"Dining Room\",\"Full Kitchen\",\"Wi-Fi\",\"Breakfast Included\",\"Smart TV\",\"Air Conditioning\"]','/assets/First floor royal executive 1 bedroom suite (1).jpeg','[\"\\/assets\\/First floor royal executive 1 bedroom suite (1).jpeg\",\"\\/assets\\/First floor royal executive 1 bedroom suite (2).jpeg\",\"\\/assets\\/First floor royal executive 1 bedroom suite (3).jpeg\",\"\\/assets\\/First floor royal executive 1 bedroom suite (4).jpeg\",\"\\/assets\\/First floor royal executive 1 bedroom suite (5).jpeg\",\"\\/assets\\/First floor royal executive 1 bedroom suite (6).jpeg\",\"\\/assets\\/3rd floor royal executive 1 bedroom suite (1).jpeg\",\"\\/assets\\/3rd floor royal executive 1 bedroom suite (2).jpeg\",\"\\/assets\\/3rd floor royal executive 1 bedroom suite (3).jpeg\",\"\\/assets\\/3rd floor royal executive 1 bedroom suite (4).jpeg\",\"\\/assets\\/3rd floor royal executive 1 bedroom suite (5).jpeg\",\"\\/assets\\/3rd floor royal executive 1 bedroom suite (6).jpeg\"]'),(7,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45','31','Royal Executive Two Bedroom Suite',4,450000.00,'Experience unmatched luxury and sophistication in the Royal Executive Two Bedroom Suite. Specially designed with high-end finishes, an expansive living area, a dedicated dining room, fully-equipped kitchen.','Available','[\"2 Bedrooms\",\"2 Bathrooms\",\"Living Area\",\"Dining Room\",\"Full Kitchen\",\"Wi-Fi\",\"Breakfast Included\",\"Smart TV\",\"Air Conditioning\"]','/assets/Royal Executive Two Bedroom Suite (1).jpeg','[\"\\/assets\\/Royal Executive Two Bedroom Suite (1).jpeg\",\"\\/assets\\/Royal Executive Two Bedroom Suite (2).jpeg\",\"\\/assets\\/Royal Executive Two Bedroom Suite (3).jpeg\",\"\\/assets\\/Royal Executive Two Bedroom Suite (4).jpeg\",\"\\/assets\\/Royal Executive Two Bedroom Suite (5).jpeg\",\"\\/assets\\/Royal Executive Two Bedroom Suite (6).jpeg\",\"\\/assets\\/Royal Executive Two Bedroom Suite (7).jpeg\",\"\\/assets\\/Royal Executive Two Bedroom Suite (8).jpeg\",\"\\/assets\\/Royal Executive Two Bedroom Suite (9).jpeg\",\"\\/assets\\/Royal Executive Two Bedroom Suite (10).jpeg\"]'),(8,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45','110','Executive Single Bedroom',2,200000.00,'A premium single bedroom with executive finishing for guests who want extra comfort. Featuring a dedicated work desk, kitchen access, and premium interior designed for the modern professional.','Available','[\"Wi-Fi\",\"Breakfast Included\",\"Kitchen Access\",\"Work Desk\",\"Premium Interior\",\"Air Conditioning\",\"Smart TV\"]','/assets/single (1).jpeg','[\"\\/assets\\/single (1).jpeg\",\"\\/assets\\/single (2).jpeg\",\"\\/assets\\/single (3).jpeg\",\"\\/assets\\/single (4).jpeg\",\"\\/assets\\/single (5).jpeg\",\"\\/assets\\/single (6).jpeg\",\"\\/assets\\/single (7).jpeg\",\"\\/assets\\/single (8).jpeg\",\"\\/assets\\/single (9).jpeg\"]'),(9,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45','111','Executive Single Bedroom',2,200000.00,'A premium single bedroom with executive finishing for guests who want extra comfort. Featuring a dedicated work desk, kitchen access, and premium interior designed for the modern professional.','Available','[\"Wi-Fi\",\"Breakfast Included\",\"Kitchen Access\",\"Work Desk\",\"Premium Interior\",\"Air Conditioning\",\"Smart TV\"]','/assets/single (1).jpeg','[\"\\/assets\\/single (1).jpeg\",\"\\/assets\\/single (2).jpeg\",\"\\/assets\\/single (3).jpeg\",\"\\/assets\\/single (4).jpeg\",\"\\/assets\\/single (5).jpeg\",\"\\/assets\\/single (6).jpeg\",\"\\/assets\\/single (7).jpeg\",\"\\/assets\\/single (8).jpeg\",\"\\/assets\\/single (9).jpeg\"]'),(10,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45','112','Deluxe Room- 1 King Bed',2,150000.00,'A premium deluxe room designed for comfort and relaxation, featuring a luxurious king-sized bed, sleek finishes, and a cozy setup.','Available','[\"Wi-Fi\",\"Breakfast Included\",\"Air Conditioning\",\"Smart TV\",\"Clean Bathroom\",\"24\\/7 Power\",\"Kitchenette\",\"Daily Housekeeping\"]','/assets/Deluxe room- 1king bed (1).jpeg','[\"\\/assets\\/Deluxe room- 1king bed (1).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (2).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (3).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (4).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (5).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (6).jpeg\"]'),(11,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45','113','Deluxe Room- 1 King Bed',2,150000.00,'A premium deluxe room designed for comfort and relaxation, featuring a luxurious king-sized bed, sleek finishes, and a cozy setup.','Available','[\"Wi-Fi\",\"Breakfast Included\",\"Air Conditioning\",\"Smart TV\",\"Clean Bathroom\",\"24\\/7 Power\",\"Kitchenette\",\"Daily Housekeeping\"]','/assets/Deluxe room- 1king bed (1).jpeg','[\"\\/assets\\/Deluxe room- 1king bed (1).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (2).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (3).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (4).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (5).jpeg\",\"\\/assets\\/Deluxe room- 1king bed (6).jpeg\"]'),(12,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45','211','Royal Executive One Bedroom Suite',2,250000.00,'Experience unmatched premium comfort and elegance in the Royal Executive One Bedroom Suite. It features a spacious layout with a separate living room, dining room, fully-equipped kitchen.','Available','[\"1 Bedroom\",\"1 Bathroom\",\"Living Room\",\"Dining Room\",\"Full Kitchen\",\"Wi-Fi\",\"Breakfast Included\",\"Smart TV\",\"Air Conditioning\"]','/assets/First floor royal executive 1 bedroom suite (1).jpeg','[\"\\/assets\\/First floor royal executive 1 bedroom suite (1).jpeg\",\"\\/assets\\/First floor royal executive 1 bedroom suite (2).jpeg\",\"\\/assets\\/First floor royal executive 1 bedroom suite (3).jpeg\",\"\\/assets\\/First floor royal executive 1 bedroom suite (4).jpeg\",\"\\/assets\\/First floor royal executive 1 bedroom suite (5).jpeg\",\"\\/assets\\/First floor royal executive 1 bedroom suite (6).jpeg\",\"\\/assets\\/3rd floor royal executive 1 bedroom suite (1).jpeg\",\"\\/assets\\/3rd floor royal executive 1 bedroom suite (2).jpeg\",\"\\/assets\\/3rd floor royal executive 1 bedroom suite (3).jpeg\",\"\\/assets\\/3rd floor royal executive 1 bedroom suite (4).jpeg\",\"\\/assets\\/3rd floor royal executive 1 bedroom suite (5).jpeg\",\"\\/assets\\/3rd floor royal executive 1 bedroom suite (6).jpeg\"]'),(13,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45','222','Royal Executive Two Bedroom Suite',4,450000.00,'Experience unmatched luxury and sophistication in the Royal Executive Two Bedroom Suite. Specially designed with high-end finishes, an expansive living area, a dedicated dining room, fully-equipped kitchen.','Available','[\"2 Bedrooms\",\"2 Bathrooms\",\"Living Area\",\"Dining Room\",\"Full Kitchen\",\"Wi-Fi\",\"Breakfast Included\",\"Smart TV\",\"Air Conditioning\"]','/assets/Royal Executive Two Bedroom Suite (1).jpeg','[\"\\/assets\\/Royal Executive Two Bedroom Suite (1).jpeg\",\"\\/assets\\/Royal Executive Two Bedroom Suite (2).jpeg\",\"\\/assets\\/Royal Executive Two Bedroom Suite (3).jpeg\",\"\\/assets\\/Royal Executive Two Bedroom Suite (4).jpeg\",\"\\/assets\\/Royal Executive Two Bedroom Suite (5).jpeg\",\"\\/assets\\/Royal Executive Two Bedroom Suite (6).jpeg\",\"\\/assets\\/Royal Executive Two Bedroom Suite (7).jpeg\",\"\\/assets\\/Royal Executive Two Bedroom Suite (8).jpeg\",\"\\/assets\\/Royal Executive Two Bedroom Suite (9).jpeg\",\"\\/assets\\/Royal Executive Two Bedroom Suite (10).jpeg\"]'),(14,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45','311','King Executive Bedroom',2,250000.00,'A premium King Executive Bedroom designed for sophisticated comfort and top-tier relaxation. It comes equipped with a plush king-sized bed, high-end contemporary finishes.','Available','[\"King Size Bed\",\"Dining Area\",\"Wi-Fi\",\"Breakfast Included\",\"Air Conditioning\",\"Smart TV\",\"Clean Bathroom\",\"24\\/7 Power\"]','/assets/King executive room (1).jpeg','[\"\\/assets\\/King executive room (1).jpeg\",\"\\/assets\\/King executive room (2).jpeg\",\"\\/assets\\/King executive room (3).jpeg\",\"\\/assets\\/King executive room (4).jpeg\",\"\\/assets\\/King executive room (5).jpeg\",\"\\/assets\\/King executive room (6).jpeg\",\"\\/assets\\/King executive room (7).jpeg\"]');
/*!40000 ALTER TABLE `apartments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `app_settings`
--

DROP TABLE IF EXISTS `app_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `app_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `app_settings_tenant_id_key_unique` (`tenant_id`,`key`),
  CONSTRAINT `app_settings_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `app_settings`
--

LOCK TABLES `app_settings` WRITE;
/*!40000 ALTER TABLE `app_settings` DISABLE KEYS */;
/*!40000 ALTER TABLE `app_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendance_logs`
--

DROP TABLE IF EXISTS `attendance_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `attendance_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendance_logs`
--

LOCK TABLES `attendance_logs` WRITE;
/*!40000 ALTER TABLE `attendance_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `attendance_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_trails`
--

DROP TABLE IF EXISTS `audit_trails`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `audit_trails` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `model_type` varchar(255) DEFAULT NULL,
  `model_id` bigint(20) unsigned DEFAULT NULL,
  `changes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`changes`)),
  `ip_address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_trails_tenant_id_foreign` (`tenant_id`),
  KEY `audit_trails_user_id_foreign` (`user_id`),
  CONSTRAINT `audit_trails_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `audit_trails_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_trails`
--

LOCK TABLES `audit_trails` WRITE;
/*!40000 ALTER TABLE `audit_trails` DISABLE KEYS */;
/*!40000 ALTER TABLE `audit_trails` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `biometric_challenges`
--

DROP TABLE IF EXISTS `biometric_challenges`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `biometric_challenges` (
  `id` char(36) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `device_id` varchar(255) NOT NULL,
  `challenge` text NOT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `biometric_challenges_user_id_foreign` (`user_id`),
  CONSTRAINT `biometric_challenges_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `biometric_challenges`
--

LOCK TABLES `biometric_challenges` WRITE;
/*!40000 ALTER TABLE `biometric_challenges` DISABLE KEYS */;
/*!40000 ALTER TABLE `biometric_challenges` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bookings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `guestName` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `roomType` varchar(255) DEFAULT NULL,
  `checkIn` date DEFAULT NULL,
  `checkOut` date DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `amountPaid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `paymentStatus` varchar(255) DEFAULT NULL,
  `roomId` bigint(20) unsigned DEFAULT NULL,
  `roomNumber` varchar(255) DEFAULT NULL,
  `numberOfGuests` int(11) DEFAULT NULL,
  `specialRequests` text DEFAULT NULL,
  `source` varchar(255) DEFAULT NULL,
  `isLocked` tinyint(1) NOT NULL DEFAULT 0,
  `paystackRef` text DEFAULT NULL,
  `paymentMethod` varchar(255) DEFAULT NULL,
  `paymentRef` varchar(255) DEFAULT NULL,
  `checkoutPaid` decimal(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `bookings_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `bookings_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES (1,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45','John Doe',NULL,NULL,'Standard Room','2026-06-28','2026-07-03','Checked In',750.00,750.00,'Paid',NULL,'102',NULL,NULL,NULL,0,NULL,NULL,NULL,0.00),(2,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45','Jane Smith',NULL,NULL,'Penthouse','2026-06-29','2026-07-04','Checked In',4000.00,2000.00,'Partial',NULL,'301',NULL,NULL,NULL,0,NULL,NULL,NULL,0.00),(3,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45','Alice Johnson',NULL,NULL,'Standard Room','2026-07-05','2026-07-10','Confirmed',750.00,0.00,'Unpaid',NULL,'101',NULL,NULL,NULL,0,NULL,NULL,NULL,0.00);
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branches`
--

DROP TABLE IF EXISTS `branches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `branches` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `branches_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `branches_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branches`
--

LOCK TABLES `branches` WRITE;
/*!40000 ALTER TABLE `branches` DISABLE KEYS */;
/*!40000 ALTER TABLE `branches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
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
-- Table structure for table `comm_notifications`
--

DROP TABLE IF EXISTS `comm_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `comm_notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `targetEmail` varchar(255) DEFAULT NULL,
  `isAdmin` tinyint(1) NOT NULL DEFAULT 0,
  `read` tinyint(1) NOT NULL DEFAULT 0,
  `date` timestamp NULL DEFAULT NULL,
  `relatedId` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `comm_notifications_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `comm_notifications_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comm_notifications`
--

LOCK TABLES `comm_notifications` WRITE;
/*!40000 ALTER TABLE `comm_notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `comm_notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `community_posts`
--

DROP TABLE IF EXISTS `community_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `community_posts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `authorName` varchar(255) NOT NULL,
  `authorEmail` varchar(255) DEFAULT NULL,
  `date` timestamp NULL DEFAULT NULL,
  `likes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`likes`)),
  `comments` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`comments`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `community_posts_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `community_posts_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `community_posts`
--

LOCK TABLES `community_posts` WRITE;
/*!40000 ALTER TABLE `community_posts` DISABLE KEYS */;
/*!40000 ALTER TABLE `community_posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `digital_key_access_logs`
--

DROP TABLE IF EXISTS `digital_key_access_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `digital_key_access_logs` (
  `id` char(36) NOT NULL,
  `digital_key_id` char(36) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `method` varchar(255) NOT NULL,
  `granted` tinyint(1) NOT NULL,
  `reason` text DEFAULT NULL,
  `device_id` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `digital_key_access_logs_digital_key_id_foreign` (`digital_key_id`),
  CONSTRAINT `digital_key_access_logs_digital_key_id_foreign` FOREIGN KEY (`digital_key_id`) REFERENCES `digital_keys` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `digital_key_access_logs`
--

LOCK TABLES `digital_key_access_logs` WRITE;
/*!40000 ALTER TABLE `digital_key_access_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `digital_key_access_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `digital_keys`
--

DROP TABLE IF EXISTS `digital_keys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `digital_keys` (
  `id` char(36) NOT NULL,
  `booking_id` bigint(20) unsigned NOT NULL,
  `room_number` varchar(255) NOT NULL,
  `tenant_id` char(36) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `issued_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `last_synced_at` timestamp NULL DEFAULT NULL,
  `key_data` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `digital_keys_tenant_id_foreign` (`tenant_id`),
  KEY `digital_keys_booking_id_is_active_index` (`booking_id`,`is_active`),
  CONSTRAINT `digital_keys_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `digital_keys_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `digital_keys`
--

LOCK TABLES `digital_keys` WRITE;
/*!40000 ALTER TABLE `digital_keys` DISABLE KEYS */;
/*!40000 ALTER TABLE `digital_keys` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employee_access_logs`
--

DROP TABLE IF EXISTS `employee_access_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `employee_access_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employee_access_logs`
--

LOCK TABLES `employee_access_logs` WRITE;
/*!40000 ALTER TABLE `employee_access_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `employee_access_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employees`
--

DROP TABLE IF EXISTS `employees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `employees` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employees`
--

LOCK TABLES `employees` WRITE;
/*!40000 ALTER TABLE `employees` DISABLE KEYS */;
/*!40000 ALTER TABLE `employees` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `facility_bookings`
--

DROP TABLE IF EXISTS `facility_bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `facility_bookings` (
  `id` char(36) NOT NULL,
  `guest_id` bigint(20) unsigned NOT NULL,
  `facility_id` char(36) NOT NULL,
  `facility_type` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `number_of_guests` int(11) NOT NULL DEFAULT 1,
  `status` varchar(255) NOT NULL DEFAULT 'Confirmed',
  `tenant_id` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `facility_bookings_guest_id_foreign` (`guest_id`),
  KEY `facility_bookings_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `facility_bookings_guest_id_foreign` FOREIGN KEY (`guest_id`) REFERENCES `users` (`id`),
  CONSTRAINT `facility_bookings_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facility_bookings`
--

LOCK TABLES `facility_bookings` WRITE;
/*!40000 ALTER TABLE `facility_bookings` DISABLE KEYS */;
/*!40000 ALTER TABLE `facility_bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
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
-- Table structure for table `fb_menu_status`
--

DROP TABLE IF EXISTS `fb_menu_status`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fb_menu_status` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `item_id` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fb_menu_status_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `fb_menu_status_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fb_menu_status`
--

LOCK TABLES `fb_menu_status` WRITE;
/*!40000 ALTER TABLE `fb_menu_status` DISABLE KEYS */;
/*!40000 ALTER TABLE `fb_menu_status` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `finance_ledger`
--

DROP TABLE IF EXISTS `finance_ledger`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `finance_ledger` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `month` varchar(255) NOT NULL,
  `revenue` decimal(15,2) NOT NULL DEFAULT 0.00,
  `expense` decimal(15,2) NOT NULL DEFAULT 0.00,
  `profit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `finance_ledger_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `finance_ledger_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `finance_ledger`
--

LOCK TABLES `finance_ledger` WRITE;
/*!40000 ALTER TABLE `finance_ledger` DISABLE KEYS */;
/*!40000 ALTER TABLE `finance_ledger` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `guest_reviews`
--

DROP TABLE IF EXISTS `guest_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `guest_reviews` (
  `id` char(36) NOT NULL,
  `guest_id` bigint(20) unsigned NOT NULL,
  `booking_id` bigint(20) unsigned NOT NULL,
  `overall_rating` int(11) NOT NULL,
  `cleanliness` int(11) NOT NULL,
  `comfort` int(11) NOT NULL,
  `location` int(11) NOT NULL,
  `staff_rating` int(11) NOT NULL,
  `value` int(11) NOT NULL,
  `comment` text DEFAULT NULL,
  `is_anonymous` tinyint(1) NOT NULL DEFAULT 0,
  `staff_reply` text DEFAULT NULL,
  `tenant_id` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `guest_reviews_guest_id_foreign` (`guest_id`),
  KEY `guest_reviews_booking_id_foreign` (`booking_id`),
  KEY `guest_reviews_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `guest_reviews_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`),
  CONSTRAINT `guest_reviews_guest_id_foreign` FOREIGN KEY (`guest_id`) REFERENCES `users` (`id`),
  CONSTRAINT `guest_reviews_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `guest_reviews`
--

LOCK TABLES `guest_reviews` WRITE;
/*!40000 ALTER TABLE `guest_reviews` DISABLE KEYS */;
/*!40000 ALTER TABLE `guest_reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gym_members`
--

DROP TABLE IF EXISTS `gym_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `gym_members` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `membership_type` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Active',
  `joined_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `gym_members_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `gym_members_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gym_members`
--

LOCK TABLES `gym_members` WRITE;
/*!40000 ALTER TABLE `gym_members` DISABLE KEYS */;
INSERT INTO `gym_members` VALUES (1,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','Bob Builder',NULL,'Premium','Active','2026-04-30 12:06:45','2026-06-30 12:06:45','2026-06-30 12:06:45');
/*!40000 ALTER TABLE `gym_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `helpdesk_tickets`
--

DROP TABLE IF EXISTS `helpdesk_tickets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `helpdesk_tickets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `guestName` varchar(255) NOT NULL,
  `guestEmail` varchar(255) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Open',
  `date` timestamp NULL DEFAULT NULL,
  `messages` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`messages`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `helpdesk_tickets_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `helpdesk_tickets_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `helpdesk_tickets`
--

LOCK TABLES `helpdesk_tickets` WRITE;
/*!40000 ALTER TABLE `helpdesk_tickets` DISABLE KEYS */;
INSERT INTO `helpdesk_tickets` VALUES (1,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','John Doe',NULL,'Extra Towels Please','Request','Open','2026-06-30 12:06:45',NULL,'2026-06-30 12:06:45','2026-06-30 12:06:45');
/*!40000 ALTER TABLE `helpdesk_tickets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `housekeeping_tasks`
--

DROP TABLE IF EXISTS `housekeeping_tasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `housekeeping_tasks` (
  `id` char(36) NOT NULL,
  `assigned_to` bigint(20) unsigned DEFAULT NULL,
  `assigned_by` bigint(20) unsigned DEFAULT NULL,
  `room_number` varchar(255) NOT NULL,
  `block` varchar(255) NOT NULL,
  `task_type` varchar(255) NOT NULL,
  `priority` varchar(255) NOT NULL DEFAULT 'Medium',
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `scheduled_date` date NOT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `verified_by` bigint(20) unsigned DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `before_photos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '[]' CHECK (json_valid(`before_photos`)),
  `after_photos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '[]' CHECK (json_valid(`after_photos`)),
  `supplies_used` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '[]' CHECK (json_valid(`supplies_used`)),
  `condition_before` varchar(255) DEFAULT NULL,
  `condition_after` varchar(255) DEFAULT NULL,
  `guest_in_room` tinyint(1) NOT NULL DEFAULT 0,
  `do_not_disturb` tinyint(1) NOT NULL DEFAULT 0,
  `tenant_id` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `housekeeping_tasks_assigned_by_foreign` (`assigned_by`),
  KEY `housekeeping_tasks_verified_by_foreign` (`verified_by`),
  KEY `housekeeping_tasks_tenant_id_foreign` (`tenant_id`),
  KEY `housekeeping_tasks_assigned_to_scheduled_date_index` (`assigned_to`,`scheduled_date`),
  KEY `housekeeping_tasks_status_index` (`status`),
  CONSTRAINT `housekeeping_tasks_assigned_by_foreign` FOREIGN KEY (`assigned_by`) REFERENCES `staff_accounts` (`id`),
  CONSTRAINT `housekeeping_tasks_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `staff_accounts` (`id`),
  CONSTRAINT `housekeeping_tasks_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `housekeeping_tasks_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `staff_accounts` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `housekeeping_tasks`
--

LOCK TABLES `housekeeping_tasks` WRITE;
/*!40000 ALTER TABLE `housekeeping_tasks` DISABLE KEYS */;
/*!40000 ALTER TABLE `housekeeping_tasks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory_counts`
--

DROP TABLE IF EXISTS `inventory_counts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventory_counts` (
  `id` char(36) NOT NULL,
  `item_id` char(36) NOT NULL,
  `counted_by` bigint(20) unsigned NOT NULL,
  `expected_qty` int(11) NOT NULL,
  `actual_qty` int(11) NOT NULL,
  `variance` int(11) NOT NULL,
  `notes` text DEFAULT NULL,
  `counted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `tenant_id` char(36) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `inventory_counts_item_id_foreign` (`item_id`),
  KEY `inventory_counts_counted_by_foreign` (`counted_by`),
  KEY `inventory_counts_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `inventory_counts_counted_by_foreign` FOREIGN KEY (`counted_by`) REFERENCES `staff_accounts` (`id`),
  CONSTRAINT `inventory_counts_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `inventory_items` (`id`),
  CONSTRAINT `inventory_counts_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory_counts`
--

LOCK TABLES `inventory_counts` WRITE;
/*!40000 ALTER TABLE `inventory_counts` DISABLE KEYS */;
/*!40000 ALTER TABLE `inventory_counts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory_items`
--

DROP TABLE IF EXISTS `inventory_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventory_items` (
  `id` char(36) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `sku` varchar(255) NOT NULL,
  `unit` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `min_threshold` int(11) NOT NULL DEFAULT 10,
  `max_threshold` int(11) NOT NULL DEFAULT 100,
  `unit_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `location` varchar(255) DEFAULT NULL,
  `last_counted_at` timestamp NULL DEFAULT NULL,
  `last_restocked_at` timestamp NULL DEFAULT NULL,
  `tenant_id` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inventory_items_tenant_id_category_index` (`tenant_id`,`category`),
  CONSTRAINT `inventory_items_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory_items`
--

LOCK TABLES `inventory_items` WRITE;
/*!40000 ALTER TABLE `inventory_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `inventory_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory_transactions`
--

DROP TABLE IF EXISTS `inventory_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventory_transactions` (
  `id` char(36) NOT NULL,
  `tenant_id` char(36) NOT NULL,
  `inventory_item_id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `recorded_by` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inventory_transactions_inventory_item_id_foreign` (`inventory_item_id`),
  KEY `inventory_transactions_tenant_id_index` (`tenant_id`),
  CONSTRAINT `inventory_transactions_inventory_item_id_foreign` FOREIGN KEY (`inventory_item_id`) REFERENCES `inventory_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory_transactions`
--

LOCK TABLES `inventory_transactions` WRITE;
/*!40000 ALTER TABLE `inventory_transactions` DISABLE KEYS */;
/*!40000 ALTER TABLE `inventory_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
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
-- Table structure for table `leave_requests`
--

DROP TABLE IF EXISTS `leave_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `leave_requests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `leave_requests`
--

LOCK TABLES `leave_requests` WRITE;
/*!40000 ALTER TABLE `leave_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `leave_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `login_logs`
--

DROP TABLE IF EXISTS `login_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `login_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `logged_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `login_logs_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `login_logs_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `login_logs`
--

LOCK TABLES `login_logs` WRITE;
/*!40000 ALTER TABLE `login_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `login_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `maintenance_requests`
--

DROP TABLE IF EXISTS `maintenance_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `maintenance_requests` (
  `id` char(36) NOT NULL,
  `reported_by` bigint(20) unsigned NOT NULL,
  `assigned_to` bigint(20) unsigned DEFAULT NULL,
  `room_number` varchar(255) DEFAULT NULL,
  `public_area` varchar(255) DEFAULT NULL,
  `category` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `priority` varchar(255) NOT NULL DEFAULT 'Medium',
  `status` varchar(255) NOT NULL DEFAULT 'Reported',
  `before_photos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '[]' CHECK (json_valid(`before_photos`)),
  `after_photos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '[]' CHECK (json_valid(`after_photos`)),
  `parts_used` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '[]' CHECK (json_valid(`parts_used`)),
  `estimated_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `actual_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `reported_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `assigned_at` timestamp NULL DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `tenant_id` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `maintenance_requests_reported_by_foreign` (`reported_by`),
  KEY `maintenance_requests_assigned_to_foreign` (`assigned_to`),
  KEY `maintenance_requests_tenant_id_foreign` (`tenant_id`),
  KEY `maintenance_requests_status_priority_index` (`status`,`priority`),
  CONSTRAINT `maintenance_requests_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `staff_accounts` (`id`),
  CONSTRAINT `maintenance_requests_reported_by_foreign` FOREIGN KEY (`reported_by`) REFERENCES `staff_accounts` (`id`),
  CONSTRAINT `maintenance_requests_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `maintenance_requests`
--

LOCK TABLES `maintenance_requests` WRITE;
/*!40000 ALTER TABLE `maintenance_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `maintenance_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menu_items`
--

DROP TABLE IF EXISTS `menu_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `menu_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `category` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `dietary_info` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`dietary_info`)),
  `prep_time_minutes` int(11) NOT NULL DEFAULT 15,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `menu_items_tenant_id_category_index` (`tenant_id`,`category`),
  KEY `menu_items_tenant_id_is_available_index` (`tenant_id`,`is_available`),
  CONSTRAINT `menu_items_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menu_items`
--

LOCK TABLES `menu_items` WRITE;
/*!40000 ALTER TABLE `menu_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `menu_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_06_20_000000_create_hotel_tables',1),(5,'2026_06_20_212759_add_columns_to_bookings_and_apartments',1),(6,'2026_06_20_220335_create_phase_one_tables',1),(7,'2026_06_20_224936_create_personal_access_tokens_table',1),(8,'2026_06_20_225316_add_tenant_id_to_users_table',1),(9,'2026_06_23_103332_create_employees_table',1),(10,'2026_06_23_103333_create_leave_requests_table',1),(11,'2026_06_23_103334_create_attendance_logs_table',1),(12,'2026_06_23_103335_create_payroll_logs_table',1),(13,'2026_06_23_103336_create_visitors_table',1),(14,'2026_06_23_103337_create_pre_registrations_table',1),(15,'2026_06_23_103338_create_employee_access_logs_table',1),(16,'2026_06_23_103339_create_room_conditions_table',1),(17,'2026_06_23_124317_create_dashboard_missing_tables',1),(18,'2026_06_24_000000_create_mobile_app_tables',1),(19,'2026_06_24_010000_create_menu_items_table',1),(20,'2026_06_24_020000_create_payments_table',1),(21,'2026_06_26_131534_add_subscription_fields_to_tenants_table',1),(22,'2026_06_26_141514_add_images_to_apartments_table',1),(23,'2026_06_29_121849_create_inventory_transactions_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notification_preferences`
--

DROP TABLE IF EXISTS `notification_preferences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notification_preferences` (
  `id` char(36) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `user_type` varchar(255) NOT NULL,
  `push_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `email_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `sms_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `quiet_hours_start` time DEFAULT NULL,
  `quiet_hours_end` time DEFAULT NULL,
  `preferences` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '{}' CHECK (json_valid(`preferences`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `notification_preferences_user_id_user_type_unique` (`user_id`,`user_type`),
  CONSTRAINT `notification_preferences_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notification_preferences`
--

LOCK TABLES `notification_preferences` WRITE;
/*!40000 ALTER TABLE `notification_preferences` DISABLE KEYS */;
/*!40000 ALTER TABLE `notification_preferences` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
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
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` char(36) NOT NULL,
  `payable_type` varchar(255) NOT NULL,
  `payable_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `reference` varchar(255) NOT NULL,
  `gateway` varchar(255) NOT NULL DEFAULT 'paystack',
  `amount` decimal(12,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'NGN',
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `gateway_status` varchar(255) DEFAULT NULL,
  `channel` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `gateway_response` text DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_reference_unique` (`reference`),
  KEY `payments_payable_type_payable_id_index` (`payable_type`,`payable_id`),
  KEY `payments_reference_index` (`reference`),
  KEY `payments_user_id_status_index` (`user_id`,`status`),
  CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payroll_logs`
--

DROP TABLE IF EXISTS `payroll_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payroll_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payroll_logs`
--

LOCK TABLES `payroll_logs` WRITE;
/*!40000 ALTER TABLE `payroll_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `payroll_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `plans`
--

DROP TABLE IF EXISTS `plans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `plans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `status` varchar(255) NOT NULL DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `plans`
--

LOCK TABLES `plans` WRITE;
/*!40000 ALTER TABLE `plans` DISABLE KEYS */;
/*!40000 ALTER TABLE `plans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pool_visitors`
--

DROP TABLE IF EXISTS `pool_visitors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pool_visitors` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `guest_name` varchar(255) NOT NULL,
  `room_number` varchar(255) DEFAULT NULL,
  `entry_time` timestamp NULL DEFAULT NULL,
  `exit_time` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pool_visitors_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `pool_visitors_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pool_visitors`
--

LOCK TABLES `pool_visitors` WRITE;
/*!40000 ALTER TABLE `pool_visitors` DISABLE KEYS */;
INSERT INTO `pool_visitors` VALUES (1,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','Jane Smith','301','2026-06-30 11:06:45',NULL,'2026-06-30 12:06:45','2026-06-30 12:06:45');
/*!40000 ALTER TABLE `pool_visitors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pre_registrations`
--

DROP TABLE IF EXISTS `pre_registrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pre_registrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pre_registrations`
--

LOCK TABLES `pre_registrations` WRITE;
/*!40000 ALTER TABLE `pre_registrations` DISABLE KEYS */;
/*!40000 ALTER TABLE `pre_registrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `push_notifications`
--

DROP TABLE IF EXISTS `push_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `push_notifications` (
  `id` char(36) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `user_type` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data`)),
  `read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `push_notifications_user_id_user_type_index` (`user_id`,`user_type`),
  KEY `push_notifications_user_id_read_index` (`user_id`,`read`),
  CONSTRAINT `push_notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `push_notifications`
--

LOCK TABLES `push_notifications` WRITE;
/*!40000 ALTER TABLE `push_notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `push_notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `restaurant_orders`
--

DROP TABLE IF EXISTS `restaurant_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `restaurant_orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `room_number` varchar(255) DEFAULT NULL,
  `table_number` varchar(255) DEFAULT NULL,
  `items` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`items`)),
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_status` varchar(255) NOT NULL DEFAULT 'unpaid',
  `payment_reference` varchar(255) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `restaurant_orders_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `restaurant_orders_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `restaurant_orders`
--

LOCK TABLES `restaurant_orders` WRITE;
/*!40000 ALTER TABLE `restaurant_orders` DISABLE KEYS */;
INSERT INTO `restaurant_orders` VALUES (1,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','102',NULL,'\"[\\\"Burger\\\",\\\"Fries\\\",\\\"Coke\\\"]\"','Delivered',25.50,'unpaid',NULL,NULL,'2026-06-30 12:06:45','2026-06-30 12:06:45'),(2,'019f18a3-9e3c-711c-9522-ec1b7a5655f6',NULL,'T-5','\"[\\\"Steak\\\",\\\"Wine\\\"]\"','Preparing',85.00,'unpaid',NULL,NULL,'2026-06-30 12:06:45','2026-06-30 12:06:45');
/*!40000 ALTER TABLE `restaurant_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `room_conditions`
--

DROP TABLE IF EXISTS `room_conditions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `room_conditions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `room_number` varchar(255) DEFAULT NULL,
  `condition` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `last_inspected_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `room_conditions_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `room_conditions_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `room_conditions`
--

LOCK TABLES `room_conditions` WRITE;
/*!40000 ALTER TABLE `room_conditions` DISABLE KEYS */;
/*!40000 ALTER TABLE `room_conditions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `room_types`
--

DROP TABLE IF EXISTS `room_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `room_types` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `base_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `room_types_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `room_types_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `room_types`
--

LOCK TABLES `room_types` WRITE;
/*!40000 ALTER TABLE `room_types` DISABLE KEYS */;
/*!40000 ALTER TABLE `room_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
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
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staff_accounts`
--

DROP TABLE IF EXISTS `staff_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `staff_accounts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `staff_accounts_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `staff_accounts_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff_accounts`
--

LOCK TABLES `staff_accounts` WRITE;
/*!40000 ALTER TABLE `staff_accounts` DISABLE KEYS */;
INSERT INTO `staff_accounts` VALUES (1,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','Super Admin','admin@peev.com','Admin','+2348000000001','$2y$12$JcUrPRnkaIUJem6tWB2TuuMhGfHrSdjI65lTmg1kzaBEXimxYDDai',1,'2026-06-30 12:06:44','2026-06-30 12:16:36'),(2,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','Jane Desk','frontdesk@peev.com','Front Desk','+2348000000002','$2y$12$JcUrPRnkaIUJem6tWB2TuuMhGfHrSdjI65lTmg1kzaBEXimxYDDai',1,'2026-06-30 12:06:44','2026-06-30 12:16:36'),(3,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','Chef Gordon','kitchen@peev.com','Kitchen','+2348000000003','$2y$12$JcUrPRnkaIUJem6tWB2TuuMhGfHrSdjI65lTmg1kzaBEXimxYDDai',1,'2026-06-30 12:06:44','2026-06-30 12:16:36'),(4,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','Chief Security','security@peev.com','Security','+2348000000004','$2y$12$JcUrPRnkaIUJem6tWB2TuuMhGfHrSdjI65lTmg1kzaBEXimxYDDai',1,'2026-06-30 12:16:36','2026-06-30 12:16:36');
/*!40000 ALTER TABLE `staff_accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staff_jobs`
--

DROP TABLE IF EXISTS `staff_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `staff_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `department` varchar(255) NOT NULL,
  `priority` varchar(255) NOT NULL DEFAULT 'Medium',
  `assignedTo` varchar(255) NOT NULL DEFAULT 'Unassigned',
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `notes` text DEFAULT NULL,
  `createdBy` varchar(255) NOT NULL DEFAULT 'System',
  `tenant_id` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `staff_jobs_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `staff_jobs_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff_jobs`
--

LOCK TABLES `staff_jobs` WRITE;
/*!40000 ALTER TABLE `staff_jobs` DISABLE KEYS */;
INSERT INTO `staff_jobs` VALUES (1,'Clean Room 101',NULL,'Housekeeping','High','Mary','Pending',NULL,'System','019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45'),(2,'Fix AC in Room 201',NULL,'Maintenance','Critical','John','In Progress',NULL,'System','019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45'),(3,'Restock Minibar in 202',NULL,'F&B','Medium','David','Completed',NULL,'System','019f18a3-9e3c-711c-9522-ec1b7a5655f6','2026-06-30 12:06:45','2026-06-30 12:06:45');
/*!40000 ALTER TABLE `staff_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staff_roles`
--

DROP TABLE IF EXISTS `staff_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `staff_roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` char(36) NOT NULL,
  `name` varchar(255) NOT NULL,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`permissions`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `staff_roles_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `staff_roles_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff_roles`
--

LOCK TABLES `staff_roles` WRITE;
/*!40000 ALTER TABLE `staff_roles` DISABLE KEYS */;
INSERT INTO `staff_roles` VALUES (1,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','Admin','\"{\\\"all\\\":true}\"','2026-06-30 12:06:44','2026-06-30 12:06:44'),(2,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','Front Desk','\"{\\\"bookings.view\\\":true,\\\"bookings.create\\\":true,\\\"bookings.edit\\\":true,\\\"guests.view\\\":true}\"','2026-06-30 12:06:44','2026-06-30 12:06:44'),(3,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','Kitchen','\"{\\\"orders.view\\\":true,\\\"orders.update\\\":true,\\\"menu.edit\\\":true}\"','2026-06-30 12:06:44','2026-06-30 12:06:44'),(4,'019f18a3-9e3c-711c-9522-ec1b7a5655f6','Security','\"{\\\"guests.view\\\":true,\\\"visitors.view\\\":true,\\\"visitors.create\\\":true}\"','2026-06-30 12:16:36','2026-06-30 12:16:36');
/*!40000 ALTER TABLE `staff_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staff_shifts`
--

DROP TABLE IF EXISTS `staff_shifts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `staff_shifts` (
  `id` char(36) NOT NULL,
  `staff_id` bigint(20) unsigned NOT NULL,
  `date` date NOT NULL,
  `shift_type` varchar(255) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `break_start` time DEFAULT NULL,
  `break_end` time DEFAULT NULL,
  `assigned_zone` varchar(255) DEFAULT NULL,
  `tenant_id` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `staff_shifts_tenant_id_foreign` (`tenant_id`),
  KEY `staff_shifts_staff_id_date_index` (`staff_id`,`date`),
  CONSTRAINT `staff_shifts_staff_id_foreign` FOREIGN KEY (`staff_id`) REFERENCES `staff_accounts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `staff_shifts_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff_shifts`
--

LOCK TABLES `staff_shifts` WRITE;
/*!40000 ALTER TABLE `staff_shifts` DISABLE KEYS */;
/*!40000 ALTER TABLE `staff_shifts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tenants`
--

DROP TABLE IF EXISTS `tenants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tenants` (
  `id` char(36) NOT NULL,
  `name` varchar(255) NOT NULL,
  `subdomain` varchar(255) NOT NULL,
  `owner_email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `plan` varchar(255) NOT NULL DEFAULT 'Trial (30 days)',
  `subscription_status` varchar(255) NOT NULL DEFAULT 'trialing',
  `subscription_ends_at` timestamp NULL DEFAULT NULL,
  `paystack_customer_code` varchar(255) DEFAULT NULL,
  `paystack_subscription_code` varchar(255) DEFAULT NULL,
  `custom_domain` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tenants_subdomain_unique` (`subdomain`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tenants`
--

LOCK TABLES `tenants` WRITE;
/*!40000 ALTER TABLE `tenants` DISABLE KEYS */;
INSERT INTO `tenants` VALUES ('019f18a3-9e3c-711c-9522-ec1b7a5655f6','Peev Abuja','abuja','admin@peev.local','+234800000000','Enterprise','trialing',NULL,NULL,NULL,'peev.local','2026-06-30 12:06:43','2026-06-30 12:06:43');
/*!40000 ALTER TABLE `tenants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_devices`
--

DROP TABLE IF EXISTS `user_devices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_devices` (
  `id` char(36) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `platform` varchar(255) NOT NULL,
  `device_id` varchar(255) NOT NULL,
  `device_name` varchar(255) DEFAULT NULL,
  `push_token` text DEFAULT NULL,
  `push_token_expires_at` timestamp NULL DEFAULT NULL,
  `biometric_key` text DEFAULT NULL,
  `is_trusted` tinyint(1) NOT NULL DEFAULT 0,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_devices_user_id_device_id_unique` (`user_id`,`device_id`),
  KEY `user_devices_push_token_index` (`push_token`(768)),
  CONSTRAINT `user_devices_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_devices`
--

LOCK TABLES `user_devices` WRITE;
/*!40000 ALTER TABLE `user_devices` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_devices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tenant_id` char(36) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Super Admin','admin@peev.com',NULL,'$2y$12$JcUrPRnkaIUJem6tWB2TuuMhGfHrSdjI65lTmg1kzaBEXimxYDDai',NULL,'2026-06-30 12:06:44','2026-06-30 12:16:36','019f18a3-9e3c-711c-9522-ec1b7a5655f6'),(2,'Jane Desk','frontdesk@peev.com',NULL,'$2y$12$JcUrPRnkaIUJem6tWB2TuuMhGfHrSdjI65lTmg1kzaBEXimxYDDai',NULL,'2026-06-30 12:06:44','2026-06-30 12:16:36','019f18a3-9e3c-711c-9522-ec1b7a5655f6'),(3,'Chef Gordon','kitchen@peev.com',NULL,'$2y$12$JcUrPRnkaIUJem6tWB2TuuMhGfHrSdjI65lTmg1kzaBEXimxYDDai',NULL,'2026-06-30 12:06:44','2026-06-30 12:16:36','019f18a3-9e3c-711c-9522-ec1b7a5655f6'),(4,'Demo Guest','guest@example.com',NULL,'$2y$12$JcUrPRnkaIUJem6tWB2TuuMhGfHrSdjI65lTmg1kzaBEXimxYDDai',NULL,'2026-06-30 12:06:44','2026-06-30 12:16:36','019f18a3-9e3c-711c-9522-ec1b7a5655f6'),(5,'Chief Security','security@peev.com',NULL,'$2y$12$JcUrPRnkaIUJem6tWB2TuuMhGfHrSdjI65lTmg1kzaBEXimxYDDai',NULL,'2026-06-30 12:16:36','2026-06-30 12:16:36','019f18a3-9e3c-711c-9522-ec1b7a5655f6');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `visitors`
--

DROP TABLE IF EXISTS `visitors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `visitors` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `visitors`
--

LOCK TABLES `visitors` WRITE;
/*!40000 ALTER TABLE `visitors` DISABLE KEYS */;
/*!40000 ALTER TABLE `visitors` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-30 15:39:37
