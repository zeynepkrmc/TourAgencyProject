CREATE DATABASE  IF NOT EXISTS `travel_planner` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `travel_planner`;
-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: localhost    Database: travel_planner
-- ------------------------------------------------------
-- Server version	8.0.46

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bookings` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `trip_id` int unsigned DEFAULT NULL,
  `template_id` int unsigned DEFAULT NULL,
  `quote_id` int unsigned DEFAULT NULL,
  `number_of_travelers` int unsigned NOT NULL DEFAULT '1',
  `total_price` decimal(12,2) DEFAULT NULL,
  `currency` char(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EUR',
  `status` enum('pending','confirmed','cancelled','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `trip_id` (`trip_id`),
  KEY `template_id` (`template_id`),
  KEY `quote_id` (`quote_id`),
  CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `bookings_ibfk_3` FOREIGN KEY (`template_id`) REFERENCES `trip_templates` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `bookings_ibfk_4` FOREIGN KEY (`quote_id`) REFERENCES `trip_quotes` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES (1,1,NULL,1,NULL,1,300.00,'EUR','cancelled',NULL,'2026-11-04 13:08:30','2026-11-04 13:21:07'),(2,1,NULL,1,NULL,1,300.00,'EUR','cancelled',NULL,'2026-11-04 13:18:02','2026-11-04 13:21:21'),(3,1,NULL,1,NULL,2,600.00,'EUR','cancelled',NULL,'2026-11-04 13:19:10','2026-11-04 13:21:20'),(4,1,NULL,1,NULL,6,1800.00,'EUR','confirmed',NULL,'2026-11-04 13:19:16','2026-11-04 13:21:12'),(5,1,NULL,1,NULL,2,600.00,'EUR','confirmed',NULL,'2026-11-04 13:34:12','2026-11-04 13:34:55'),(6,1,NULL,4,NULL,4,1400.00,'EUR','confirmed',NULL,'2026-11-05 13:03:17','2026-11-05 13:05:42'),(7,1,NULL,5,NULL,1,120.00,'EUR','confirmed',NULL,'2026-11-24 14:40:14','2026-12-01 15:52:48'),(8,1,NULL,4,NULL,1,350.00,'EUR','confirmed',NULL,'2026-12-01 14:07:42','2026-12-01 15:52:47'),(9,1,NULL,4,NULL,15,5250.00,'EUR','confirmed',NULL,'2026-12-01 15:52:07','2026-12-01 15:52:46');
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `check_booking_insert` BEFORE INSERT ON `bookings` FOR EACH ROW BEGIN
    IF (
        (NEW.trip_id IS NULL AND NEW.template_id IS NULL)
        OR
        (NEW.trip_id IS NOT NULL AND NEW.template_id IS NOT NULL)
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Select exactly one booking type';
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `check_booking_update` BEFORE UPDATE ON `bookings` FOR EACH ROW BEGIN
    IF (
        (NEW.trip_id IS NULL AND NEW.template_id IS NULL)
        OR
        (NEW.trip_id IS NOT NULL AND NEW.template_id IS NOT NULL)
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Select exactly one booking type';
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `cities`
--

DROP TABLE IF EXISTS `cities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cities` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `country_id` int unsigned NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_city_country` (`country_id`),
  CONSTRAINT `cities_ibfk_1` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cities`
--

LOCK TABLES `cities` WRITE;
/*!40000 ALTER TABLE `cities` DISABLE KEYS */;
/*!40000 ALTER TABLE `cities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `countries`
--

DROP TABLE IF EXISTS `countries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `countries` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` char(2) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `countries`
--

