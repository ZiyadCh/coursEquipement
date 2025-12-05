-- MySQL dump 10.13  Distrib 8.4.7, for Linux (x86_64)
--
-- Host: localhost    Database: fit
-- ------------------------------------------------------
-- Server version	8.4.7-0ubuntu0.25.04.1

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
-- Table structure for table `assosiation`
--

DROP TABLE IF EXISTS `assosiation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `assosiation` (
  `cour_id` int NOT NULL,
  `equipement_id` int NOT NULL,
  PRIMARY KEY (`cour_id`,`equipement_id`),
  UNIQUE KEY `cour_id` (`cour_id`),
  UNIQUE KEY `equipement_id` (`equipement_id`),
  CONSTRAINT `assosiation_ibfk_1` FOREIGN KEY (`cour_id`) REFERENCES `cours` (`id`),
  CONSTRAINT `assosiation_ibfk_3` FOREIGN KEY (`cour_id`) REFERENCES `cours` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `assosiation`
--

LOCK TABLES `assosiation` WRITE;
/*!40000 ALTER TABLE `assosiation` DISABLE KEYS */;
INSERT INTO `assosiation` VALUES (1,1);
/*!40000 ALTER TABLE `assosiation` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cours`
--

DROP TABLE IF EXISTS `cours`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cours` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(8) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `heure` time DEFAULT NULL,
  `duree` time DEFAULT NULL,
  `nbrm_participant` int DEFAULT NULL,
  `categorie` varchar(10) DEFAULT NULL,
  `equipement_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `equipement_id` (`equipement_id`),
  CONSTRAINT `cours_ibfk_1` FOREIGN KEY (`equipement_id`) REFERENCES `assosiation` (`equipement_id`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cours`
--

LOCK TABLES `cours` WRITE;
/*!40000 ALTER TABLE `cours` DISABLE KEYS */;
INSERT INTO `cours` VALUES (1,'yoga','2025-12-01','12:41:01','12:41:01',10,'sport',NULL),(39,'jutsu','2025-12-02','16:44:00','14:22:00',30,'martial',NULL);
/*!40000 ALTER TABLE `cours` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `equipement`
--

DROP TABLE IF EXISTS `equipement`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `equipement` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(8) DEFAULT NULL,
  `type` varchar(10) DEFAULT NULL,
  `quantite` int DEFAULT NULL,
  `disponible` tinyint(1) DEFAULT NULL,
  `etat` varchar(10) DEFAULT NULL,
  `cours_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk` (`cours_id`),
  CONSTRAINT `equipement_ibfk_1` FOREIGN KEY (`cours_id`) REFERENCES `assosiation` (`cour_id`),
  CONSTRAINT `fk` FOREIGN KEY (`cours_id`) REFERENCES `assosiation` (`cour_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `equipement`
--

LOCK TABLES `equipement` WRITE;
/*!40000 ALTER TABLE `equipement` DISABLE KEYS */;
INSERT INTO `equipement` VALUES (1,'Tapis','Sport',30,1,'neuf',NULL),(2,'Gants','Boxe',20,1,'utilisable',NULL),(5,'dumbel','salle',10,0,'damage',NULL);
/*!40000 ALTER TABLE `equipement` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-05  9:41:54
