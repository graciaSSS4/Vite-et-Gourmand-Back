CREATE DATABASE  IF NOT EXISTS `sf_vg` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `sf_vg`;
-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: sf_vg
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
-- Table structure for table `allergene`
--

DROP TABLE IF EXISTS `allergene`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `allergene` (
  `id` int NOT NULL AUTO_INCREMENT,
  `libelle` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=124 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `allergene`
--

LOCK TABLES `allergene` WRITE;
/*!40000 ALTER TABLE `allergene` DISABLE KEYS */;
INSERT INTO `allergene` VALUES (113,'Gluten'),(114,'Crustacés'),(115,'Oeufs'),(116,'Poisson'),(117,'Arachides'),(118,'Soja'),(119,'Lait'),(120,'Céleri'),(121,'Moutarde'),(122,'Sésame'),(123,'Fruits à coque');
/*!40000 ALTER TABLE `allergene` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `avis`
--

DROP TABLE IF EXISTS `avis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `avis` (
  `id` int NOT NULL AUTO_INCREMENT,
  `note` varchar(50) NOT NULL,
  `description` varchar(50) NOT NULL,
  `statut` varchar(50) NOT NULL,
  `user_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_8F91ABF0A76ED395` (`user_id`),
  CONSTRAINT `FK_8F91ABF0A76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `avis`
--

LOCK TABLES `avis` WRITE;
/*!40000 ALTER TABLE `avis` DISABLE KEYS */;
INSERT INTO `avis` VALUES (38,'5','Il en lisait, un peu ses lèvres charnues.','en attente',720),(39,'5','Il se tordait, le stréphopode, dans des carafes.','en attente',726),(40,'1','Binet n\'eut que le vent emportait les roulades.','en attente',709),(41,'2','C\'était la première grossesse de sa personne la.','validé',715),(42,'3','Il fallait que M. Homais, comme il essayait à.','validé',723),(43,'4','Madame Bovary se chargeait de commissions et lui.','en attente',715),(44,'3','Emma priait, ou plutôt d\'où elle ne la soutient.','validé',731),(45,'5','Quand elle eut la victoire; car son pareil.','validé',723),(46,'5','Et, tandis qu\'il y retourna, puis deux fois par.','en attente',719),(47,'4','Rouennaise en manches courtes, qui, sentant le.','validé',737),(48,'4','Et quand je suis venu chez vous... «À M. Bizet.','validé',719),(49,'1','Rodolphe un éternel sujet de méditation aussi.','en attente',733),(50,'3','Charles se mit à chanter: Un soir, elle ne.','validé',726),(51,'2','Souvent même il l\'accompagna chez M. Tuvache.','en attente',717),(52,'3','Croyant qu\'il était temps et du café. Elle.','en attente',719),(53,'4','Rodolphe s\'assit brusquement à son oreille.','en attente',713),(54,'1','Partons-nous? reprit à la longue, elle n\'y pensa.','en attente',710),(55,'1','Aussi, disait Rodolphe, je m\'enfonce dans une.','validé',729),(56,'5','Elle descendait toujours. Enfin on entendit.','validé',712),(57,'5','Sainte- Catherine. La rivière livide frissonnait.','en attente',733);
/*!40000 ALTER TABLE `avis` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `commande`
--

DROP TABLE IF EXISTS `commande`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `commande` (
  `id` int NOT NULL AUTO_INCREMENT,
  `numero_commande` varchar(50) NOT NULL,
  `date_commande` date NOT NULL,
  `date_prestation` date NOT NULL,
  `heure_livraison` varchar(50) NOT NULL,
  `prix_menu` double NOT NULL,
  `nombre_personne` int NOT NULL,
  `prix_livraison` double NOT NULL,
  `statut` varchar(50) NOT NULL,
  `pret_materiel` tinyint NOT NULL,
  `restitution_materiel` tinyint NOT NULL,
  `menu_id` int NOT NULL,
  `user_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_6EEAA67DCCD7E912` (`menu_id`),
  KEY `IDX_6EEAA67DA76ED395` (`user_id`),
  CONSTRAINT `FK_6EEAA67DA76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`),
  CONSTRAINT `FK_6EEAA67DCCD7E912` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=105 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `commande`
--

LOCK TABLES `commande` WRITE;
/*!40000 ALTER TABLE `commande` DISABLE KEYS */;
INSERT INTO `commande` VALUES (85,'CDM-1','2026-03-26','2026-05-06','12:00',150,6,5,'terminé',0,1,29,731),(86,'CDM-2','2026-03-13','2026-04-05','12:00',150,6,5,'en cours de livraison',0,0,30,734),(87,'CDM-3','2026-04-24','2026-06-06','12:00',150,6,5,'en préparation',1,0,31,721),(88,'CDM-4','2026-07-06','2026-07-09','12:00',150,6,5,'en attente de validation',1,0,28,719),(89,'CDM-5','2026-06-23','2026-06-26','12:00',150,6,5,'en attente de validation',0,0,29,714),(90,'CDM-6','2026-02-08','2026-02-18','12:00',150,6,5,'en attente du retour matériel',1,1,30,734),(91,'CDM-7','2026-12-17','2027-01-02','12:00',150,6,5,'en attente de validation',0,1,31,721),(92,'CDM-8','2026-04-10','2026-05-04','12:00',150,6,5,'en attente de validation',0,0,28,735),(93,'CDM-9','2026-06-29','2026-08-10','12:00',150,6,5,'en cours de livraison',1,1,29,721),(94,'CDM-10','2027-02-08','2027-03-22','12:00',150,6,5,'en attente du retour matériel',1,1,30,720),(95,'CDM-11','2025-12-29','2025-12-30','12:00',150,6,5,'terminé',1,0,31,708),(96,'CDM-12','2026-11-13','2026-12-17','12:00',150,6,5,'en attente de validation',1,0,28,724),(97,'CDM-13','2026-05-10','2026-06-24','12:00',150,6,5,'terminé',0,1,29,731),(98,'CDM-14','2026-05-14','2026-06-19','12:00',150,6,5,'en attente du retour matériel',0,1,30,710),(99,'CDM-15','2026-09-17','2026-11-08','12:00',150,6,5,'en préparation',0,0,31,737),(100,'CDM-16','2026-02-23','2026-03-18','12:00',150,6,5,'en cours de livraison',1,1,28,711),(101,'CDM-17','2026-01-23','2026-03-17','12:00',150,6,5,'modifié',0,0,29,718),(102,'CDM-18','2026-02-05','2026-03-26','12:00',150,6,5,'en attente du retour matériel',1,0,30,732),(103,'CDM-19','2027-02-05','2027-04-01','12:00',150,6,5,'en attente du retour matériel',1,1,31,708),(104,'CDM-20','2026-04-01','2026-05-09','12:00',150,6,5,'annulé',1,1,28,737);
/*!40000 ALTER TABLE `commande` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `doctrine_migration_versions`
--

DROP TABLE IF EXISTS `doctrine_migration_versions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `doctrine_migration_versions` (
  `version` varchar(191) NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctrine_migration_versions`
--

LOCK TABLES `doctrine_migration_versions` WRITE;
/*!40000 ALTER TABLE `doctrine_migration_versions` DISABLE KEYS */;
INSERT INTO `doctrine_migration_versions` VALUES ('DoctrineMigrations\\Version20261110210913','2026-11-10 21:09:58',53),('DoctrineMigrations\\Version20261110214702','2026-11-10 21:50:50',229),('DoctrineMigrations\\Version20261111190436','2026-11-11 19:05:15',63),('DoctrineMigrations\\Version20261111192708','2026-11-11 19:27:33',291),('DoctrineMigrations\\Version20261112152245','2026-11-12 15:22:57',1158),('DoctrineMigrations\\Version20261112170145','2026-11-12 17:01:54',763),('DoctrineMigrations\\Version20261118210655','2026-11-18 21:07:32',67),('DoctrineMigrations\\Version20261123172105','2026-11-23 17:21:19',47),('DoctrineMigrations\\Version20261123172957','2026-11-23 17:30:14',182),('DoctrineMigrations\\Version20261123173540','2026-11-23 17:36:04',50),('DoctrineMigrations\\Version20261125194827','2026-11-25 19:48:43',132),('DoctrineMigrations\\Version20261125213520','2026-11-25 21:35:26',91),('DoctrineMigrations\\Version20261202193753','2026-12-02 19:48:39',208),('DoctrineMigrations\\Version20261202205254','2026-12-02 20:53:05',175),('DoctrineMigrations\\Version20261203180100','2026-12-03 18:01:13',140);
/*!40000 ALTER TABLE `doctrine_migration_versions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `horaire`
--

DROP TABLE IF EXISTS `horaire`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `horaire` (
  `id` int NOT NULL AUTO_INCREMENT,
  `jour` varchar(50) NOT NULL,
  `heure_ouverture` varchar(50) NOT NULL,
  `heure_fermeture` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=132 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `horaire`
--

LOCK TABLES `horaire` WRITE;
/*!40000 ALTER TABLE `horaire` DISABLE KEYS */;
INSERT INTO `horaire` VALUES (125,'Lundi','12:00','23:00'),(126,'Mardi','12:00','23:00'),(127,'Mercredi','12:00','23:00'),(128,'Jeudi','12:00','23:00'),(129,'Vendredi','12:00','23:00'),(130,'Samedi','12:00','23:00'),(131,'Dimanche','12:00','23:00');
/*!40000 ALTER TABLE `horaire` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menu`
--

DROP TABLE IF EXISTS `menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menu` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(50) NOT NULL,
  `nombre_personne_minimum` int NOT NULL,
  `prix_par_personne` double NOT NULL,
  `regime` varchar(50) NOT NULL,
  `description` varchar(50) NOT NULL,
  `quantite_restante` int NOT NULL,
  `theme_id` int NOT NULL,
  `regime_entity_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_7D053A9359027487` (`theme_id`),
  KEY `IDX_7D053A931DFF30B2` (`regime_entity_id`),
  CONSTRAINT `FK_7D053A931DFF30B2` FOREIGN KEY (`regime_entity_id`) REFERENCES `regime` (`id`),
  CONSTRAINT `FK_7D053A9359027487` FOREIGN KEY (`theme_id`) REFERENCES `theme` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menu`
--

LOCK TABLES `menu` WRITE;
/*!40000 ALTER TABLE `menu` DISABLE KEYS */;
INSERT INTO `menu` VALUES (28,'Menu de Noël',6,25,'Sans lactose','description',30,51,74),(29,'Menu d\'évènement',4,20,'Classique','description',12,54,72),(30,'Menu de Pâques',8,80,'Classique','description',4,52,72),(31,'Menu de Team Building',130,100,'Classique','description',300,53,72);
/*!40000 ALTER TABLE `menu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menu_plat`
--

DROP TABLE IF EXISTS `menu_plat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menu_plat` (
  `menu_id` int NOT NULL,
  `plat_id` int NOT NULL,
  PRIMARY KEY (`menu_id`,`plat_id`),
  KEY `IDX_E8775249CCD7E912` (`menu_id`),
  KEY `IDX_E8775249D73DB560` (`plat_id`),
  CONSTRAINT `FK_E8775249CCD7E912` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_E8775249D73DB560` FOREIGN KEY (`plat_id`) REFERENCES `plat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menu_plat`
--

LOCK TABLES `menu_plat` WRITE;
/*!40000 ALTER TABLE `menu_plat` DISABLE KEYS */;
INSERT INTO `menu_plat` VALUES (28,50),(28,52),(28,54),(29,51),(29,53),(29,55),(30,51),(30,53),(30,55),(31,51),(31,53),(31,55);
/*!40000 ALTER TABLE `menu_plat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `plat`
--

DROP TABLE IF EXISTS `plat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `plat` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre_plat` varchar(50) NOT NULL,
  `photo` varchar(120) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=56 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `plat`
--

LOCK TABLES `plat` WRITE;
/*!40000 ALTER TABLE `plat` DISABLE KEYS */;
INSERT INTO `plat` VALUES (50,'Noix de Saint-Jacques poêlée','image/noixstjacques.jpg'),(51,'Tiramisu au fromage frais et tartare de tomate','image/tiramisufromageettartare.jpg'),(52,'Un chapon rôti farci aux champignons et marron','image/unchaponrotifarci.jpg'),(53,'Bœuf confit au vin rouge façon grand mère','image/Bœufconfitauvinrougefacongrandmère.jpg'),(54,'Traditionnelle bûche de Noël','image/traditionnellebuchedenoel.jpg'),(55,'La Sablée Acidulée bordelais','image/sabléeaciduléebordelais.jpg');
/*!40000 ALTER TABLE `plat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `plat_allergene`
--

DROP TABLE IF EXISTS `plat_allergene`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `plat_allergene` (
  `plat_id` int NOT NULL,
  `allergene_id` int NOT NULL,
  PRIMARY KEY (`plat_id`,`allergene_id`),
  KEY `IDX_6FA44BBFD73DB560` (`plat_id`),
  KEY `IDX_6FA44BBF4646AB2` (`allergene_id`),
  CONSTRAINT `FK_6FA44BBF4646AB2` FOREIGN KEY (`allergene_id`) REFERENCES `allergene` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_6FA44BBFD73DB560` FOREIGN KEY (`plat_id`) REFERENCES `plat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `plat_allergene`
--

LOCK TABLES `plat_allergene` WRITE;
/*!40000 ALTER TABLE `plat_allergene` DISABLE KEYS */;
INSERT INTO `plat_allergene` VALUES (50,121),(51,115),(51,119),(52,120),(53,120),(54,113),(54,115),(55,113),(55,115),(55,119);
/*!40000 ALTER TABLE `plat_allergene` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `regime`
--

DROP TABLE IF EXISTS `regime`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `regime` (
  `id` int NOT NULL AUTO_INCREMENT,
  `libelle` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=75 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `regime`
--

LOCK TABLES `regime` WRITE;
/*!40000 ALTER TABLE `regime` DISABLE KEYS */;
INSERT INTO `regime` VALUES (69,'Végétarien'),(70,'Vegan'),(71,'Sans Gluten'),(72,'Classique'),(73,'Halal'),(74,'Sans lactose');
/*!40000 ALTER TABLE `regime` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role`
--

DROP TABLE IF EXISTS `role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role` (
  `id` int NOT NULL AUTO_INCREMENT,
  `libelle` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role`
--

LOCK TABLES `role` WRITE;
/*!40000 ALTER TABLE `role` DISABLE KEYS */;
INSERT INTO `role` VALUES (49,'ROLE_ADMIN'),(50,'ROLE_EMPLOYEE'),(51,'ROLE_CLIENT');
/*!40000 ALTER TABLE `role` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `theme`
--

DROP TABLE IF EXISTS `theme`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `theme` (
  `id` int NOT NULL AUTO_INCREMENT,
  `libelle` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `theme`
--

LOCK TABLES `theme` WRITE;
/*!40000 ALTER TABLE `theme` DISABLE KEYS */;
INSERT INTO `theme` VALUES (51,'Noël'),(52,'Pâques'),(53,'Classique'),(54,'Événement');
/*!40000 ALTER TABLE `theme` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(180) NOT NULL,
  `password` varchar(255) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `ville` varchar(50) NOT NULL,
  `adresse_postale` varchar(50) NOT NULL,
  `complement_adresse` varchar(50) DEFAULT NULL,
  `code_postal` varchar(50) NOT NULL,
  `api_token` varchar(255) NOT NULL,
  `role_id` int NOT NULL,
  `telephone` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_IDENTIFIER_EMAIL` (`email`),
  KEY `IDX_8D93D649D60322AC` (`role_id`),
  CONSTRAINT `FK_8D93D649D60322AC` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=738 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (687,'adminemail@gmail.com','$2y$13$uDoT.MlzfhyvQJfbXqTU8ujrnY5wAeRTAA8se3fc6o5TylbA1gyJy','Lucie','Rey','Bordeaux','92, rue Chartier',NULL,'33000','69b5f1e210dce096a8832f8a2dd8b5c67a2d3236',49,'+33 (0)3 37 35 52 57'),(688,'employeeemail.1@gmail.com','$2y$13$VcGyssqTIVxCJ./m9DuS4OoLi816HBsof0GIO2I00WSxyyBhCcori','Zoé','Legros','Mérignac','24, chemin Antoine Courtois',NULL,'33700','023e80b6119b036805fffcd3df23772cf12b5da7',50,'+33 8 21 77 16 43'),(689,'employeeemail.2@gmail.com','$2y$13$9i0EnNdmZFBvY2IjhNckceGl0KPGP.CHaslLxQwU3sz7qWAAARchK','Daniel','Moulin','Pessac','53, avenue Maury',NULL,'33600','92d6f6b0d9b3e3cad30649547b08efd20c0c1e27',50,'+33 1 64 27 22 01'),(690,'employeeemail.3@gmail.com','$2y$13$c1lcR8/5XbEI.k1.OkG1a.nF5OpmhWCQEH.oYYTdoC6/afCRnISNi','Arthur','Gilbert','Mérignac','42, avenue de Faure',NULL,'33700','5f1112194d6cc345b02dd712342e44a13bc74d55',50,'02 00 06 47 05'),(691,'employeeemail.4@gmail.com','$2y$13$RTvzvLVENr7DRQDtIolZAev0OzGf4B31fmbt5AMYAVA1axJWxWTLC','Louise','Delattre','Lormont','rue de Cordier',NULL,'33310','a5ca9b834b9fe3cc8e234d20f471315ccd105c88',50,'0759615375'),(692,'employeeemail.5@gmail.com','$2y$13$Y4WrqFukNB9mpmaQXzQwU.FaJEpH9RDWlFkNPF6owsq.UPfWX3YmO','Manon','Hernandez','Cenon','boulevard de Colin',NULL,'33150','65a57faaf65a3807d7eb4704e1bafa8a4875ac08',50,'0386843684'),(693,'employeeemail.6@gmail.com','$2y$13$UJQ54.2ELwyJ/vp76QISxusr4hItILC253DC0djn5Ei2b4zUb6x56','Gérard','Lefevre','Pessac','71, impasse Dos Santos',NULL,'33600','ae4066d4e6208c1a87ab2e19cc90d12e22cfa297',50,'0183541373'),(694,'employeeemail.7@gmail.com','$2y$13$hvqYOJuQLu8QZo9PdW7XpOT4OeeTH3hl0ie.71pEghgqq3d95k4Te','Guy','Roy','Talence','rue Léon Menard',NULL,'33400','343ccdccc28d7afe8efc43cbb5541f3a5ab8a1e9',50,'09 69 22 03 37'),(695,'employeeemail.8@gmail.com','$2y$13$5wcbCD9tIL03THeFDSGVi.lxXqjLzuYmHarpqOdK0kGeQdhNpv95i','Gabrielle','Didier','Cenon','48, place de Bourgeois',NULL,'33150','7d7531badb7e9e3223e921383051946ab15e31d7',50,'+33 (0)8 91 72 60 72'),(696,'employeeemail.9@gmail.com','$2y$13$TySO4.D4c.fQzQUBDZayy.PDMQw5Sk5M7D4HlONUtyG5tq/SG9fWm','Patricia','Moulin','Talence','35, boulevard Célina Marechal',NULL,'33400','91d3c2d11759f738507c23bd4d61c327c9b48759',50,'+33 7 77 36 29 23'),(697,'employeeemail.10@gmail.com','$2y$13$.gDaCR1oSOzqdtMPmGlN5.WwjDkkcSgydsJIkd4qPrjgN400IdWqm','Roland','Leleu','Bègles','47, rue de Blanc',NULL,'33130','49a0b1104c03e7a33f39082c7339f13233b11947',50,'0782110579'),(698,'employeeemail.11@gmail.com','$2y$13$uZaVr9lTDXfo1gchKGRoguhla9H1xQx.0XZcBU8eUKgjqZMTkPuVC','Guillaume','Marchal','Pessac','42, place Le Roux',NULL,'33600','89df1dae755a92ac206d97a326bf6ecac9554c95',50,'+33 (0)1 34 33 44 85'),(699,'employeeemail.12@gmail.com','$2y$13$pj6x4dIsPQVO1ovNyDBP6.zZXrkaW39Aat0muHV240UVFMQpQROOK','Manon','Gilles','Cenon','1, boulevard Dupont',NULL,'33150','bbc101166bfeec41d147555ce86b83e0b29dd12c',50,'+33 9 03 49 15 14'),(700,'employeeemail.13@gmail.com','$2y$13$vUYl9r8N9IFTBsQ28sg5ce58sMxmopyOAErO0z4r.hyqM8UKTzOnO','Laetitia','Joubert','Bordeaux','59, impasse de Bodin',NULL,'33000','7c0ef3cd53f7c627b8f5d285dfe51c17e58e9923',50,'05 30 39 46 93'),(701,'employeeemail.14@gmail.com','$2y$13$jYiX0pinIfeAKqCYdfYuuOAAbseAwr4lPxVNh.p2FuxgaqSapCdyC','Alix','Lopez','Mérignac','774, place René Guibert',NULL,'33700','1de4beb1b4a052043e8c87685ecc45cadd094548',50,'+33 8 91 01 69 64'),(702,'employeeemail.15@gmail.com','$2y$13$eEbu5we2d49bnzCP0qU0I.XnCNmi04rHRJ.KBR8enjm6LMQKv717q','Christelle','Muller','Bègles','43, avenue Nath Aubert',NULL,'33130','71270af80cdce6f3b7e68aa78aa1a8e2d051f139',50,'06 35 56 40 89'),(703,'employeeemail.16@gmail.com','$2y$13$jR3OOwbeI/dJHt.uHVnUDeki9jCjZ2Xwc172DOwCP6bc59HvtLnNa','Marie','Charrier','Mérignac','place de Leveque',NULL,'33700','0d90376f03a3e2f38ee09290cc8a83a9112f2980',50,'02 49 02 57 71'),(704,'employeeemail.17@gmail.com','$2y$13$M6w0z/WTqFJWcVm0DXXLgeh7l1L1fWzH4tzHJyXRa7pj61ylkeLpm','Lucie','Blanchet','Bègles','impasse de Bertrand',NULL,'33130','1fc49eead809a3f4b85a7eec1069f2c77073e832',50,'0596684019'),(705,'employeeemail.18@gmail.com','$2y$13$ox9RbVCrVQbxj9Sg8jFsPu5AvCkE/FT4qGIL/4MdtVsFvVyKniouu','Josette','Laroche','Cenon','82, boulevard Delorme',NULL,'33150','f903ab40c0a1be9d0d6c980292c5c58e9e852cd2',50,'07 34 67 18 87'),(706,'employeeemail.19@gmail.com','$2y$13$e688clW1itFUMdjPwrXTi.EeTtb020uRNu7KEokahBRHn0J1482gW','Véronique','Raynaud','Pessac','192, avenue Chauvet',NULL,'33600','a5f39029fac09bf0222001d8ed2067473be26af0',50,'+33 5 96 06 32 28'),(707,'employeeemail.20@gmail.com','$2y$13$5tOkIwiszHGGZ3l3ny6/oODkWb38WsMQ2CB3QjuvkdGUUaLro/oom','Émile','Klein','Bègles','66, impasse Adrien Bonnet',NULL,'33130','e2f985a9e1e465535bace2179594f541c77d1e83',50,'+33 (0)1 01 29 00 87'),(708,'email.1@gmail.com','$2y$13$7FxlQ65WWA0TDX27wVYfZuvqKfeWkjj4cEHVeoO5u8Qi9VmTFO5BO','Alice','Bourgeois','Talence','90, impasse Thomas Gonzalez',NULL,'33400','4e27c0263211e033e8ca94e556f93c626efb55a8',51,'+33 8 24 41 28 02'),(709,'email.2@gmail.com','$2y$13$3f9Gb7RLTkmovQfSj1OUieTtqU/Pm5.QFNSEQ2gtYuA0Uhoj1Ggm.','Margaux','Ollivier','Bordeaux','4, impasse de Mallet',NULL,'33000','36aadef5b0901a16964bacd5660e163c8df8999c',51,'+33 (0)5 50 59 47 15'),(710,'email.3@gmail.com','$2y$13$yjltqSaCdQfiX7D/zmfduuCqjBKh0UdbIXmBx5yOFVQa4//mKOwr2','Augustin','Adam','Pessac','1, impasse Michel Lefevre',NULL,'33600','5713f177520ed9154d18457895ebb3d802df51e1',51,'+33 6 08 16 93 27'),(711,'email.4@gmail.com','$2y$13$rFg6eorSIK.fNtClktQFyOw5UDTWwPZzUBLGEIPDAd5G8TY99TM1m','Agathe','Baron','Lormont','49, avenue Jean',NULL,'33310','c679efb86594433f5354be8c555c2d01079d8d80',51,'+33 (0)1 07 45 81 77'),(712,'email.5@gmail.com','$2y$13$Pg1h9H6bRbLJArgUklg6ueWjfrRS6DZJ42R5XHIV0fWlO0eJnxIxq','Bernard','Ollivier','Bordeaux','54, boulevard Fernandes',NULL,'33000','85836324a22ed530c14622e5e012f0cbe9e06e27',51,'08 92 73 71 49'),(713,'email.6@gmail.com','$2y$13$ZaXVoW.1U.HsI7si6oaowugkwVOIodsQGwfPxH1dGkky20OiXqB6.','Étienne','Peron','Mérignac','place Moulin',NULL,'33700','59d109d581d4ae58385fd963e17089997c97f7aa',51,'07 49 34 74 03'),(714,'email.7@gmail.com','$2y$13$ZBSWEQZVFM.PhjqHA.n59uTnIOM7HNjUOkZc6a/D0KOxNUrKw1gQm','Charles','Guillon','Pessac','263, avenue Bazin',NULL,'33600','631c8807e698f11393a69238684067e10aa9001a',51,'01 66 36 41 47'),(715,'email.8@gmail.com','$2y$13$.T/3AezhDNmLnY6DZsXSMexZpsugx.0gaTJRvf8wya3Vn9wTqeIza','Maryse','Maillet','Bègles','458, impasse de Boulanger',NULL,'33130','bba698aa420d53890d55a435183cdaeae422f37f',51,'+33 (0)9 33 83 72 44'),(716,'email.9@gmail.com','$2y$13$656QgsomKuoxp.hPhq2vlO4Zhx27bBeggXWMlMRb0H8bBUsuYbgye','Sébastien','Dufour','Mérignac','rue Arnaude Hoareau',NULL,'33700','3efb0984e03834f3c332ddad9cfe3daea2e0620b',51,'0813133376'),(717,'email.10@gmail.com','$2y$13$7EgkTFKswxaGGz8aLVOy5uj5nZkA1BDnH.p2P8WzuSRGIy/BAwmVW','Gérard','Dufour','Mérignac','27, avenue Bailly',NULL,'33700','5e683dcc3819fa8f18c8d8dc669473c0f153aaf9',51,'+33 2 20 79 39 60'),(718,'email.11@gmail.com','$2y$13$SOjUX435WwMvjeUikg2z2eMN8oH4C7BirBN9yvS/iZBPKbrzjVJ4q','Louise','Jacques','Cenon','75, rue Valérie Arnaud',NULL,'33150','109fe3b93f64bc00e8ace35fe049e8712d249f0d',51,'0300407295'),(719,'email.12@gmail.com','$2y$13$o8yQRNpW8LWjQT6vBaTnvex9RcQscu7.zDHyrGH/I8S5fI6wM1Q8S','Claude','Leroux','Cenon','57, chemin Weber',NULL,'33150','be15b7197e1d0169272d9877d94641f8e48761c7',51,'+33 (0)1 27 05 33 70'),(720,'email.13@gmail.com','$2y$13$Twg/QTjMCWbSXRdIdiiCoucth92coMEE9E.YM6T0jABBwXTpVXP.S','Alphonse','Moreau','Lormont','18, place Lesage',NULL,'33310','a225076a3b6bafe535c6d6f01016e01f2011c33c',51,'+33 5 86 63 40 19'),(721,'email.14@gmail.com','$2y$13$tpSwjvsOEKxqLLUEQv9i4O9m/6EVg1jng5drOxJIEBw1agGyI/k/e','Bertrand','Lamy','Cenon','269, chemin Nguyen',NULL,'33150','325f776ad6bc5d021c77eec4a9be04cc0c753fa3',51,'0410070976'),(722,'email.15@gmail.com','$2y$13$8e7c47mXZ1w90xp7tTCDpeuONgg5MZZ7H1t3C5Y3OdzCE.I0grd9S','Simone','Riou','Bordeaux','82, impasse de Brun',NULL,'33000','9b4ea33179d0938e74778cc76e9e8df77928076d',51,'0902708815'),(723,'email.16@gmail.com','$2y$13$ZWo/uZh9FdzJbY2oOcoedejT3M7w7OFhLWLwF9adDXCbJbiEXLky6','Claude','Peltier','Talence','67, impasse de Bernier',NULL,'33400','a9e101cd1e4267efeee3fd6157076e34a4a5ac68',51,'0149503152'),(724,'email.17@gmail.com','$2y$13$ereCGPh4yUIEUFERo0dCKuUujp7LtYWk4saEddOUEr04yrn2J3zKe','Daniel','Remy','Talence','6, rue Antoine',NULL,'33400','0b3171c19171b0523e279ddb970d6bcd9e18e820',51,'+33 (0)1 03 44 31 93'),(725,'email.18@gmail.com','$2y$13$2WGPIuDqrsPaCTaCt7sWwuf5sRR.AA8efymGoEk9oQMqtw3dvN7CO','Sophie','Fernandes','Lormont','21, chemin Peron',NULL,'33310','ac2d12e500842417412396b00f984a885b683dfc',51,'+33 (0)9 05 33 77 07'),(726,'email.19@gmail.com','$2y$13$JFOVlJ2RQfFjAy/NzS6IVOikdtF15zMwDVRC316MQZPhZpuZyZa/2','Charlotte','Jean','Pessac','83, rue de Garcia',NULL,'33600','688989ed2b0b99c63630f16814ec269cdaf60b48',51,'02 38 13 73 70'),(727,'email.20@gmail.com','$2y$13$vPwL8WQadH.bNzC5pggyZOOxyXWEg0s35b8.Tc/xrnOVE3QQzDFBS','Corinne','Leconte','Talence','rue Rossi',NULL,'33400','de8d5bb57adffa54d22f166592bd644696882237',51,'+33 (0)3 92 20 21 10'),(728,'email.21@gmail.com','$2y$13$yJMYFxCZLVJrJXA0r4SNrOKHOwaU52paCL//kIbDC7ERHMHrNI6AC','Augustin','Barbier','Bègles','25, avenue de Costa',NULL,'33130','38c98c783830aaef349db8e18a043a2ebd224355',51,'07 58 06 05 79'),(729,'email.22@gmail.com','$2y$13$4wKk0styVJZKs6A4C8V7KukzyqNTAaKGRCLkI/4e0ub306/TpAXFe','Martin','Pereira','Bègles','31, avenue Voisin',NULL,'33130','39a937c519a0b2751ae907324c1aa0c964f8fab8',51,'0525685070'),(730,'email.23@gmail.com','$2y$13$R7yoW1los8i54LqkimiP.e2sJ/udEGE/h0Xx1IPvMf6UCmlvvw3Ha','Thibaut','Monnier','Mérignac','7, boulevard Nicolas',NULL,'33700','23af0eb59154b2e8855621531748d6f9fa87370b',51,'+33 (0)1 34 23 99 06'),(731,'email.24@gmail.com','$2y$13$kL7cpdCjWLUn0tfa10hQGO/RXatPHVS4aTBYjASpNPDxztsYAT0h6','Édouard','Jacquet','Bordeaux','boulevard Margaret Lejeune',NULL,'33000','58882a618f6be7341bb5588159a8d122d4b6076e',51,'0395995968'),(732,'email.25@gmail.com','$2y$13$s.tsP4ZIjOiXGtyfXTOT1ONNGRyZNiTrvaP.jmu6avLTkEllwSr02','Gilbert','Durand','Cenon','boulevard Morel',NULL,'33150','56f991911c96ee2f677af2987cf1d963267a71e4',51,'08 18 30 19 82'),(733,'email.26@gmail.com','$2y$13$b0emm5xwdVZ5QHMhLfb5auogzonvdTuLkWSBXfzJoyOrF/WE1smUG','Anouk','Coulon','Bordeaux','44, boulevard de Dubois',NULL,'33000','b266baef11fdc58f64ab1a120bafa307a9a1641a',51,'05 56 88 43 52'),(734,'email.27@gmail.com','$2y$13$AItIGbO.P1H6Z8DD6oyQNubHdvcNngOE3E6TDwjeE3Mv7HPasAeli','Christelle','Monnier','Talence','499, impasse Louis',NULL,'33400','5931e7d3aa7d6731d8407c147cad1450e6168020',51,'0732218741'),(735,'email.28@gmail.com','$2y$13$YmRmPXLYGbQYsFyFA3iF3OVn0.WetId.XKu/I84/dBg./LawfRJy6','Emmanuel','Leduc','Bordeaux','24, rue Stéphanie Perrot',NULL,'33000','89d2d324f76e29f02e92acf10280890b83041abd',51,'+33 4 42 07 16 38'),(736,'email.29@gmail.com','$2y$13$Fq/icZR8oJcLnSKpPuJbtectEXj7/p6DrwGKhQyiBnm1T.Gh6gMqO','François','Thierry','Bordeaux','41, place Ferrand',NULL,'33000','83bef3a3c9ef60fbf7eb4a583198e95ba523195c',51,'0891349132'),(737,'email.30@gmail.com','$2y$13$WQ2L0/jgO0nZYmsTBiq7Be/cgeS4zsCfIRuXyppviLmJfds0qtQeO','Constance','Lopez','Bordeaux','5, rue Imbert',NULL,'33000','7d83f1592aeb4935a02f450a21a2069a447c0e6b',51,'03 48 96 93 22');
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-29 19:50:05
