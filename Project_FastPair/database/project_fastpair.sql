-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: project_fastpair
-- ------------------------------------------------------
-- Server version	8.4.9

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
-- Table structure for table `harga_awal`
--

DROP TABLE IF EXISTS `harga_awal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `harga_awal` (
  `id_harga` int NOT NULL AUTO_INCREMENT,
  `id_kategori` int NOT NULL,
  `id_kerusakan` int DEFAULT NULL,
  `harga_min` int DEFAULT NULL,
  `harga_max` int DEFAULT NULL,
  PRIMARY KEY (`id_harga`),
  KEY `id_kategori` (`id_kategori`),
  KEY `fk_harga_kerusakan` (`id_kerusakan`),
  CONSTRAINT `fk_harga_kerusakan` FOREIGN KEY (`id_kerusakan`) REFERENCES `tingkat_kerusakan` (`id_kerusakan`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `harga_awal_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_barang` (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `harga_awal`
--

LOCK TABLES `harga_awal` WRITE;
/*!40000 ALTER TABLE `harga_awal` DISABLE KEYS */;
INSERT INTO `harga_awal` VALUES (1,1,1,50000,100000),(2,1,2,100000,400000),(3,1,3,400000,800000),(4,2,1,70000,150000),(5,2,2,150000,500000),(6,2,3,500000,1000000);
/*!40000 ALTER TABLE `harga_awal` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori_barang`
--

DROP TABLE IF EXISTS `kategori_barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kategori_barang` (
  `id_kategori` int NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori_barang`
--

LOCK TABLES `kategori_barang` WRITE;
/*!40000 ALTER TABLE `kategori_barang` DISABLE KEYS */;
INSERT INTO `kategori_barang` VALUES (1,'Handphone'),(2,'Laptop');
/*!40000 ALTER TABLE `kategori_barang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifikasi`
--

DROP TABLE IF EXISTS `notifikasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifikasi` (
  `id_notifikasi` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `id_servis` int NOT NULL,
  `pesan` text,
  `status_baca` enum('belum','sudah') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_notifikasi`),
  KEY `id_user` (`id_user`),
  KEY `id_servis` (`id_servis`),
  CONSTRAINT `notifikasi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  CONSTRAINT `notifikasi_ibfk_2` FOREIGN KEY (`id_servis`) REFERENCES `servis` (`id_servis`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifikasi`
--