LOCK TABLES `countries` WRITE;
/*!40000 ALTER TABLE `countries` DISABLE KEYS */;
/*!40000 ALTER TABLE `countries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `favorites`
--

DROP TABLE IF EXISTS `favorites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `favorites` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `place_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`,`place_id`),
  KEY `idx_favorite_user` (`user_id`),
  KEY `idx_favorite_place` (`place_id`),
  CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`place_id`) REFERENCES `places` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `favorites`
--

LOCK TABLES `favorites` WRITE;
/*!40000 ALTER TABLE `favorites` DISABLE KEYS */;
/*!40000 ALTER TABLE `favorites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotels_and_hostels`
--

DROP TABLE IF EXISTS `hotels_and_hostels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hotels_and_hostels` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `city_id` int unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('hotel','hostel') COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `address` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stars` int DEFAULT NULL,
  `price_per_night` decimal(10,2) DEFAULT NULL,
  `currency` char(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EUR',
  `image` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `city_id` (`city_id`),
  CONSTRAINT `hotels_and_hostels_ibfk_1` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotels_and_hostels`
--

LOCK TABLES `hotels_and_hostels` WRITE;
/*!40000 ALTER TABLE `hotels_and_hostels` DISABLE KEYS */;
/*!40000 ALTER TABLE `hotels_and_hostels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `place_categories`
--

DROP TABLE IF EXISTS `place_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `place_categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `place_categories`
--

LOCK TABLES `place_categories` WRITE;
/*!40000 ALTER TABLE `place_categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `place_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `places`
--

DROP TABLE IF EXISTS `places`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `places` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `city_id` int unsigned NOT NULL,
  `category_id` int unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `address` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `image` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `opening_hours` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `average_price` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_place_city` (`city_id`),
  KEY `idx_place_category` (`category_id`),
  CONSTRAINT `places_ibfk_1` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `places_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `place_categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `places`
--

LOCK TABLES `places` WRITE;
/*!40000 ALTER TABLE `places` DISABLE KEYS */;
/*!40000 ALTER TABLE `places` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `template_activities`
--

DROP TABLE IF EXISTS `template_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `template_activities` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `template_day_id` int unsigned NOT NULL,
  `place_id` int unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `activity_order` int unsigned NOT NULL,
  `estimated_cost` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_template_activity_day` (`template_day_id`),
  KEY `idx_template_activity_place` (`place_id`),
  CONSTRAINT `template_activities_ibfk_1` FOREIGN KEY (`template_day_id`) REFERENCES `template_days` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `template_activities_ibfk_2` FOREIGN KEY (`place_id`) REFERENCES `places` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `template_activities`
--

LOCK TABLES `template_activities` WRITE;
/*!40000 ALTER TABLE `template_activities` DISABLE KEYS */;
INSERT INTO `template_activities` VALUES (1,1,NULL,'Gamla Stan','Explore Stockholm historic Old Town.','09:00:00','10:30:00',1,NULL),(2,1,NULL,'Royal Palace','Visit the Royal Palace and its surroundings.','11:00:00','12:30:00',2,NULL),(3,1,NULL,'Stortorget Square','Explore the famous colorful square.','14:00:00','15:00:00',3,NULL),(4,2,NULL,'Vasa Museum','Discover the famous 17th-century warship.','10:00:00','12:00:00',1,NULL),(5,2,NULL,'Skansen Museum','Explore the open-air museum.','13:00:00','15:00:00',2,NULL),(6,3,NULL,'Stockholm City Hall','Visit the historic City Hall.','10:00:00','11:30:00',1,NULL),(7,3,NULL,'Djurgarden','Enjoy the island parks and attractions.','13:00:00','15:00:00',2,NULL),(8,5,NULL,'Helsinki Cathedral','Visit the famous Helsinki Cathedral.','09:00:00','10:30:00',1,NULL),(9,5,NULL,'Senate Square','Explore the historic square and its architecture.','11:00:00','12:30:00',2,NULL),(10,5,NULL,'Market Square','Discover local food, shops and the waterfront.','14:00:00','15:30:00',3,NULL),(11,6,NULL,'Suomenlinna Sea Fortress','Explore the historic island fortress.','09:00:00','11:30:00',1,NULL),(12,6,NULL,'Coastal Walk','Enjoy beautiful coastal views.','12:00:00','13:00:00',2,NULL),(13,6,NULL,'Finnish Culture','Discover Finnish traditions and local culture.','14:00:00','15:30:00',3,NULL),(14,7,NULL,'Long Market','Explore the historic streets and colorful buildings.','09:00:00','10:30:00',1,NULL),(15,7,NULL,'Neptune Fountain','Visit the famous landmark of Gdansk.','11:00:00','12:00:00',2,NULL),(16,7,NULL,'St. Marys Church','Discover the historic Gothic church.','14:00:00','15:30:00',3,NULL),(17,8,NULL,'Museum of the Second World War','Learn about European history.','10:00:00','12:30:00',1,NULL),(18,8,NULL,'Motlawa River','Explore the historic riverfront.','13:30:00','14:30:00',2,NULL),(19,8,NULL,'Waterfront Walk','Enjoy a walk along the waterfront.','15:00:00','16:00:00',3,NULL),(20,9,NULL,'Oslo Opera House','Explore the modern architecture of the Opera House.','09:00:00','10:30:00',1,NULL),(21,9,NULL,'Royal Palace','Visit the Royal Palace surroundings.','11:00:00','12:30:00',2,NULL),(22,9,NULL,'Karl Johans Gate','Explore the main street of Oslo.','14:00:00','15:30:00',3,NULL),(23,10,NULL,'Munch Museum','Discover the artworks of Edvard Munch.','10:00:00','12:00:00',1,NULL),(24,10,NULL,'Vigeland Park','Explore the famous sculpture park.','13:00:00','14:30:00',2,NULL),(25,10,NULL,'Frogner Park','Enjoy the green spaces and park surroundings.','15:00:00','16:00:00',3,NULL),(26,11,NULL,'Akershus Fortress','Explore the historic fortress.','09:00:00','10:30:00',1,NULL),(27,11,NULL,'Aker Brygge','Discover the popular waterfront district.','11:00:00','12:30:00',2,NULL),(28,11,NULL,'Waterfront Walk','Enjoy scenic views of the Oslo waterfront.','14:00:00','15:30:00',3,NULL),(29,12,NULL,'Theatre Square','Visit the historic Theatre Square.','09:00:00','10:30:00',1,NULL),(30,12,NULL,'Klaipeda Old Town','Explore historic streets and traditional architecture.','11:00:00','12:30:00',2,NULL),(31,12,NULL,'Dane River','Enjoy a walk along the Dane River.','14:00:00','15:30:00',3,NULL),(32,13,NULL,'Smiltyne Ferry','Take a ferry to Smiltyne.','09:00:00','10:00:00',1,NULL),(33,13,NULL,'Forest Walk','Explore the natural forest surroundings.','10:30:00','12:30:00',2,NULL),(34,13,NULL,'Baltic Coast','Enjoy the beach and Baltic Sea views.','14:00:00','16:00:00',3,NULL);
/*!40000 ALTER TABLE `template_activities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `template_days`
--

DROP TABLE IF EXISTS `template_days`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `template_days` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `template_id` int unsigned NOT NULL,
  `day_number` int unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `template_id` (`template_id`,`day_number`),
  KEY `idx_template_day` (`template_id`),
  CONSTRAINT `template_days_ibfk_1` FOREIGN KEY (`template_id`) REFERENCES `trip_templates` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `template_days`
--

LOCK TABLES `template_days` WRITE;
/*!40000 ALTER TABLE `template_days` DISABLE KEYS */;
INSERT INTO `template_days` VALUES (1,1,1,'Old Town Exploration','Visit Gamla Stan, Stortorget Square and the Royal Palace.'),(2,1,2,'Museums and Culture','Explore the Vasa Museum and Skansen Open-Air Museum, Nobel Price Museum.'),(3,1,3,'City Highlights','Visit Stockholm City Hall and enjoy the waterfront via sightseeing!'),(5,2,1,'Helsinki City Exploration','Visit Helsinki Cathedral, Senate Square, Market Square and the city centre.'),(6,2,2,'History and Nature','Explore Suomenlinna Sea Fortress, enjoy coastal views and discover Finnish culture.'),(7,3,1,'Old Town Exploration','Visit Long Market, Neptune Fountain, St. Mary\'s Church and historic streets.'),(8,3,2,'Culture and History','Visit the Museum of the Second World War, explore the Motlawa River and enjoy free time.'),(9,4,1,'Oslo City Highlights','Visit Oslo Opera House, the Royal Palace and Karl Johans Gate.'),(10,4,2,'Art and Culture','Explore the Munch Museum and Vigeland Sculpture Park.'),(11,4,3,'Waterfront Experience','Visit Akershus Fortress, Aker Brygge and enjoy Oslo waterfront.'),(12,5,1,'Old Town Exploration','Visit Theatre Square, Klaipeda Old Town and the Dane River.'),(13,5,2,'Baltic Coast Experience','Take a ferry to Smiltyne, explore the forest and enjoy the Baltic Sea coastline.');
/*!40000 ALTER TABLE `template_days` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transport_options`
--

DROP TABLE IF EXISTS `transport_options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transport_options` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `departure_city_id` int unsigned NOT NULL,
  `arrival_city_id` int unsigned NOT NULL,
  `type` enum('flight','train','bus','ferry','private_transfer') COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `departure_time` datetime DEFAULT NULL,
  `arrival_time` datetime DEFAULT NULL,
  `price_per_person` decimal(10,2) DEFAULT NULL,
  `currency` char(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EUR',
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `departure_city_id` (`departure_city_id`),
  KEY `arrival_city_id` (`arrival_city_id`),
  CONSTRAINT `transport_options_ibfk_1` FOREIGN KEY (`departure_city_id`) REFERENCES `cities` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `transport_options_ibfk_2` FOREIGN KEY (`arrival_city_id`) REFERENCES `cities` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transport_options`
--

LOCK TABLES `transport_options` WRITE;
/*!40000 ALTER TABLE `transport_options` DISABLE KEYS */;
/*!40000 ALTER TABLE `transport_options` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `trip_activities`
--

DROP TABLE IF EXISTS `trip_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trip_activities` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `trip_day_id` int unsigned NOT NULL,
  `place_id` int unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `activity_order` int unsigned NOT NULL,
  `estimated_cost` decimal(10,2) DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `idx_activity_day` (`trip_day_id`),
  KEY `idx_activity_place` (`place_id`),
  CONSTRAINT `trip_activities_ibfk_1` FOREIGN KEY (`trip_day_id`) REFERENCES `trip_days` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `trip_activities_ibfk_2` FOREIGN KEY (`place_id`) REFERENCES `places` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trip_activities`
--

LOCK TABLES `trip_activities` WRITE;
/*!40000 ALTER TABLE `trip_activities` DISABLE KEYS */;
/*!40000 ALTER TABLE `trip_activities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `trip_cities`
--

DROP TABLE IF EXISTS `trip_cities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trip_cities` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `trip_id` int unsigned NOT NULL,
  `city_id` int unsigned NOT NULL,
  `visit_order` int unsigned NOT NULL,
  `arrival_date` date DEFAULT NULL,
  `departure_date` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `trip_id` (`trip_id`,`visit_order`),
  KEY `idx_trip_city_trip` (`trip_id`),
  KEY `idx_trip_city_city` (`city_id`),
  CONSTRAINT `trip_cities_ibfk_1` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `trip_cities_ibfk_2` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trip_cities`
--

LOCK TABLES `trip_cities` WRITE;
/*!40000 ALTER TABLE `trip_cities` DISABLE KEYS */;
/*!40000 ALTER TABLE `trip_cities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `trip_days`
--

DROP TABLE IF EXISTS `trip_days`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trip_days` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `trip_id` int unsigned NOT NULL,
  `date` date NOT NULL,
  `day_number` int unsigned NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `trip_id` (`trip_id`,`date`),
  UNIQUE KEY `trip_id_2` (`trip_id`,`day_number`),
  KEY `idx_trip_day_trip` (`trip_id`),
  CONSTRAINT `trip_days_ibfk_1` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trip_days`
--

LOCK TABLES `trip_days` WRITE;
/*!40000 ALTER TABLE `trip_days` DISABLE KEYS */;
/*!40000 ALTER TABLE `trip_days` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `trip_quotes`
--

DROP TABLE IF EXISTS `trip_quotes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trip_quotes` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `trip_id` int unsigned NOT NULL,
  `created_by` int unsigned NOT NULL,
  `accommodation_cost` decimal(12,2) NOT NULL DEFAULT '0.00',
  `transport_cost` decimal(12,2) NOT NULL DEFAULT '0.00',
  `activities_cost` decimal(12,2) NOT NULL DEFAULT '0.00',
  `other_cost` decimal(12,2) NOT NULL DEFAULT '0.00',
  `agency_fee` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total_price` decimal(12,2) NOT NULL,
  `currency` char(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EUR',
  `status` enum('draft','sent','accepted','rejected','expired') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `valid_until` date DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `trip_id` (`trip_id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `trip_quotes_ibfk_1` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `trip_quotes_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trip_quotes`
--

LOCK TABLES `trip_quotes` WRITE;
/*!40000 ALTER TABLE `trip_quotes` DISABLE KEYS */;
/*!40000 ALTER TABLE `trip_quotes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `trip_services`
--

DROP TABLE IF EXISTS `trip_services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trip_services` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `trip_id` int unsigned NOT NULL,
  `hotel_hostel_id` int unsigned DEFAULT NULL,
  `transport_id` int unsigned DEFAULT NULL,
  `service_type` enum('accommodation','transport','activity','other') COLLATE utf8mb4_unicode_ci NOT NULL,
  `service_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int unsigned NOT NULL DEFAULT '1',
  `unit_price` decimal(10,2) DEFAULT NULL,
  `total_price` decimal(12,2) DEFAULT NULL,
  `currency` char(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EUR',
  `status` enum('planned','confirmed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'planned',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `trip_id` (`trip_id`),
  KEY `hotel_hostel_id` (`hotel_hostel_id`),
  KEY `transport_id` (`transport_id`),
  CONSTRAINT `trip_services_ibfk_1` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `trip_services_ibfk_2` FOREIGN KEY (`hotel_hostel_id`) REFERENCES `hotels_and_hostels` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `trip_services_ibfk_3` FOREIGN KEY (`transport_id`) REFERENCES `transport_options` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trip_services`
--

LOCK TABLES `trip_services` WRITE;
/*!40000 ALTER TABLE `trip_services` DISABLE KEYS */;
/*!40000 ALTER TABLE `trip_services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `trip_templates`
--

DROP TABLE IF EXISTS `trip_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trip_templates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `created_by` int unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `duration_days` int unsigned NOT NULL,
  `estimated_budget` decimal(12,2) DEFAULT NULL,
  `currency` char(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EUR',
  `cover_image` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `price_per_person` decimal(12,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_template_creator` (`created_by`),
  CONSTRAINT `trip_templates_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trip_templates`
--

LOCK TABLES `trip_templates` WRITE;
/*!40000 ALTER TABLE `trip_templates` DISABLE KEYS */;
INSERT INTO `trip_templates` VALUES (1,3,'3 Days in Stockholm','Explore Stockholm\'s historic streets and museums.',3,NULL,'EUR','../images/street1.jpeg','published','2026-11-04 12:22:14','2026-11-04 14:59:00',350.00),(2,3,'2 Days in Helsinki','Discover Helsinki Cathedral, Market Square and Suomenlinna.',2,NULL,'EUR','../images/helsinki1.jpeg','published','2026-11-04 15:30:07','2026-11-04 15:30:07',180.00),(3,3,'2 Days in Gdansk','Explore the historic Old Town and waterfront.',2,NULL,'EUR','../images/gdansk.jpeg','published','2026-11-04 15:30:07','2026-11-04 15:30:07',150.00),(4,3,'3 Days in Oslo','Experience Oslo Opera House, Vigeland Park and Akershus Fortress.',3,NULL,'EUR','../images/oslo1.jpeg','published','2026-11-04 15:30:07','2026-11-04 15:30:07',350.00),(5,3,'2 Days in Klaipeda','Explore Klaipeda Old Town and the Baltic coast.',2,NULL,'EUR','../images/klaipeda.jpeg','published','2026-11-04 15:30:07','2026-11-15 15:49:06',120.00);
/*!40000 ALTER TABLE `trip_templates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `trips`
--

DROP TABLE IF EXISTS `trips`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trips` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `budget` decimal(12,2) DEFAULT NULL,
  `currency` char(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EUR',
  `status` enum('draft','active','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `cover_image` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_trip_user` (`user_id`),
  CONSTRAINT `trips_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trips`
--

LOCK TABLES `trips` WRITE;
/*!40000 ALTER TABLE `trips` DISABLE KEYS */;
INSERT INTO `trips` VALUES (1,1,'3 Days in Stockholm','My first trip to Sweden','2026-10-10','2026-10-13',100.00,'EUR','draft',NULL,'2026-10-10 14:39:13','2026-10-10 14:39:13'),(2,1,'Estonia','One day in Tallinn, Estonia','2026-09-25','2026-09-26',50.00,'EUR','draft',NULL,'2026-10-10 14:42:55','2026-10-10 14:42:55'),(3,1,'Latvia Riga','Riga city tour for one day','2026-09-24','2026-09-25',50.00,'EUR','draft',NULL,'2026-10-10 14:43:57','2026-10-10 14:43:57'),(4,1,'Finland Counrty','Helsinki city tour','2026-09-27','2026-09-28',50.00,'EUR','draft',NULL,'2026-10-10 14:47:47','2026-10-10 14:47:47');
/*!40000 ALTER TABLE `trips` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_image` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('user','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Test','User','test@gmail.com','$2y$10$tvEQfSYhnAvqvZN/GCZQHuSkNxnSdm0EI5Xead7lQCcLpk...Uysy',NULL,NULL,'user','2026-09-24 01:25:13','2026-09-24 01:25:13'),(2,'Zeynep','K','user@gmail.com','$2y$10$9F.AYuMfiSw8fehWJb74T.H98z1P8MAq2C0zZGBBIDWxIIXwjPckS',NULL,NULL,'user','2026-10-06 12:17:20','2026-10-06 12:17:20'),(3,'Admin','TravelPlanner','admin@travelplanner.com','$2y$10$PVKvvI/6QyzO1SwmAMVCwuWZ7rxM.KPiKeZfF4K7vdIBSECQQWmae',NULL,NULL,'admin','2026-11-04 11:32:51','2026-11-04 11:53:40'),(4,'admin2','travelplanner2','admin2@travelplanner.com','$2y$10$WrPTjJnrqdDCc//5EpR06OdcHDrEapB7mxqhjszgYOwajn3P1patW',NULL,NULL,'admin','2026-11-04 11:48:06','2026-11-04 11:53:20'),(5,'\' OR 1=1 --','dfgrfthfy','asd@gmail.com','$2y$10$yOODWr6yHpcbWtO1wauQgOR1a6CbUjboJZ7UPcZ1lrLqsFXzTTmZC',NULL,NULL,'user','2026-12-01 16:59:26','2026-12-01 16:59:26'),(6,'Zeynep-Sude','Kırmacı','zeynep.sude.kirmaci.edu@ltvk.lt','$2y$10$0bHcCwzCkHY8sNEBQRrz7eO2ygk6H2rVszJO0FyBlA4TERIGq1Eiq',NULL,NULL,'user','2026-12-01 17:04:34','2026-12-01 17:04:34');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'travel_planner'
--

--
-- Dumping routines for database 'travel_planner'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-04 14:02:13
