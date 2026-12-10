-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: db_glam_museumtekstil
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
-- Current Database: `db_glam_museumtekstil`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `db_glam_museumtekstil` /*!40100 DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci */;

USE `db_glam_museumtekstil`;

--
-- Table structure for table `anggota`
--

DROP TABLE IF EXISTS `anggota`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `anggota` (
  `id_anggota` int(11) NOT NULL AUTO_INCREMENT,
  `nama_anggota` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','pengunjung') NOT NULL DEFAULT 'pengunjung',
  `id_jenis_fk` int(11) NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `tujuan` varchar(255) DEFAULT NULL,
  `sumber_info` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id_anggota`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`),
  KEY `id_jenis_fk` (`id_jenis_fk`),
  CONSTRAINT `anggota_ibfk_1` FOREIGN KEY (`id_jenis_fk`) REFERENCES `jenis_keanggotaan` (`id_jenis`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `jenis_keanggotaan`
--

DROP TABLE IF EXISTS `jenis_keanggotaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jenis_keanggotaan` (
  `id_jenis` int(11) NOT NULL AUTO_INCREMENT,
  `nama_jenis` varchar(50) NOT NULL,
  PRIMARY KEY (`id_jenis`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `kategori`
--

DROP TABLE IF EXISTS `kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(50) NOT NULL,
  PRIMARY KEY (`id_kategori`),
  UNIQUE KEY `uk_nama_kategori` (`nama_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `koleksi_tekstil`
--

DROP TABLE IF EXISTS `koleksi_tekstil`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `koleksi_tekstil` (
  `id_koleksi` int(11) NOT NULL AUTO_INCREMENT,
  `nomor_inventaris` varchar(30) NOT NULL,
  `judul_koleksi` varchar(150) NOT NULL,
  `tahun_perolehan` int(11) DEFAULT NULL,
  `id_kategori_fk` int(11) NOT NULL,
  `tanggal_masuk` timestamp NOT NULL DEFAULT current_timestamp(),
  `gambar` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  PRIMARY KEY (`id_koleksi`),
  UNIQUE KEY `uk_nomor_inventaris` (`nomor_inventaris`),
  KEY `fk_koleksi_kategori` (`id_kategori_fk`),
  CONSTRAINT `fk_koleksi_kategori` FOREIGN KEY (`id_kategori_fk`) REFERENCES `kategori` (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-11  6:40:29

-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: db_glam_museumtekstil
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Dumping data for table `kategori`
--

LOCK TABLES `kategori` WRITE;
/*!40000 ALTER TABLE `kategori` DISABLE KEYS */;
INSERT INTO `kategori` VALUES (1,'Batik'),(3,'Celup Ikat'),(5,'Lainnya'),(4,'Sulam'),(2,'Tenun');
/*!40000 ALTER TABLE `kategori` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `jenis_keanggotaan`
--

LOCK TABLES `jenis_keanggotaan` WRITE;
/*!40000 ALTER TABLE `jenis_keanggotaan` DISABLE KEYS */;
INSERT INTO `jenis_keanggotaan` VALUES (1,'Umum'),(2,'Pelajar / Mahasiswa'),(3,'Peneliti');
/*!40000 ALTER TABLE `jenis_keanggotaan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `koleksi_tekstil`
--

LOCK TABLES `koleksi_tekstil` WRITE;
/*!40000 ALTER TABLE `koleksi_tekstil` DISABLE KEYS */;
INSERT INTO `koleksi_tekstil` VALUES (1,'MT-BTK-1980-001','Batik Sidomukti',1980,1,'2026-11-17 10:16:17','batik_sidomukti.jpg','Batik Sidomukti adalah motif batik klasik khas Keraton Surakarta yang dikembangkan pada era Kesultanan Mataram Islam sekitar abad ke-17 hingga ke-18 (oleh Pakubuwono IV) sebagai turunan dari motif Sidomulyo. Didominasi warna cokelat soga elegan dengan ornamen filosofis seperti sayap garuda, kupu-kupu, dan meru, motif ini umumnya dikenakan dalam upacara pernikahan adat Jawa maupun acara resmi sebagai simbol doa kebahagiaan dan keharmonisan yang abadi.'),(2,'MT-BTK-1994-002','Batik Mega Mendung',1994,1,'2026-11-17 10:16:17','batik_mega_mendung.jpg','Batik Mega Mendung adalah motif batik ikonik khas Cirebon yang lahir pada abad ke-16 dari akulturasi budaya lokal dan Tionghoa saat pernikahan Sunan Gunung Jati dengan Putri Ong Tien. Ditandai dengan gradasi warna biru menyerupai gumpalan awan pembawa hujan, motif ini melambangkan kesabaran, ketenangan jiwa, serta kemampuan mengendalikan diri dan kerap dikenakan dalam acara resmi maupun kasual.'),(3,'MT-TNN-1984-001','Tenun Sumba',1984,2,'2026-11-17 10:16:17','kain_tenun_sumba.jpg','Tenun Sumba merupakan kain tenun ikat tradisional khas Pulau Sumba, Nusa Tenggara Timur, yang telah diwariskan selama ratusan tahun sejak masa pra-kolonial dan sarat akan nilai spiritual serta penghormatan terhadap leluhur. Menggunakan pewarna alami dari akar mengkudu dan daun nila dengan motif ikonik seperti kuda, ayam, dan tengkorak, kain ini berperan penting dalam upacara adat, perkawinan, hingga ritual pemakaman.'),(4,'MT-TNN-1989-002','Kain Songket',1989,2,'2026-11-17 10:16:17','kain_songket.jpg','Kain Songkat merupakan kain tenun tradisional mewah yang telah berkembang sejak masa Kerajaan Sriwijaya (abad ke-7 hingga ke-13) menggunakan benang emas atau perak sebagai lambang kemuliaan dan kejayaan dalam budaya Melayu serta Sumatra. Didominasi warna-warna cerah dan kontras dengan motif geometris maupun flora yang rumit, kain ini umumnya dikenakan dalam upacara pernikahan adat maupun acara resmi sebagai simbol kehormatan.'),(5,'MT-TNN-1998-003','Kain Ulos',1998,2,'2026-11-17 10:16:17','ulos_batak.jpg','Kain Ulos merupakan kain tenun tradisional kebanggaan masyarakat Batak, Sumatra Utara, yang telah ada sejak zaman nenek moyang suku Batak (era pra-kolonial) sebagai penghangat tubuh di wilayah pegunungan sebelum berkembang menjadi benda adat sakral. Didominasi warna merah, hitam, dan putih dengan ragam motif geometris, kain ini melambangkan kasih sayang, restu, dan ikatan kekerabatan dalam setiap fase kehidupan adat Batak.'),(6,'MT-CIK-2002-001','Kain Sasirangan',2002,3,'2026-11-17 10:16:17','sasirangan_banjar.jpg','Kain Sasirangan merupakan kain adat khas suku Banjar, Kalimantan Selatan, yang bermula pada abad ke-12 hingga ke-14 di era Kerajaan Negara Dipa dengan fungsi awal sebagai media penyembuhan serta perlindungan diri. Dibuat melalui teknik jelujur dan celup ikat dengan perpaduan warna kontras serta motif tradisional seperti gigi haruan dan naga balimbur, kain ini kini banyak dikenakan dalam acara adat hingga busana sehari-hari.'),(7,'MT-CIK-2006-002','Kain Jumputan',2006,3,'2026-11-17 10:16:17','kain_jumputan.jpg','Kain Jumputan merupakan kain tradisional berteknik celup ikat yang diperkirakan mulai masuk ke Nusantara pada abad ke-7 hingga ke-8 seiring jalur perdagangan sutra Tiongkok dan berkembang pesat di Palembang serta Jawa. Ditandai dengan pola titik maupun lingkaran cerah dari ikatan tali sebelum proses pewarnaan, kain berbahan ringan ini kerap dikenakan sebagai selendang, busana pesta, maupun pelengkap pakaian adat.'),(8,'MT-SLM-2007-001','Kain Kasab',2007,4,'2026-11-17 10:16:17','kain_kasab.jpg','Kain Kasab merupakan kain sulam tradisional khas Aceh yang telah dikenal sejak masa Kesultanan Aceh pada abad ke-15, dibuat menggunakan benang emas atau perak di atas kain beludru berwarna cerah. Dihiasi ragam motif flora simetris yang melambangkan kemewahan dan keagungan, kain ini umumnya digunakan dalam upacara pernikahan adat, pelaminan, serta busana kebesaran masyarakat Aceh.'),(9,'MT-SLM-2010-002','Kain Karawo',2001,4,'2026-11-17 10:16:17','karawo_gorontalo1.jpg','Kain Karawo merupakan kain sulam ikonik khas Gorontalo yang mulai ditekuni masyarakat setempat sejak awal abad ke-18 (sekitar tahun 1713) melalui teknik kerawang, yaitu mencabut serat benang kain sebelum menyulamnya kembali. Menampilkan motif flora maupun kaligrafi yang tampak menyatu rapi dengan serat kainnya, kain bernuansa lembut ini melambangkan ketelitian dan kesabaran serta banyak dikenakan sebagai busana resmi maupun pakaian adat.'),(16,'MT-BTK-1999-004','Batik Parang',1999,1,'2026-11-25 12:43:47','batik_parang.jpg','Batik Parang merupakan salah satu motif batik tertua di Jawa yang diciptakan pada masa Kesultanan Mataram Islam sekitar abad ke-16 oleh Panembahan Senopati dan dulunya merupakan motif larangan khusus keluarga kerajaan. Memiliki pola garis diagonal menyerupai ombak lautan yang tak pernah putus, motif berwibawa ini melambangkan semangat pantang menyerah, keteguhan hati, dan kesinambungan perjuangan hidup.'),(18,'MT-BTK-1997-005','Batik Sekar Jagad',1997,1,'2026-11-27 12:31:14','batik_sekarjagad.jpg','Batik Sekar Jagad merupakan motif batik klasik asal Yogyakarta dan Surakarta yang telah dikenal sejak abad ke-18 dengan arti harfiah \"bunga dunia\", melambangkan keindahan, keragaman budaya, serta keharmonisan hidup. Ditandai dengan susunan pola geometris menyerupai pulau-pulau kecil yang berisi aneka motif flora berbeda di tiap bidangnya, batik ini kerap dikenakan dalam acara resmi maupun pernikahan sebagai simbol pesona'),(23,'MT-TNN-1999-004','Tenun Baduy',1999,2,'2026-12-04 16:40:42','koleksi_b87c283a75e0.jpg','Tenun Baduy merupakan');
/*!40000 ALTER TABLE `koleksi_tekstil` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-11  6:40:29