LOCK TABLES `notifikasi` WRITE;
/*!40000 ALTER TABLE `notifikasi` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifikasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `servis`
--

DROP TABLE IF EXISTS `servis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `servis` (
  `id_servis` int NOT NULL AUTO_INCREMENT,
  `id_user` int DEFAULT NULL,
  `nama_barang` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `keluhan` text COLLATE utf8mb4_general_ci,
  `tanggal_masuk` datetime DEFAULT CURRENT_TIMESTAMP,
  `id_status` int DEFAULT NULL,
  `keterangan` varchar(500) COLLATE utf8mb4_general_ci DEFAULT 'Belum Ada Keterangan',
  `id_kategori` int DEFAULT NULL,
  `id_kerusakan` int DEFAULT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id_servis`),
  KEY `id_user` (`id_user`),
  KEY `id_status` (`id_status`),
  KEY `id_kategori` (`id_kategori`),
  KEY `fk_servis_kerusakan` (`id_kerusakan`),
  CONSTRAINT `fk_servis_kerusakan` FOREIGN KEY (`id_kerusakan`) REFERENCES `tingkat_kerusakan` (`id_kerusakan`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `servis_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  CONSTRAINT `servis_ibfk_2` FOREIGN KEY (`id_status`) REFERENCES `status_servis` (`id_status`),
  CONSTRAINT `servis_ibfk_3` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_barang` (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `servis`
--

LOCK TABLES `servis` WRITE;
/*!40000 ALTER TABLE `servis` DISABLE KEYS */;
INSERT INTO `servis` VALUES (1,2,'laptop lenovo','Windowsnya g bisa update','2026-05-02 04:05:47',2,'Terpaksa instal ulang windows, backup data dokumen',2,2,'43546b4f6e9f464fafea4efacac54851~tplv-aphluv4xwc-resize-jpeg_700_0.jpeg'),(2,2,'Hp infinix','tombol volume dan powernya g bisa di pencet dan juga layarnya ghost touch','2026-05-11 10:47:03',3,'Perbaikan tombol dan perbaikan pada layar (kabelnya da yang lepas)',1,2,'6a015137a6e81.jpg'),(3,2,'Samsung Galaxy A3','Lcd kena, abis jatoh g bisa nyala :( pls helep mih','2026-05-17 19:55:32',3,'Belum Ada Keterangan',1,2,'6a09bac45822f.jpg'),(6,4,'MSI KATANA A15 B8VE','fan laptop saya berbunyi dengan sangat keras seperti ada yang mengganjal','2026-05-22 06:46:37',1,'Belum Ada Keterangan',2,2,'6a0f995d5fdca.jpg'),(7,2,'Samsung Galaxy A12','Layar tidak bisa menyala tombol power tidak bisa di tekan','2026-05-22 08:19:19',3,'Ganti lcd dan perbaikan pada tombol',1,3,'6a0faf17e76cb.jpg'),(8,5,'mie ayam','hp ku bejat gabisa nyala','2026-05-22 12:34:06',1,'Belum Ada Keterangan',1,3,'6a0feacec9214.jpg');
/*!40000 ALTER TABLE `servis` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `status_servis`
--

DROP TABLE IF EXISTS `status_servis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `status_servis` (
  `id_status` int NOT NULL AUTO_INCREMENT,
  `nama_status` varchar(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Menunggu',
  PRIMARY KEY (`id_status`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `status_servis`
--

LOCK TABLES `status_servis` WRITE;
/*!40000 ALTER TABLE `status_servis` DISABLE KEYS */;
INSERT INTO `status_servis` VALUES (1,'Menunggu'),(2,'Proses'),(3,'Selesai');
/*!40000 ALTER TABLE `status_servis` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tingkat_kerusakan`
--

DROP TABLE IF EXISTS `tingkat_kerusakan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tingkat_kerusakan` (
  `id_kerusakan` int NOT NULL AUTO_INCREMENT,
  `nama_kerusakan` varchar(50) NOT NULL,
  PRIMARY KEY (`id_kerusakan`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tingkat_kerusakan`
--

LOCK TABLES `tingkat_kerusakan` WRITE;
/*!40000 ALTER TABLE `tingkat_kerusakan` DISABLE KEYS */;
INSERT INTO `tingkat_kerusakan` VALUES (1,'Ringan'),(2,'Sedang'),(3,'Berat');
/*!40000 ALTER TABLE `tingkat_kerusakan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transaksi_servis`
--

DROP TABLE IF EXISTS `transaksi_servis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transaksi_servis` (
  `id_transaksi` int NOT NULL AUTO_INCREMENT,
  `id_servis` int DEFAULT NULL,
  `biaya` int DEFAULT '0',
  `status_transaksi` enum('Sudah dibayar','Belum dibayar') COLLATE utf8mb4_general_ci DEFAULT 'Belum dibayar',
  PRIMARY KEY (`id_transaksi`),
  KEY `id_servis` (`id_servis`),
  CONSTRAINT `transaksi_servis_ibfk_1` FOREIGN KEY (`id_servis`) REFERENCES `servis` (`id_servis`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transaksi_servis`
--

LOCK TABLES `transaksi_servis` WRITE;
/*!40000 ALTER TABLE `transaksi_servis` DISABLE KEYS */;
INSERT INTO `transaksi_servis` VALUES (1,1,80000,'Belum dibayar'),(2,2,240000,'Sudah dibayar'),(3,3,0,'Belum dibayar'),(6,6,0,'Belum dibayar'),(7,7,100000,'Sudah dibayar'),(8,8,0,'Belum dibayar');
/*!40000 ALTER TABLE `transaksi_servis` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_lengkap` varchar(60) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `nomor_telp` varchar(15) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_general_ci DEFAULT 'user',
  `foto` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'foto_default.jpg',
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Zidhan','Zidhan Al-Farizi Muzaqi','$2y$10$SWaWz3/V2BBrJeNm.HzTVe0YutrIawknrRK6Wn2dPDQpWVzL/So4K','+62-000-0000-00','jalan raya, ngaban, tanggulangin','admin','6a0eee231a7b0.jpg'),(2,'rafa','Rafa Rizqullah Abdul Ghani','$2y$10$AXU0zM/RIlWS8h2ztiAVRebVvTWrldSOnqK3AG/yDDFefOtjZ2bZu','+62-123-4567-89','jalan raya, ngaban, tanggulangin','user','6a0b932965262.jpg'),(4,'March7th','March Bin Fuli','$2y$10$JYkt9YZsi/eehVM/aOcQs.AsaZfP4XhpnApO/Eb/HnqPA4Bk5vd62','+626782364','Astral Express, Bar Ujung Dunia, Planarcadia','user','6a0eee02bbcab.jpg'),(5,'aisyah','Firstania Aisyah Mubarrok','$2y$10$9KKjWRJV5/yKQCgrM97Zk.sH96zNHIE5r.ouTQNsYsXEHJVZHLMPO','081234567871','JL. SKOMDA IHIR. sekardangan RT 00 BANJIR','user','foto_default.jpg');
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

-- Dump completed on 2026-05-29 13:37:29
