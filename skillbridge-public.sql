-- MariaDB dump 10.19  Distrib 10.4.28-MariaDB, for osx10.10 (x86_64)
--
-- Host: localhost    Database: skillbridge
-- ------------------------------------------------------
-- Server version	10.4.28-MariaDB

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
-- Current Database: `skillbridge`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `skillbridge` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `skillbridge`;

--
-- Table structure for table `ai_services`
--

DROP TABLE IF EXISTS `ai_services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ai_services` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ai_services`
--

LOCK TABLES `ai_services` WRITE;
/*!40000 ALTER TABLE `ai_services` DISABLE KEYS */;
INSERT INTO `ai_services` VALUES (13,'Arrival prediction'),(5,'backend engineering'),(16,'Business reporting'),(8,'Demand forecasting'),(11,'Document extraction'),(10,'Feedback analysis'),(14,'Inventory analysis'),(9,'Recommendation systems'),(15,'Semantic search'),(17,'Text classification'),(12,'Visual inspection'),(1,'Web development\r\nbackend engineering'),(4,'Web development');
/*!40000 ALTER TABLE `ai_services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ai_skills`
--

DROP TABLE IF EXISTS `ai_skills`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ai_skills` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=56 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ai_skills`
--

LOCK TABLES `ai_skills` WRITE;
/*!40000 ALTER TABLE `ai_skills` DISABLE KEYS */;
INSERT INTO `ai_skills` VALUES (7,'AWS'),(47,'Embeddings'),(3,'Express'),(6,'Git'),(36,'LLM APIs'),(42,'NLP'),(2,'Node.js'),(43,'OCR'),(44,'OpenCV'),(46,'pandas'),(4,'PostgreSQL'),(48,'Power BI'),(40,'prompt engineering'),(39,'Python'),(49,'PyTorch'),(37,'RAG'),(1,'React'),(5,'REST APIs'),(45,'scikit-learn'),(41,'SQL'),(38,'vector databases');
/*!40000 ALTER TABLE `ai_skills` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `client_profiles`
--

DROP TABLE IF EXISTS `client_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `client_profiles` (
  `user_id` int(10) unsigned NOT NULL,
  `organisation` varchar(255) NOT NULL DEFAULT '',
  `about` text NOT NULL DEFAULT '',
  PRIMARY KEY (`user_id`),
  CONSTRAINT `client_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `client_profiles`
--

LOCK TABLES `client_profiles` WRITE;
/*!40000 ALTER TABLE `client_profiles` DISABLE KEYS */;
INSERT INTO `client_profiles` VALUES (5,'BrightLeaf Bakery','Family run bakery expanding to online orders.'),(9,'Hill Tea','Project goal: Forecast weekly tea orders by district.'),(10,'Lotus Books','Project goal: Suggest books from reader preferences.'),(11,'Bay Tours','Project goal: Group guest comments by topic.'),(12,'Coast Foods','Project goal: Extract totals from supplier invoices.'),(13,'Lake Apparel','Project goal: Flag fabric defects in production images.'),(14,'Palm Logistics','Project goal: Estimate arrival times for delivery routes.'),(15,'Reef Retail','Project goal: Identify products at risk of stockouts.'),(16,'Cedar School','Project goal: Find lessons by question and topic.'),(17,'Jade Hotels','Project goal: Show occupancy patterns by season.'),(18,'Coral Crafts','Project goal: Suggest consistent categories for handmade items.');
/*!40000 ALTER TABLE `client_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary table structure for view `client_project_summary`
--

DROP TABLE IF EXISTS `client_project_summary`;
/*!50001 DROP VIEW IF EXISTS `client_project_summary`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `client_project_summary` AS SELECT
 1 AS `client_id`,
  1 AS `client_name`,
  1 AS `total_projects` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `freelancer_profiles`
--

DROP TABLE IF EXISTS `freelancer_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `freelancer_profiles` (
  `user_id` int(10) unsigned NOT NULL,
  `skills` text NOT NULL,
  `services` text NOT NULL,
  PRIMARY KEY (`user_id`),
  CONSTRAINT `freelancer_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `freelancer_profiles`
--

LOCK TABLES `freelancer_profiles` WRITE;
/*!40000 ALTER TABLE `freelancer_profiles` DISABLE KEYS */;
INSERT INTO `freelancer_profiles` VALUES (6,'React, Node.js, Express, PostgreSQL, REST APIs, Git, AWS','Web development, backend engineering'),(19,'Python','Demand forecasting'),(20,'SQL','Recommendation systems'),(21,'NLP','Feedback analysis'),(22,'OCR','Document extraction'),(23,'OpenCV','Visual inspection'),(24,'scikit-learn','Arrival prediction'),(25,'pandas','Inventory analysis'),(26,'Embeddings','Semantic search'),(27,'Power BI','Business reporting'),(28,'PyTorch','Text classification');
/*!40000 ALTER TABLE `freelancer_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `freelancer_services`
--

DROP TABLE IF EXISTS `freelancer_services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `freelancer_services` (
  `freelancer_id` int(10) unsigned NOT NULL,
  `service_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`freelancer_id`,`service_id`),
  KEY `service_id` (`service_id`),
  CONSTRAINT `freelancer_services_ibfk_1` FOREIGN KEY (`freelancer_id`) REFERENCES `freelancer_profiles` (`user_id`),
  CONSTRAINT `freelancer_services_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `ai_services` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `freelancer_services`
--

LOCK TABLES `freelancer_services` WRITE;
/*!40000 ALTER TABLE `freelancer_services` DISABLE KEYS */;
INSERT INTO `freelancer_services` VALUES (6,4),(6,5),(19,8),(20,9),(21,10),(22,11),(23,12),(24,13),(25,14),(26,15),(27,16),(28,17);
/*!40000 ALTER TABLE `freelancer_services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `freelancer_skills`
--

DROP TABLE IF EXISTS `freelancer_skills`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `freelancer_skills` (
  `freelancer_id` int(10) unsigned NOT NULL,
  `skill_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`freelancer_id`,`skill_id`),
  KEY `skill_id` (`skill_id`),
  CONSTRAINT `freelancer_skills_ibfk_1` FOREIGN KEY (`freelancer_id`) REFERENCES `freelancer_profiles` (`user_id`),
  CONSTRAINT `freelancer_skills_ibfk_2` FOREIGN KEY (`skill_id`) REFERENCES `ai_skills` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `freelancer_skills`
--

LOCK TABLES `freelancer_skills` WRITE;
/*!40000 ALTER TABLE `freelancer_skills` DISABLE KEYS */;
INSERT INTO `freelancer_skills` VALUES (6,1),(6,2),(6,3),(6,4),(6,5),(6,6),(6,7),(19,39),(20,41),(21,42),(22,43),(23,44),(24,45),(25,46),(26,47),(27,48),(28,49);
/*!40000 ALTER TABLE `freelancer_skills` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int(10) unsigned NOT NULL,
  `amount` int(11) NOT NULL CHECK (`amount` > 0),
  `receipt_key` char(32) NOT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `receipt_key` (`receipt_key`),
  KEY `project_id` (`project_id`),
  CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,2,10000,'e6e432a401fbbff8a8c1aa4d8b7371e2','2026-12-06 11:54:57'),(2,2,27000,'87fe93b373b2f94ece894d6ed7f1e20e','2026-12-06 12:33:36'),(3,4,18000,'38a349daf33211f18953020000000000','2026-12-08 18:07:24'),(4,5,20000,'38a356a0f33211f18953020000000000','2026-12-08 18:07:24'),(5,6,22000,'38a3572cf33211f18953020000000000','2026-12-08 18:07:24'),(6,7,24000,'38a35772f33211f18953020000000000','2026-12-08 18:07:24'),(7,8,26000,'38a357a4f33211f18953020000000000','2026-12-08 18:07:24'),(8,9,28000,'38a357d6f33211f18953020000000000','2026-12-08 18:07:24'),(9,10,30000,'38a35826f33211f18953020000000000','2026-12-08 18:07:24'),(10,11,32000,'38a3584ef33211f18953020000000000','2026-12-08 18:07:24'),(11,12,34000,'38a35880f33211f18953020000000000','2026-12-08 18:07:24'),(12,13,36000,'38a358a8f33211f18953020000000000','2026-12-08 18:07:24');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_completions`
--

DROP TABLE IF EXISTS `project_completions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_completions` (
  `project_id` int(10) unsigned NOT NULL,
  `completed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`project_id`),
  CONSTRAINT `project_completions_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_completions`
--

LOCK TABLES `project_completions` WRITE;
/*!40000 ALTER TABLE `project_completions` DISABLE KEYS */;
INSERT INTO `project_completions` VALUES (2,'2026-12-06 11:52:44'),(4,'2026-12-08 18:07:24'),(5,'2026-12-08 18:07:24'),(6,'2026-12-08 18:07:24'),(7,'2026-12-08 18:07:24'),(8,'2026-12-08 18:07:24'),(9,'2026-12-08 18:07:24'),(10,'2026-12-08 18:07:24'),(11,'2026-12-08 18:07:24'),(12,'2026-12-08 18:07:24'),(13,'2026-12-08 18:07:24');
/*!40000 ALTER TABLE `project_completions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary table structure for view `project_payment_summary`
--

DROP TABLE IF EXISTS `project_payment_summary`;
/*!50001 DROP VIEW IF EXISTS `project_payment_summary`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `project_payment_summary` AS SELECT
 1 AS `project_id`,
  1 AS `title`,
  1 AS `agreed_price`,
  1 AS `total_paid`,
  1 AS `balance` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `project_skills`
--

DROP TABLE IF EXISTS `project_skills`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_skills` (
  `project_id` int(10) unsigned NOT NULL,
  `skill_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`project_id`,`skill_id`),
  KEY `skill_id` (`skill_id`),
  CONSTRAINT `project_skills_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`),
  CONSTRAINT `project_skills_ibfk_2` FOREIGN KEY (`skill_id`) REFERENCES `ai_skills` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_skills`
--

LOCK TABLES `project_skills` WRITE;
/*!40000 ALTER TABLE `project_skills` DISABLE KEYS */;
INSERT INTO `project_skills` VALUES (2,1),(2,2),(2,3),(2,4),(2,5),(3,36),(3,37),(3,38),(3,39),(3,40),(4,39),(5,41),(6,42),(7,43),(8,44),(9,45),(10,46),(11,47),(12,48),(13,49);
/*!40000 ALTER TABLE `project_skills` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `projects` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` int(10) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `skills` text NOT NULL,
  `budget` int(11) NOT NULL CHECK (`budget` > 0),
  PRIMARY KEY (`id`),
  KEY `client_id` (`client_id`),
  CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `projects`
--

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` VALUES (2,5,'Multi vendor marketplace dashboard','Build a vendor dashboard where sellers manage products, view orders, and see sales charts.','React, Node.js/Express, PostgreSQL, REST APIs',40000),(3,5,'Customer support chatbot for a website','Chatbot answers FAQs from company docs and hands off to a human when unsure.','LLM APIs, RAG, vector databases, Python, prompt engineering',30000),(4,9,'Tea order forecast','Forecast weekly tea orders by district','Python',20000),(5,10,'Book recommender','Suggest books from reader preferences','SQL',22000),(6,11,'Guest feedback report','Group guest comments by topic','NLP',24000),(7,12,'Invoice reader','Extract totals from supplier invoices','OCR',26000),(8,13,'Fabric defect detector','Flag fabric defects in production images','OpenCV',28000),(9,14,'Delivery ETA model','Estimate arrival times for delivery routes','scikit-learn',30000),(10,15,'Stock alert report','Identify products at risk of stockouts','pandas',32000),(11,16,'Course search','Find lessons by question and topic','Embeddings',34000),(12,17,'Booking trend dashboard','Show occupancy patterns by season','Power BI',36000),(13,18,'Product label classifier','Suggest consistent categories for handmade items','PyTorch',38000);
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER IF NOT EXISTS check_project_client
BEFORE INSERT ON projects
FOR EACH ROW
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM users
        WHERE id = NEW.client_id AND role = 'client'
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Only a client can post a project';
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `proposals`
--

DROP TABLE IF EXISTS `proposals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `proposals` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int(10) unsigned NOT NULL,
  `freelancer_id` int(10) unsigned NOT NULL,
  `price` int(11) NOT NULL CHECK (`price` > 0),
  `days` int(11) NOT NULL CHECK (`days` > 0),
  `accepted` tinyint(4) NOT NULL DEFAULT 0 CHECK (`accepted` in (0,1)),
  `accepted_project_id` int(10) unsigned GENERATED ALWAYS AS (case when `accepted` = 1 then `project_id` else NULL end) STORED,
  PRIMARY KEY (`id`),
  UNIQUE KEY `project_id` (`project_id`,`freelancer_id`),
  UNIQUE KEY `accepted_project_id` (`accepted_project_id`),
  KEY `freelancer_id` (`freelancer_id`),
  CONSTRAINT `proposals_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`),
  CONSTRAINT `proposals_ibfk_2` FOREIGN KEY (`freelancer_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `proposals`
--

LOCK TABLES `proposals` WRITE;
/*!40000 ALTER TABLE `proposals` DISABLE KEYS */;
INSERT INTO `proposals` VALUES (2,2,6,37000,7,1,2),(3,3,6,28000,7,0,NULL),(4,4,19,18000,5,1,4),(5,5,20,20000,6,1,5),(6,6,21,22000,7,1,6),(7,7,22,24000,8,1,7),(8,8,23,26000,9,1,8),(9,9,24,28000,10,1,9),(10,10,25,30000,11,1,10),(11,11,26,32000,12,1,11),(12,12,27,34000,13,1,12),(13,13,28,36000,14,1,13);
/*!40000 ALTER TABLE `proposals` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER IF NOT EXISTS check_proposal_freelancer
BEFORE INSERT ON proposals
FOR EACH ROW
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM users
        WHERE id = NEW.freelancer_id AND role = 'freelancer'
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Only a freelancer can submit a proposal';
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reviews` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int(10) unsigned NOT NULL,
  `reviewer_id` int(10) unsigned NOT NULL,
  `recipient_id` int(10) unsigned NOT NULL,
  `rating` tinyint(4) NOT NULL CHECK (`rating` between 1 and 5),
  `comment` text NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `project_id` (`project_id`,`reviewer_id`),
  KEY `reviewer_id` (`reviewer_id`),
  KEY `recipient_id` (`recipient_id`),
  CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`),
  CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`reviewer_id`) REFERENCES `users` (`id`),
  CONSTRAINT `reviews_ibfk_3` FOREIGN KEY (`recipient_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (2,2,6,5,5,'explanation of his needs were great'),(3,2,5,6,4,'The dashboard was easy to use.'),(4,4,9,19,5,'The demand forecasting work met our project goals.'),(5,5,10,20,4,'The recommendation systems work met our project goals.'),(6,6,11,21,5,'The feedback analysis work met our project goals.'),(7,7,12,22,4,'The document extraction work met our project goals.'),(8,8,13,23,5,'The visual inspection work met our project goals.'),(9,9,14,24,4,'The arrival prediction work met our project goals.'),(10,10,15,25,5,'The inventory analysis work met our project goals.'),(11,11,16,26,4,'The semantic search work met our project goals.'),(12,12,17,27,5,'The business reporting work met our project goals.'),(13,13,18,28,4,'The text classification work met our project goals.');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('client','freelancer','admin','manager') NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (5,'Demo User 5','user5@example.invalid','!','client'),(6,'Demo User 6','user6@example.invalid','!','freelancer'),(7,'Demo User 7','user7@example.invalid','!','admin'),(8,'Demo User 8','user8@example.invalid','!','manager'),(9,'Demo User 9','user9@example.invalid','!','client'),(10,'Demo User 10','user10@example.invalid','!','client'),(11,'Demo User 11','user11@example.invalid','!','client'),(12,'Demo User 12','user12@example.invalid','!','client'),(13,'Demo User 13','user13@example.invalid','!','client'),(14,'Demo User 14','user14@example.invalid','!','client'),(15,'Demo User 15','user15@example.invalid','!','client'),(16,'Demo User 16','user16@example.invalid','!','client'),(17,'Demo User 17','user17@example.invalid','!','client'),(18,'Demo User 18','user18@example.invalid','!','client'),(19,'Demo User 19','user19@example.invalid','!','freelancer'),(20,'Demo User 20','user20@example.invalid','!','freelancer'),(21,'Demo User 21','user21@example.invalid','!','freelancer'),(22,'Demo User 22','user22@example.invalid','!','freelancer'),(23,'Demo User 23','user23@example.invalid','!','freelancer'),(24,'Demo User 24','user24@example.invalid','!','freelancer'),(25,'Demo User 25','user25@example.invalid','!','freelancer'),(26,'Demo User 26','user26@example.invalid','!','freelancer'),(27,'Demo User 27','user27@example.invalid','!','freelancer'),(28,'Demo User 28','user28@example.invalid','!','freelancer');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'skillbridge'
--
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP FUNCTION IF EXISTS `freelancer_rating` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` FUNCTION `freelancer_rating`(p_freelancer_id INT UNSIGNED) RETURNS decimal(3,2)
    READS SQL DATA
RETURN (
    SELECT AVG(r.rating)
    FROM reviews AS r
    JOIN users AS u ON u.id = r.recipient_id
    WHERE u.id = p_freelancer_id AND u.role = 'freelancer'
) ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP FUNCTION IF EXISTS `project_balance` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` FUNCTION `project_balance`(p_project_id INT UNSIGNED) RETURNS bigint(20)
    READS SQL DATA
RETURN (
    SELECT balance
    FROM project_payment_summary
    WHERE project_id = p_project_id
) ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `list_client_projects` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `list_client_projects`(IN p_client_id INT UNSIGNED)
    READS SQL DATA
SELECT id AS project_id, title, budget
FROM projects
WHERE client_id = p_client_id
ORDER BY id ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `list_project_payments` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `list_project_payments`(IN p_project_id INT UNSIGNED)
    READS SQL DATA
SELECT recorded_at, amount
FROM payments
WHERE project_id = p_project_id
ORDER BY recorded_at, id ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Current Database: `skillbridge`
--

USE `skillbridge`;

--
-- Final view structure for view `client_project_summary`
--

/*!50001 DROP VIEW IF EXISTS `client_project_summary`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `client_project_summary` AS select `u`.`id` AS `client_id`,`u`.`name` AS `client_name`,count(`p`.`id`) AS `total_projects` from (`users` `u` left join `projects` `p` on(`p`.`client_id` = `u`.`id`)) where `u`.`role` = 'client' group by `u`.`id`,`u`.`name` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `project_payment_summary`
--

/*!50001 DROP VIEW IF EXISTS `project_payment_summary`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `project_payment_summary` AS select `p`.`id` AS `project_id`,`p`.`title` AS `title`,`pr`.`price` AS `agreed_price`,coalesce(sum(`pay`.`amount`),0) AS `total_paid`,`pr`.`price` - coalesce(sum(`pay`.`amount`),0) AS `balance` from ((`projects` `p` join `proposals` `pr` on(`pr`.`project_id` = `p`.`id` and `pr`.`accepted` = 1)) left join `payments` `pay` on(`pay`.`project_id` = `p`.`id`)) group by `p`.`id`,`p`.`title`,`pr`.`price` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-08 23:48:14
