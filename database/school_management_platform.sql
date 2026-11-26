CREATE DATABASE IF NOT EXISTS `school_management_platform` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `school_management_platform`;
/*M!999999\- enable the sandbox mode */ 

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
DROP TABLE IF EXISTS `academic_years`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `academic_years` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(20) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `notes` varchar(300) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `academic_years_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `academic_years` WRITE;
/*!40000 ALTER TABLE `academic_years` DISABLE KEYS */;
INSERT INTO `academic_years` VALUES
(1,'2026/2027','2026-07-14','2027-06-27',1,'Tahun ajaran berjalan','2026-11-11 09:00:55','2026-11-11 09:00:55'),
(2,'2025/2026','2025-07-14','2026-06-27',0,'Tahun ajaran sebelumnya','2026-11-11 09:00:57','2026-11-11 09:00:57'),
(3,'2027/2028','2027-07-14','2028-06-27',0,'Tahun ajaran PPDB','2026-11-11 09:00:57','2026-11-11 09:00:57');
/*!40000 ALTER TABLE `academic_years` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `achievements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `achievements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `level` varchar(30) NOT NULL DEFAULT 'kabupaten',
  `year` smallint(5) unsigned NOT NULL,
  `person` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `achievements` WRITE;
/*!40000 ALTER TABLE `achievements` DISABLE KEYS */;
INSERT INTO `achievements` VALUES
(1,'Juara 1 Olimpiade Sains Nasional Bidang Fisika','nasional',2025,'Tim Olimpiade Fisika','Prestasi membanggakan yang mengharumkan nama sekolah.','achievements/medal-amber-40.svg',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(2,'Medali Emas Olimpiade Matematika Provinsi','provinsi',2026,'Rizky Pratama','Prestasi membanggakan yang mengharumkan nama sekolah.','achievements/medal-amber-41.svg',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(3,'Juara 2 Lomba Debat Bahasa Inggris','provinsi',2026,'Tim Debat','Prestasi membanggakan yang mengharumkan nama sekolah.','achievements/medal-amber-42.svg',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(4,'Juara 1 Futsal Antar SMA','kabupaten',2025,'Tim Futsal Putra','Prestasi membanggakan yang mengharumkan nama sekolah.','achievements/medal-amber-43.svg',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(5,'Juara Harapan Lomba Robotik','nasional',2026,'Tim Robotik','Prestasi membanggakan yang mengharumkan nama sekolah.','achievements/medal-amber-44.svg',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(6,'Juara 1 Paduan Suara Tingkat Kota','kabupaten',2026,'Paduan Suara Sekolah','Prestasi membanggakan yang mengharumkan nama sekolah.','achievements/medal-amber-45.svg',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(7,'Juara 3 Lomba Karya Tulis Ilmiah','provinsi',2025,'Salsabila Putri','Prestasi membanggakan yang mengharumkan nama sekolah.','achievements/medal-amber-46.svg',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(8,'Juara 1 Pidato Bahasa Indonesia','kecamatan',2026,'Dimas Saputra','Prestasi membanggakan yang mengharumkan nama sekolah.','achievements/medal-amber-47.svg',1,'2026-11-11 09:01:24','2026-11-11 09:01:24');
/*!40000 ALTER TABLE `achievements` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(30) NOT NULL,
  `subject_type` varchar(60) DEFAULT NULL,
  `subject_id` bigint(20) unsigned DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `activity_logs_created_at_index` (`created_at`),
  KEY `activity_logs_action_index` (`action`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES
(1,1,'login',NULL,NULL,'Login ke aplikasi','127.0.0.1','2026-11-11 08:01:28','2026-11-11 08:01:28'),
(2,7,'create',NULL,NULL,'Menambah berita: PPDB Online Resmi Dibuka','127.0.0.1','2026-11-11 03:01:28','2026-11-11 03:01:28'),
(3,4,'ppdb',NULL,NULL,'Berkas terverifikasi: pendaftar PPDB','127.0.0.1','2026-11-10 22:01:28','2026-11-10 22:01:28'),
(4,5,'payment',NULL,NULL,'Memverifikasi pembayaran INV','127.0.0.1','2026-11-10 17:01:28','2026-11-10 17:01:28'),
(5,3,'update',NULL,NULL,'Mengubah kuota penerimaan','127.0.0.1','2026-11-10 12:01:28','2026-11-10 12:01:28'),
(6,6,'create',NULL,NULL,'Menambah siswa baru','127.0.0.1','2026-11-10 07:01:28','2026-11-10 07:01:28'),
(7,8,'login',NULL,NULL,'Login ke aplikasi','127.0.0.1','2026-11-10 02:01:28','2026-11-10 02:01:28'),
(8,5,'export',NULL,NULL,'Mengekspor Rekap Pembayaran (pdf)','127.0.0.1','2026-11-09 21:01:28','2026-11-09 21:01:28');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `alumni`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `alumni` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned DEFAULT NULL,
  `nis` varchar(30) DEFAULT NULL,
  `nisn` varchar(20) DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `gender` varchar(1) NOT NULL DEFAULT 'L',
  `graduation_year` smallint(5) unsigned NOT NULL,
  `major_id` bigint(20) unsigned DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `activity_type` varchar(20) NOT NULL DEFAULT 'kuliah',
  `institution` varchar(150) DEFAULT NULL,
  `position` varchar(150) DEFAULT NULL,
  `testimonial` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `alumni_student_id_foreign` (`student_id`),
  KEY `alumni_major_id_foreign` (`major_id`),
  KEY `alumni_name_index` (`name`),
  KEY `alumni_graduation_year_index` (`graduation_year`),
  CONSTRAINT `alumni_major_id_foreign` FOREIGN KEY (`major_id`) REFERENCES `majors` (`id`) ON DELETE SET NULL,
  CONSTRAINT `alumni_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `alumni` WRITE;
/*!40000 ALTER TABLE `alumni` DISABLE KEYS */;
INSERT INTO `alumni` VALUES
(1,NULL,NULL,NULL,'Taufik Maharani','L',2021,1,'082176218465',NULL,NULL,'kuliah','Politeknik Negeri Mekar','Kedokteran','Guru-guru membimbing dengan sabar. Bekal disiplin dan literasi dari sekolah sangat membantu saya di bangku kuliah.',NULL,1,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(2,NULL,NULL,NULL,'Aisyah Firmansyah','P',2020,1,'082122187168',NULL,NULL,'bekerja','RS Sehat Sentosa','Staf Administrasi','Ekstrakurikuler membentuk kepercayaan diri saya. Terima kasih sekolah tercinta!',NULL,1,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(3,NULL,NULL,NULL,'Aisyah Aprilia','P',2024,1,'082120127302',NULL,NULL,'wirausaha','Usaha Mandiri','Analis','Lingkungan belajar yang suportif membuat saya berani bermimpi lebih tinggi.',NULL,1,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(4,NULL,NULL,NULL,'Citra Setiawan','P',2021,1,'082129633508',NULL,NULL,'wirausaha','Usaha Mandiri','Pemilik Usaha','Guru-guru membimbing dengan sabar. Bekal disiplin dan literasi dari sekolah sangat membantu saya di bangku kuliah.',NULL,1,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(5,NULL,NULL,NULL,'Aldi Nugraha','L',2023,1,'082163362804',NULL,NULL,'bekerja','Bank Nusantara','Staf Administrasi','Ekstrakurikuler membentuk kepercayaan diri saya. Terima kasih sekolah tercinta!',NULL,1,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(6,NULL,NULL,NULL,'Taufik Syahputra','L',2022,1,'082133629339',NULL,NULL,'wirausaha','Usaha Mandiri','Analis','Lingkungan belajar yang suportif membuat saya berani bermimpi lebih tinggi.',NULL,1,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(7,NULL,NULL,NULL,'Taufik Purnama','L',2022,3,'082125116924',NULL,NULL,'wirausaha','Usaha Mandiri','Pemilik Usaha','Guru-guru membimbing dengan sabar. Bekal disiplin dan literasi dari sekolah sangat membantu saya di bangku kuliah.',NULL,1,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(8,NULL,NULL,NULL,'Rani Permata','P',2023,3,'082140041652',NULL,NULL,'wirausaha','Usaha Mandiri','Pemilik Usaha','Ekstrakurikuler membentuk kepercayaan diri saya. Terima kasih sekolah tercinta!',NULL,1,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(9,NULL,NULL,NULL,'Aldi Anggraini','L',2022,1,'082150559042',NULL,NULL,'kuliah','Politeknik Negeri Mekar','Kedokteran',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(10,NULL,NULL,NULL,'Aldi Syahputra','L',2020,2,'082136697395',NULL,NULL,'wirausaha','Usaha Mandiri','Analis',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(11,NULL,NULL,NULL,'Citra Syahputra','P',2022,3,'082143553503',NULL,NULL,'bekerja','RS Sehat Sentosa','Analis',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(12,NULL,NULL,NULL,'Fitri Ramadhan','P',2021,2,'082184076292',NULL,NULL,'bekerja','Bank Nusantara','Staf Administrasi',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(13,NULL,NULL,NULL,'Layla Firmansyah','P',2023,1,'082168493808',NULL,NULL,'kuliah','Universitas Nusantara','Manajemen',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(14,NULL,NULL,NULL,'Gita Setiawan','P',2024,3,'082191649203',NULL,NULL,'kuliah','Universitas Mandala','Hukum',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(15,NULL,NULL,NULL,'Hana Firmansyah','P',2024,3,'082139870704',NULL,NULL,'bekerja','Bank Nusantara','Staf Administrasi',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(16,NULL,NULL,NULL,'Aldi Lestari','L',2020,2,'082145411553',NULL,NULL,'bekerja','PT Maju Bersama','Pemilik Usaha',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(17,NULL,NULL,NULL,'Tiara Saputra','P',2025,3,'082184585664',NULL,NULL,'kuliah','Universitas Nusantara','Sastra Inggris',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(18,NULL,NULL,NULL,'Bunga Syahputra','P',2022,1,'082134106065',NULL,NULL,'bekerja','RS Sehat Sentosa','Pemilik Usaha',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(19,NULL,NULL,NULL,'Daffa Lestari','L',2023,1,'082132683568',NULL,NULL,'kuliah','Institut Teknologi Cendekia','Teknik Informatika',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(20,NULL,NULL,NULL,'Fitri Maharani','P',2021,3,'082141399493',NULL,NULL,'kuliah','Universitas Nusantara','Hukum',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(21,NULL,NULL,NULL,'Aldi Setiawan','L',2021,1,'082136666256',NULL,NULL,'bekerja','RS Sehat Sentosa','Analis',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(22,NULL,NULL,NULL,'Zahra Maharani','P',2022,2,'082168503912',NULL,NULL,'bekerja','RS Sehat Sentosa','Staf Administrasi',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(23,NULL,NULL,NULL,'Taufik Syahputra','L',2021,1,'082134431341',NULL,NULL,'wirausaha','Usaha Mandiri','Staf Administrasi',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(24,NULL,NULL,NULL,'Naufal Setiawan','L',2023,1,'082139394994',NULL,NULL,'wirausaha','Usaha Mandiri','Staf Administrasi',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(25,NULL,NULL,NULL,'Indah Purnama','P',2022,3,'082149297925',NULL,NULL,'kuliah','Institut Teknologi Cendekia','Kedokteran',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(26,NULL,NULL,NULL,'Vina Kurniawan','P',2022,1,'082139034494',NULL,NULL,'kuliah','Institut Teknologi Cendekia','Kedokteran',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(27,NULL,NULL,NULL,'Aisyah Saputra','P',2020,3,'082181816704',NULL,NULL,'wirausaha','Usaha Mandiri','Analis',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(28,NULL,NULL,NULL,'Yoga Santoso','L',2024,2,'082167653553',NULL,NULL,'kuliah','Institut Teknologi Cendekia','Kedokteran',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(29,NULL,NULL,NULL,'Lukman Setiawan','L',2025,3,'082123360579',NULL,NULL,'kuliah','Universitas Nusantara','Hukum',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(30,NULL,NULL,NULL,'Maya Santoso','P',2021,3,'082178322542',NULL,NULL,'bekerja','Bank Nusantara','Analis',NULL,NULL,0,'2026-11-11 09:00:59','2026-11-11 09:00:59');
/*!40000 ALTER TABLE `alumni` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `app_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `title` varchar(150) NOT NULL,
  `body` text DEFAULT NULL,
  `url` varchar(300) DEFAULT NULL,
  `icon` varchar(40) NOT NULL DEFAULT 'bell',
  `tone` varchar(20) NOT NULL DEFAULT 'emerald',
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_notifications_user_id_read_at_index` (`user_id`,`read_at`),
  CONSTRAINT `app_notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `app_notifications` WRITE;
/*!40000 ALTER TABLE `app_notifications` DISABLE KEYS */;
INSERT INTO `app_notifications` VALUES
(1,9,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(2,10,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(3,11,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(4,12,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(5,13,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(6,14,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(7,15,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(8,16,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(9,17,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(10,18,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(11,19,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(12,20,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(13,21,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(14,22,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(15,23,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(16,24,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(17,25,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(18,26,'Hasil seleksi PPDB diumumkan','Silakan cek hasil seleksi Anda di portal pendaftar.','http://localhost/school-management-platform/pendaftar','megaphone','amber',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(19,27,'Hasil seleksi PPDB diumumkan','Silakan cek hasil seleksi Anda di portal pendaftar.','http://localhost/school-management-platform/pendaftar','megaphone','amber',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(20,28,'Hasil seleksi PPDB diumumkan','Silakan cek hasil seleksi Anda di portal pendaftar.','http://localhost/school-management-platform/pendaftar','megaphone','amber',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(21,29,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(22,30,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(23,76,'Hasil seleksi PPDB diumumkan','Silakan cek hasil seleksi Anda di portal pendaftar.','http://localhost/school-management-platform/pendaftar','megaphone','amber',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(24,76,'Selamat! Anda diterima 🎉','Silakan lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(25,9,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(26,10,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(27,11,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(28,12,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(29,13,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(30,14,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(31,15,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(32,16,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(33,17,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(34,18,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(35,19,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(36,20,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(37,21,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(38,22,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(39,23,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(40,24,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(41,25,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(42,26,'Hasil seleksi PPDB diumumkan','Silakan cek hasil seleksi Anda di portal pendaftar.','http://localhost/school-management-platform/pendaftar','megaphone','amber',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(43,27,'Hasil seleksi PPDB diumumkan','Silakan cek hasil seleksi Anda di portal pendaftar.','http://localhost/school-management-platform/pendaftar','megaphone','amber',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(44,28,'Hasil seleksi PPDB diumumkan','Silakan cek hasil seleksi Anda di portal pendaftar.','http://localhost/school-management-platform/pendaftar','megaphone','amber',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(45,29,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(46,30,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(47,76,'Selamat! Anda diterima 🎉','Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.','http://localhost/school-management-platform/pendaftar','party-popper','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(48,9,'Daftar ulang selesai ✔','Selamat bergabung! NIS Anda: 20270001.','http://localhost/school-management-platform/pendaftar','graduation-cap','emerald',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(49,4,'Pendaftar baru menunggu verifikasi','Ada pendaftar PPDB yang perlu diperiksa.','http://localhost/school-management-platform/admin/ppdb/pendaftar','users','sky',NULL,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(50,3,'Pendaftar baru menunggu verifikasi','Ada pendaftar PPDB yang perlu diperiksa.','http://localhost/school-management-platform/admin/ppdb/pendaftar','users','sky',NULL,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(51,5,'Pendaftar baru menunggu verifikasi','Ada pendaftar PPDB yang perlu diperiksa.','http://localhost/school-management-platform/admin/ppdb/pendaftar','users','sky',NULL,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(52,5,'Bukti bayar baru','Beberapa bukti transfer menunggu verifikasi.','http://localhost/school-management-platform/admin/pembayaran','wallet','amber',NULL,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(53,7,'Pengaduan baru masuk','Ada pengaduan baru dari website.','http://localhost/school-management-platform/admin/pengaduan','message-square-warning','rose',NULL,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(54,1,'Selamat datang di SekolahPro','Data contoh telah dimuat. Silakan jelajahi seluruh fitur.','http://localhost/school-management-platform/admin','sparkles','emerald',NULL,'2026-11-11 09:01:28','2026-11-11 09:01:28');
/*!40000 ALTER TABLE `app_notifications` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `applicant_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `applicant_documents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `applicant_id` bigint(20) unsigned NOT NULL,
  `document_type_id` bigint(20) unsigned NOT NULL,
  `file` varchar(255) NOT NULL,
  `original_name` varchar(200) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `applicant_documents_applicant_id_document_type_id_unique` (`applicant_id`,`document_type_id`),
  KEY `applicant_documents_document_type_id_foreign` (`document_type_id`),
  CONSTRAINT `applicant_documents_applicant_id_foreign` FOREIGN KEY (`applicant_id`) REFERENCES `applicants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `applicant_documents_document_type_id_foreign` FOREIGN KEY (`document_type_id`) REFERENCES `document_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=338 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `applicant_documents` WRITE;
/*!40000 ALTER TABLE `applicant_documents` DISABLE KEYS */;
INSERT INTO `applicant_documents` VALUES
(1,1,1,'applicants/1/s2QZhaToJuhc.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(2,1,2,'applicants/1/pymz62xlXoRV.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(3,1,3,'applicants/1/nufUu7N5CWe6.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(4,1,4,'applicants/1/FgDW1qjM0eNE.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(5,1,5,'applicants/1/ggwsuDOsCLo7.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(6,1,6,'applicants/1/L2Fq16MlSGz5.png','sertifikat-prestasi.png','valid',NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(7,2,1,'applicants/2/1knpjl7s07vn.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(8,2,2,'applicants/2/AKOrC4U39frG.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(9,2,3,'applicants/2/emqC1AOSi7p1.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(10,2,4,'applicants/2/lsmREqqgwImP.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(11,2,5,'applicants/2/s5vKEsE7RLem.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(12,2,6,'applicants/2/2xr2sbQNgkGO.png','sertifikat-prestasi.png','valid',NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(13,3,1,'applicants/3/xomi88QABn0i.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(14,3,2,'applicants/3/NVcufjpszfco.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(15,3,3,'applicants/3/KTIBO6WAKsqg.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(16,3,4,'applicants/3/jE9v6BJlfjpF.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(17,3,5,'applicants/3/SZ7JLBS0CVzg.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(18,3,7,'applicants/3/9bAsniEcKd6z.png','surat-keterangan-domisili.png','valid',NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(19,4,1,'applicants/4/OLv6ROaGl8s7.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(20,4,2,'applicants/4/XMUrXgpMjCXh.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(21,4,3,'applicants/4/4xQtknXK5dlh.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(22,4,4,'applicants/4/XQDJBypcsCBY.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:01','2026-11-11 09:01:01'),
(23,4,5,'applicants/4/7ggggKkgdyHk.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:01','2026-11-11 09:01:01'),
(24,4,6,'applicants/4/oW3NW15xGjRB.png','sertifikat-prestasi.png','valid',NULL,'2026-11-11 09:01:01','2026-11-11 09:01:01'),
(25,5,1,'applicants/5/W9JHJ8CZscqR.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:01','2026-11-11 09:01:01'),
(26,5,2,'applicants/5/MW6vlFIgwqaY.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:01','2026-11-11 09:01:01'),
(27,5,3,'applicants/5/b99j4CeAGwZA.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:01','2026-11-11 09:01:01'),
(28,5,4,'applicants/5/ILNssxsSy3Hl.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:01','2026-11-11 09:01:01'),
(29,5,5,'applicants/5/dzdM81lw4twr.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:01','2026-11-11 09:01:01'),
(30,6,1,'applicants/6/V4zjIcw0K4j6.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:01','2026-11-11 09:01:01'),
(31,6,2,'applicants/6/z2TybHHsVLLM.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:01','2026-11-11 09:01:01'),
(32,6,3,'applicants/6/AG56CcgdTOlt.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:01','2026-11-11 09:01:01'),
(33,6,4,'applicants/6/QMIUB6kPAUCX.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:01','2026-11-11 09:01:01'),
(34,6,5,'applicants/6/5gX6oWwT7Ux6.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:01','2026-11-11 09:01:01'),
(35,7,1,'applicants/7/OmbAduvvo8Bd.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(36,7,2,'applicants/7/IWAXDEAMaekN.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(37,7,3,'applicants/7/kwiBB1MJjvW3.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(38,7,4,'applicants/7/uzMegTMGI03d.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(39,7,5,'applicants/7/wziqvvBb0df1.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(40,7,6,'applicants/7/jFioJyWHWBrL.png','sertifikat-prestasi.png','valid',NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(41,8,1,'applicants/8/PjpE7EXr7zg8.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(42,8,2,'applicants/8/E15TsAAa2TS6.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(43,8,3,'applicants/8/36juDf8FrNvt.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(44,8,4,'applicants/8/DOIz9wxenj8k.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(45,8,5,'applicants/8/KcD2ByW1UWrz.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(46,8,8,'applicants/8/nZRh7QRTCLxy.png','kartu-kip-kks-sktm.png','valid',NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(47,9,1,'applicants/9/wXVaoHsi3pV6.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(48,9,2,'applicants/9/saugRJdYNEEG.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(49,9,3,'applicants/9/HQPhjIuqeLnf.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(50,9,4,'applicants/9/BVhvtFoVb7cF.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(51,9,5,'applicants/9/68wNFwUw8lUR.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(52,10,1,'applicants/10/V681sks07SNx.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(53,10,2,'applicants/10/iz8FoWR1jCl3.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(54,10,3,'applicants/10/HoJU0NcNGUeh.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(55,10,4,'applicants/10/bgDjVzmgLXaD.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(56,10,5,'applicants/10/kqwVkbib6DRN.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(57,10,6,'applicants/10/d5e7CUrWIOqy.png','sertifikat-prestasi.png','valid',NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(58,11,1,'applicants/11/GwNKT0MpS7ei.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(59,11,2,'applicants/11/sgAPThwJlOuq.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(60,11,3,'applicants/11/f3QDwLHhYsCW.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(61,11,4,'applicants/11/fgqGJNNCsBfs.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(62,11,5,'applicants/11/T5Ao9RmxwwTS.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(63,12,1,'applicants/12/YqIFfRm7jShG.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(64,12,2,'applicants/12/dXE0XtsZWFhK.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(65,12,3,'applicants/12/ZBaCf1OecJu4.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(66,12,4,'applicants/12/ak8gX25YOH71.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(67,12,5,'applicants/12/iRmh9KZA3v1d.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(68,12,8,'applicants/12/Z20tICPMAd4T.png','kartu-kip-kks-sktm.png','valid',NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(69,13,1,'applicants/13/Eoyoh8Mqe4Lp.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(70,13,2,'applicants/13/nHeg769SXZBL.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(71,13,3,'applicants/13/wod8WKVyrrh8.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(72,13,4,'applicants/13/r3TXWO256G1E.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(73,13,5,'applicants/13/e3n3mknuVZT0.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(74,13,6,'applicants/13/ilgxItenE94y.png','sertifikat-prestasi.png','valid',NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(75,14,1,'applicants/14/bS5dbIziICQl.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(76,14,2,'applicants/14/LMAgm3d0f8cA.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(77,14,3,'applicants/14/s3rMtTVxJuJi.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(78,14,4,'applicants/14/nX1qyGTiwBLE.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(79,14,5,'applicants/14/EJ2B2w6K7JT2.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(80,15,1,'applicants/15/j6fYTgAuisVI.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(81,15,2,'applicants/15/KNDo8KOCgNBz.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(82,15,3,'applicants/15/eHyHG3el2hxz.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(83,15,4,'applicants/15/fR2NKnu8ysMq.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(84,15,5,'applicants/15/LHSlpeai7bTz.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(85,16,1,'applicants/16/bPWYE2QIhm2B.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(86,16,2,'applicants/16/3pT1e3VVVAvX.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(87,16,3,'applicants/16/wMMooSLXoV4n.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(88,16,4,'applicants/16/RuPVYxhUyf81.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(89,16,5,'applicants/16/GKcUa1HeRcyH.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(90,16,6,'applicants/16/eIbb3glhdWI9.png','sertifikat-prestasi.png','valid',NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(91,17,1,'applicants/17/MD8eX9gBzWSJ.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(92,17,2,'applicants/17/RO9ZakkDoamG.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(93,17,3,'applicants/17/cvUELy7VDXDl.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(94,17,4,'applicants/17/7SKp6h5x9HyJ.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(95,17,5,'applicants/17/5e5dH21cVeGA.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(96,17,7,'applicants/17/4Thb37BFNUDL.png','surat-keterangan-domisili.png','valid',NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(97,18,1,'applicants/18/lOFsVQNhVu0F.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(98,18,2,'applicants/18/DRzIoV3HHO0X.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(99,18,3,'applicants/18/ERyeSb72Lf3F.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(100,18,4,'applicants/18/EY1tLIwkpFjE.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(101,18,5,'applicants/18/hKbx1ByxinTo.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(102,19,1,'applicants/19/awXUoB7FVlgf.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(103,19,2,'applicants/19/X99FnRe4wbUZ.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(104,19,3,'applicants/19/JytjmFkFffuv.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(105,19,4,'applicants/19/xhPTVVNLfsgc.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(106,19,5,'applicants/19/Q6KvFkhC6Hqa.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(107,19,6,'applicants/19/NEV7HWqpit0j.png','sertifikat-prestasi.png','valid',NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(108,20,1,'applicants/20/O4bqq495clDL.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(109,20,2,'applicants/20/kS3s0tNHGmGP.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(110,20,3,'applicants/20/2SMbADAcq9d3.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(111,20,4,'applicants/20/KHlxCzCNMxoU.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(112,20,5,'applicants/20/O90jLB8znv8Y.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(113,21,1,'applicants/21/2bu8oOpfksQF.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(114,21,2,'applicants/21/Y2W0dEI8UkZU.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(115,21,3,'applicants/21/vnh8Uu560Kgi.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(116,21,4,'applicants/21/XhHlsG3sq3dM.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(117,21,5,'applicants/21/7XUGQXObOKcm.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(118,22,1,'applicants/22/LXtpLfxRdv9a.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(119,22,2,'applicants/22/Emk7ztI2VQmT.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(120,22,3,'applicants/22/dZhZLQg1Ebzf.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(121,22,4,'applicants/22/CyQiNQrmhTEj.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(122,22,5,'applicants/22/juBP8M0nCHfy.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(123,22,6,'applicants/22/4HtvhHKiWFtM.png','sertifikat-prestasi.png','valid',NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(124,23,1,'applicants/23/ApvijewSkLpG.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(125,23,2,'applicants/23/AkhIEMnmJ2dy.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(126,23,3,'applicants/23/mMTeSdqp6qYJ.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(127,23,4,'applicants/23/wAYUqTAT6yEK.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(128,23,5,'applicants/23/4pGWRdkyyd8T.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(129,24,1,'applicants/24/qbzDGA0dHRNh.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(130,24,2,'applicants/24/AtV27U77f8gb.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(131,24,3,'applicants/24/WDCD9OhWnm8M.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(132,24,4,'applicants/24/bo8UmOLk4bRX.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(133,24,5,'applicants/24/H1NxQm5MXPDm.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(134,25,1,'applicants/25/n3TrHBOy1jCL.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(135,25,2,'applicants/25/GcnHvCcU5Cls.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(136,25,3,'applicants/25/zsnBzU00gDmv.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(137,25,4,'applicants/25/xG4Fv2icz8Qo.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(138,25,5,'applicants/25/pSeEC50GHCsn.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(139,26,1,'applicants/26/UkpOr4OVFPC8.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(140,26,2,'applicants/26/Qox6Q7JtGOjl.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(141,26,3,'applicants/26/PdlzAY2DSYuf.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(142,26,4,'applicants/26/Q0EY6zk7rK3h.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(143,26,5,'applicants/26/55LQsuWxF2nP.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(144,27,1,'applicants/27/MVz5lqqjGFsu.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(145,27,2,'applicants/27/VOn4UHJYnI9h.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(146,27,3,'applicants/27/cgTtvv1JGldK.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(147,27,4,'applicants/27/MeHBqNhGQ7s6.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(148,27,5,'applicants/27/PrkAjTQiAife.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(149,27,6,'applicants/27/8YsxBO0aQS8S.png','sertifikat-prestasi.png','valid',NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(150,28,1,'applicants/28/9XNNQqGjR9J4.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(151,28,2,'applicants/28/85aHldzjzaXI.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(152,28,3,'applicants/28/tGdLwEn2FsH4.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(153,28,4,'applicants/28/NwCNELmBEHiD.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(154,28,5,'applicants/28/35aaBkjzcPDL.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(155,28,6,'applicants/28/U97peUYHYe4O.png','sertifikat-prestasi.png','valid',NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(156,29,1,'applicants/29/51J6VJPKhwQ7.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(157,29,2,'applicants/29/01nuDLiFUESP.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(158,29,3,'applicants/29/zjNvZeb3s2GT.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(159,29,4,'applicants/29/IKdfIcjdKOCw.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(160,29,5,'applicants/29/DbFIiYLst4Ps.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(161,29,8,'applicants/29/kTJ2rZw1xMXI.png','kartu-kip-kks-sktm.png','valid',NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(162,30,1,'applicants/30/bZnStCvmUTib.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(163,30,2,'applicants/30/PBc6NicL9fAK.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(164,30,3,'applicants/30/GzfdnwZGxWro.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(165,30,4,'applicants/30/TPFVqsi2Y7iQ.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:10','2026-11-11 09:01:10'),
(166,30,5,'applicants/30/pJOCqqTC8FhK.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:10','2026-11-11 09:01:10'),
(167,30,6,'applicants/30/2vx9kQBY5CaD.png','sertifikat-prestasi.png','valid',NULL,'2026-11-11 09:01:10','2026-11-11 09:01:10'),
(168,31,1,'applicants/31/WleRQPxsW6N5.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:10','2026-11-11 09:01:10'),
(169,31,2,'applicants/31/KUVNdm3nXkC2.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:10','2026-11-11 09:01:10'),
(170,31,3,'applicants/31/VTPY8E3ab63t.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:10','2026-11-11 09:01:10'),
(171,31,4,'applicants/31/Uac64QbH7I82.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:10','2026-11-11 09:01:10'),
(172,31,5,'applicants/31/5F77XJBEVPe1.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:10','2026-11-11 09:01:10'),
(173,32,1,'applicants/32/ufaJFgE4M32B.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:10','2026-11-11 09:01:10'),
(174,32,2,'applicants/32/tjYWUKACviGY.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:10','2026-11-11 09:01:10'),
(175,32,3,'applicants/32/9AnNPEXHwQFk.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:10','2026-11-11 09:01:10'),
(176,32,4,'applicants/32/wQbuF205bpFG.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:10','2026-11-11 09:01:10'),
(177,32,5,'applicants/32/dCKDfAjFmqUD.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:10','2026-11-11 09:01:10'),
(178,33,1,'applicants/33/ExRTInIMrH8L.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(179,33,2,'applicants/33/gSNuqdLI18bZ.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(180,33,3,'applicants/33/855rBT8lpkTa.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(181,33,4,'applicants/33/sjxpUU89xLI1.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(182,33,5,'applicants/33/4n3s8ebw8p4J.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(183,34,1,'applicants/34/D7bSG2qiorUr.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(184,34,2,'applicants/34/CjLEqIncchxs.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(185,34,3,'applicants/34/C7pJbfgiEB00.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(186,34,4,'applicants/34/qHrpLJDgsxZn.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(187,34,5,'applicants/34/FmyPt1jOcVII.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(188,35,1,'applicants/35/Wsk5KVqzsd1C.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(189,35,2,'applicants/35/g9q1iw7O5nBh.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(190,35,3,'applicants/35/5yFCseohzYQB.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(191,35,4,'applicants/35/CfWN7IkueUW2.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(192,35,5,'applicants/35/aJ9gcJUqoA8c.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(193,36,1,'applicants/36/HeakZDqPOFjZ.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(194,36,2,'applicants/36/WEDFgRY8C2zF.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(195,36,3,'applicants/36/Vz9fZ2rlJhtU.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(196,36,4,'applicants/36/KkBxTu6Z5AWA.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(197,36,5,'applicants/36/Nzyqk4Rb9djW.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(198,37,1,'applicants/37/eIN38iLGxQP4.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(199,37,2,'applicants/37/yPVmh6HsxZZH.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(200,37,3,'applicants/37/nS38in8ws8Y2.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(201,37,4,'applicants/37/TZGj4FAQt2K4.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(202,37,5,'applicants/37/zmBLUtfrjP5F.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(203,38,1,'applicants/38/DGL9W0tXblKE.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(204,38,2,'applicants/38/ZgAucI0OD0Wj.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(205,38,3,'applicants/38/Bjm9IWW9zvFA.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(206,38,4,'applicants/38/YMLZDZqwJSiv.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(207,38,5,'applicants/38/wft1uaaLJrm0.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(208,38,7,'applicants/38/fP90XqSvWMVN.png','surat-keterangan-domisili.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(209,39,1,'applicants/39/sonOxC0P3G4X.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(210,39,2,'applicants/39/apg6BFM0ii9M.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(211,39,3,'applicants/39/XmqDRfyG69dz.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(212,39,4,'applicants/39/vCMwJyd0KVoR.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(213,39,5,'applicants/39/C7ZnZIE3Ab1J.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(214,40,1,'applicants/40/u1KrTzVFqDMj.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(215,40,2,'applicants/40/UnGT958cSM0z.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(216,40,3,'applicants/40/Km8EZ3bAqSfW.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(217,40,4,'applicants/40/34Rb6FbFqFbY.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(218,40,5,'applicants/40/Fut5OKKpsUXz.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(219,41,1,'applicants/41/ZhcakUloGd2T.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(220,41,2,'applicants/41/S3ijCB8NImD7.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(221,41,3,'applicants/41/ROhD98u8U34e.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(222,41,4,'applicants/41/gOVfQmTZAKvo.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(223,41,5,'applicants/41/UIKoxS54OcJD.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(224,42,1,'applicants/42/AmGxnZhwrpmh.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(225,42,2,'applicants/42/EAabufXC9Wo5.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(226,42,3,'applicants/42/mu5vCKPzWTeh.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(227,42,4,'applicants/42/740I0pd4oDYF.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(228,42,5,'applicants/42/oMmcH0uWyXTi.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(229,43,1,'applicants/43/Tdbhjpc147QD.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(230,43,2,'applicants/43/iBC2Vemr7dug.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(231,43,3,'applicants/43/0o7Ns4SJlt7z.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(232,43,4,'applicants/43/osdyEskWICL9.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(233,43,5,'applicants/43/vf11uCBvvXhE.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(234,44,1,'applicants/44/Pnv0lDL4YQMj.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(235,44,2,'applicants/44/FYj0maa3Bqur.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(236,44,3,'applicants/44/CXduMOq4E0Cl.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(237,44,4,'applicants/44/pmBbfAEjTgWz.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(238,44,5,'applicants/44/XPapI9xg3epk.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(239,44,6,'applicants/44/iuGQjn1s1zBT.png','sertifikat-prestasi.png','valid',NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(240,45,1,'applicants/45/cWyEkp9C6ELQ.png','kartu-keluarga-kk.png','pending',NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(241,45,2,'applicants/45/lfRxD6JU0E3Y.png','akta-kelahiran.png','pending',NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(242,45,3,'applicants/45/s9n95bMA15D7.png','ijazah-surat-keterangan-lulus.png','pending',NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(243,45,4,'applicants/45/nQiDygdAgaTK.png','rapor-semester-1-5.png','pending',NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(244,45,5,'applicants/45/CfreKo2ObcDF.png','pas-foto-34.png','pending',NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(245,46,1,'applicants/46/RxvB8XWZElT0.png','kartu-keluarga-kk.png','pending',NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(246,46,2,'applicants/46/i5Fi7XGskpxr.png','akta-kelahiran.png','pending',NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(247,46,3,'applicants/46/8DgZCfxQxzW5.png','ijazah-surat-keterangan-lulus.png','pending',NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(248,46,4,'applicants/46/9DO1ycP9Dpz0.png','rapor-semester-1-5.png','pending',NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(249,46,5,'applicants/46/CVhBUPvG6DsW.png','pas-foto-34.png','pending',NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(250,46,8,'applicants/46/yCKYifp3SIej.png','kartu-kip-kks-sktm.png','pending',NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(251,47,1,'applicants/47/7dsSOQExDJXL.png','kartu-keluarga-kk.png','pending',NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(252,47,2,'applicants/47/rpNE10EahXt8.png','akta-kelahiran.png','pending',NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(253,47,3,'applicants/47/WHCtGgMH26D6.png','ijazah-surat-keterangan-lulus.png','pending',NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(254,47,4,'applicants/47/wlXAOZtpb8Fz.png','rapor-semester-1-5.png','pending',NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(255,47,5,'applicants/47/Qs7itGXtoQfz.png','pas-foto-34.png','pending',NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(256,47,8,'applicants/47/lL8NKEmuNFYl.png','kartu-kip-kks-sktm.png','pending',NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(257,48,1,'applicants/48/iGWRPlnt53Om.png','kartu-keluarga-kk.png','pending',NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(258,48,2,'applicants/48/DyVpvM3QRev4.png','akta-kelahiran.png','pending',NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(259,48,3,'applicants/48/HPSz9bfmsUl9.png','ijazah-surat-keterangan-lulus.png','pending',NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(260,48,4,'applicants/48/aeNOJg8LCSNH.png','rapor-semester-1-5.png','pending',NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(261,48,5,'applicants/48/hlKIYu2lE0F5.png','pas-foto-34.png','pending',NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(262,49,1,'applicants/49/aBxTzXwaYRGD.png','kartu-keluarga-kk.png','pending',NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(263,49,2,'applicants/49/1hpgtsnYdIO6.png','akta-kelahiran.png','pending',NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(264,49,3,'applicants/49/m0oLz64zdFpd.png','ijazah-surat-keterangan-lulus.png','pending',NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(265,49,4,'applicants/49/b8b50uEHOcnf.png','rapor-semester-1-5.png','pending',NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(266,49,5,'applicants/49/0VxvDJhssszk.png','pas-foto-34.png','pending',NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(267,50,1,'applicants/50/E5NAL3DVrEQJ.png','kartu-keluarga-kk.png','pending',NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(268,50,2,'applicants/50/StJgJEPw0vT3.png','akta-kelahiran.png','pending',NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(269,50,3,'applicants/50/pezpz513czJx.png','ijazah-surat-keterangan-lulus.png','pending',NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(270,50,4,'applicants/50/r1IJt6tmk4Da.png','rapor-semester-1-5.png','pending',NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(271,50,5,'applicants/50/Kf7NyoBdUisB.png','pas-foto-34.png','pending',NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(272,51,1,'applicants/51/EGFzQ8NtXOnb.png','kartu-keluarga-kk.png','pending',NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(273,51,2,'applicants/51/1MGS0KAL9sYF.png','akta-kelahiran.png','pending',NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(274,51,3,'applicants/51/dyv40ztOdWw4.png','ijazah-surat-keterangan-lulus.png','pending',NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(275,51,4,'applicants/51/UBmv7H5Yz0VE.png','rapor-semester-1-5.png','pending',NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(276,51,5,'applicants/51/E8ZHTLB3GLJt.png','pas-foto-34.png','pending',NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(277,52,1,'applicants/52/yeFzJdxDv7c9.png','kartu-keluarga-kk.png','pending',NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(278,52,2,'applicants/52/dMvFrufreYv8.png','akta-kelahiran.png','pending',NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(279,52,3,'applicants/52/9aPPG4aP6Jt4.png','ijazah-surat-keterangan-lulus.png','pending',NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(280,52,4,'applicants/52/y6nPwemsbfxR.png','rapor-semester-1-5.png','pending',NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(281,52,5,'applicants/52/FFdtneoGzS4e.png','pas-foto-34.png','pending',NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(282,53,1,'applicants/53/dNG9yMGGpDKE.png','kartu-keluarga-kk.png','pending',NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(283,53,2,'applicants/53/IrjHbLA4VsOL.png','akta-kelahiran.png','pending',NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(284,53,3,'applicants/53/oTwNdUpBsX6O.png','ijazah-surat-keterangan-lulus.png','pending',NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(285,53,4,'applicants/53/HQRXDh0QOcMq.png','rapor-semester-1-5.png','pending',NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(286,53,5,'applicants/53/asWABnq6lAax.png','pas-foto-34.png','pending',NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(287,53,7,'applicants/53/ejk0YBj60hAu.png','surat-keterangan-domisili.png','pending',NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(288,54,1,'applicants/54/rvfmfclfAOEU.png','kartu-keluarga-kk.png','pending',NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(289,54,2,'applicants/54/s4ahxVlZpU7P.png','akta-kelahiran.png','pending',NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(290,54,3,'applicants/54/QtS7WLB8faNk.png','ijazah-surat-keterangan-lulus.png','pending',NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(291,54,4,'applicants/54/rZ8xQrdkKfGE.png','rapor-semester-1-5.png','pending',NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(292,54,5,'applicants/54/WGPVQ37xjDWU.png','pas-foto-34.png','pending',NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(293,54,8,'applicants/54/rj9SNwmRgIfI.png','kartu-kip-kks-sktm.png','pending',NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(294,55,1,'applicants/55/Qf1Rc9HYmhZc.png','kartu-keluarga-kk.png','pending',NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(295,55,2,'applicants/55/AAm1FsCXQwvl.png','akta-kelahiran.png','pending',NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(296,55,3,'applicants/55/t8th4ApLWogv.png','ijazah-surat-keterangan-lulus.png','pending',NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(297,55,4,'applicants/55/IEW9FjGEhES5.png','rapor-semester-1-5.png','pending',NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(298,55,5,'applicants/55/5J01Tf1qVf1z.png','pas-foto-34.png','pending',NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(299,55,8,'applicants/55/k4tE6WJYi8C4.png','kartu-kip-kks-sktm.png','pending',NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(300,56,1,'applicants/56/5Atfs0PqlBnw.png','kartu-keluarga-kk.png','pending',NULL,'2026-11-11 09:01:18','2026-11-11 09:01:18'),
(301,56,2,'applicants/56/yD6rT3v3A8ba.png','akta-kelahiran.png','pending',NULL,'2026-11-11 09:01:18','2026-11-11 09:01:18'),
(302,56,3,'applicants/56/T06AK7u9HVEC.png','ijazah-surat-keterangan-lulus.png','pending',NULL,'2026-11-11 09:01:18','2026-11-11 09:01:18'),
(303,56,4,'applicants/56/p7N3LjjvvGZx.png','rapor-semester-1-5.png','pending',NULL,'2026-11-11 09:01:18','2026-11-11 09:01:18'),
(304,56,5,'applicants/56/cXAH7UmXHPAZ.png','pas-foto-34.png','pending',NULL,'2026-11-11 09:01:18','2026-11-11 09:01:18'),
(305,57,1,'applicants/57/9oyrhQkbAH7W.png','kartu-keluarga-kk.png','invalid','Foto buram','2026-11-11 09:01:18','2026-11-11 09:01:18'),
(306,57,2,'applicants/57/f7diUOjwrjZ9.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(307,57,3,'applicants/57/NMyfKWEHIRJ2.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(308,57,4,'applicants/57/dApgFMNKaMBX.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(309,57,5,'applicants/57/yr9IXlrPvaCb.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(310,58,1,'applicants/58/bitsA49JgseT.png','kartu-keluarga-kk.png','invalid','Foto buram','2026-11-11 09:01:19','2026-11-11 09:01:19'),
(311,58,2,'applicants/58/eTW2VsFHq17n.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(312,58,3,'applicants/58/ToGPPGZTyQ3i.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(313,58,4,'applicants/58/DGdWXHa3nbQP.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(314,58,5,'applicants/58/1cJP6T3f7qfM.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(315,58,7,'applicants/58/VBliU7z1Mtsz.png','surat-keterangan-domisili.png','valid',NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(316,59,1,'applicants/59/LJDMj0B3XSBO.png','kartu-keluarga-kk.png','invalid','Foto buram','2026-11-11 09:01:19','2026-11-11 09:01:19'),
(317,59,2,'applicants/59/m51YMDsIKMWF.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(318,59,3,'applicants/59/dt1JkISEm7Ol.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(319,59,4,'applicants/59/e9yTF4YvIUeZ.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(320,59,5,'applicants/59/QawSKSZZjTo7.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(321,59,8,'applicants/59/xoytHFTjChD7.png','kartu-kip-kks-sktm.png','valid',NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(322,60,1,'applicants/60/4X2v20oiA3Gp.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:20','2026-11-11 09:01:20'),
(323,60,2,'applicants/60/1MUTXaAs90Ud.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:20','2026-11-11 09:01:20'),
(324,60,3,'applicants/60/pJPSYaEZQTog.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:20','2026-11-11 09:01:20'),
(325,60,4,'applicants/60/d7dMz0dnBZq2.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:20','2026-11-11 09:01:20'),
(326,60,5,'applicants/60/xVfJbEDr6XV6.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:20','2026-11-11 09:01:20'),
(327,61,1,'applicants/61/YQ7ab9cVRVCq.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:20','2026-11-11 09:01:20'),
(328,61,2,'applicants/61/7uY39NUoHtq1.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:20','2026-11-11 09:01:20'),
(329,61,3,'applicants/61/qnwFo2rHvOok.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:20','2026-11-11 09:01:20'),
(330,61,4,'applicants/61/soDdsZkdjnx7.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:20','2026-11-11 09:01:20'),
(331,61,5,'applicants/61/GDNtkNvrKq4q.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:20','2026-11-11 09:01:20'),
(332,68,1,'applicants/68/joEjX0pWwUwT.png','kartu-keluarga-kk.png','valid',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(333,68,2,'applicants/68/zCL9l6iWaJzM.png','akta-kelahiran.png','valid',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(334,68,3,'applicants/68/mRQ7LiFBKxT7.png','ijazah-surat-keterangan-lulus.png','valid',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(335,68,4,'applicants/68/dkhsrZENmCrs.png','rapor-semester-1-5.png','valid',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(336,68,5,'applicants/68/kEhWi7GOKbot.png','pas-foto-34.png','valid',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(337,68,6,'applicants/68/bN0qqYcSAPwB.png','sertifikat-prestasi.png','valid',NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22');
/*!40000 ALTER TABLE `applicant_documents` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `applicant_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `applicant_histories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `applicant_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `applicant_histories_applicant_id_foreign` (`applicant_id`),
  KEY `applicant_histories_user_id_foreign` (`user_id`),
  CONSTRAINT `applicant_histories_applicant_id_foreign` FOREIGN KEY (`applicant_id`) REFERENCES `applicants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `applicant_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=160 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `applicant_histories` WRITE;
/*!40000 ALTER TABLE `applicant_histories` DISABLE KEYS */;
INSERT INTO `applicant_histories` VALUES
(1,1,9,'submitted','Pendaftaran dikirim',NULL,'2026-09-29 00:04:00','2026-09-29 00:04:00'),
(2,1,4,'verified','Berkas terverifikasi',NULL,'2026-10-01 00:04:00','2026-10-01 00:04:00'),
(3,2,10,'submitted','Pendaftaran dikirim',NULL,'2026-09-28 02:19:00','2026-09-28 02:19:00'),
(4,2,4,'verified','Berkas terverifikasi',NULL,'2026-09-30 02:19:00','2026-09-30 02:19:00'),
(5,3,11,'submitted','Pendaftaran dikirim',NULL,'2026-09-12 01:21:00','2026-09-12 01:21:00'),
(6,3,4,'verified','Berkas terverifikasi',NULL,'2026-09-14 01:21:00','2026-09-14 01:21:00'),
(7,4,12,'submitted','Pendaftaran dikirim',NULL,'2026-09-12 11:24:00','2026-09-12 11:24:00'),
(8,4,4,'verified','Berkas terverifikasi',NULL,'2026-09-14 11:24:00','2026-09-14 11:24:00'),
(9,5,13,'submitted','Pendaftaran dikirim',NULL,'2026-09-27 11:16:00','2026-09-27 11:16:00'),
(10,5,4,'verified','Berkas terverifikasi',NULL,'2026-09-29 11:16:00','2026-09-29 11:16:00'),
(11,6,14,'submitted','Pendaftaran dikirim',NULL,'2026-09-12 10:36:00','2026-09-12 10:36:00'),
(12,6,4,'verified','Berkas terverifikasi',NULL,'2026-09-14 10:36:00','2026-09-14 10:36:00'),
(13,7,15,'submitted','Pendaftaran dikirim',NULL,'2026-09-24 09:22:00','2026-09-24 09:22:00'),
(14,7,4,'verified','Berkas terverifikasi',NULL,'2026-09-26 09:22:00','2026-09-26 09:22:00'),
(15,8,16,'submitted','Pendaftaran dikirim',NULL,'2026-09-13 10:29:00','2026-09-13 10:29:00'),
(16,8,4,'verified','Berkas terverifikasi',NULL,'2026-09-15 10:29:00','2026-09-15 10:29:00'),
(17,9,17,'submitted','Pendaftaran dikirim',NULL,'2026-09-18 01:51:00','2026-09-18 01:51:00'),
(18,9,4,'verified','Berkas terverifikasi',NULL,'2026-09-20 01:51:00','2026-09-20 01:51:00'),
(19,10,18,'submitted','Pendaftaran dikirim',NULL,'2026-10-01 08:46:00','2026-10-01 08:46:00'),
(20,10,4,'verified','Berkas terverifikasi',NULL,'2026-10-03 08:46:00','2026-10-03 08:46:00'),
(21,11,19,'submitted','Pendaftaran dikirim',NULL,'2026-09-18 08:28:00','2026-09-18 08:28:00'),
(22,11,4,'verified','Berkas terverifikasi',NULL,'2026-09-20 08:28:00','2026-09-20 08:28:00'),
(23,12,20,'submitted','Pendaftaran dikirim',NULL,'2026-10-04 13:02:00','2026-10-04 13:02:00'),
(24,12,4,'verified','Berkas terverifikasi',NULL,'2026-10-06 13:02:00','2026-10-06 13:02:00'),
(25,13,21,'submitted','Pendaftaran dikirim',NULL,'2026-09-25 13:50:00','2026-09-25 13:50:00'),
(26,13,4,'verified','Berkas terverifikasi',NULL,'2026-09-27 13:50:00','2026-09-27 13:50:00'),
(27,14,22,'submitted','Pendaftaran dikirim',NULL,'2026-09-12 11:42:00','2026-09-12 11:42:00'),
(28,14,4,'verified','Berkas terverifikasi',NULL,'2026-09-14 11:42:00','2026-09-14 11:42:00'),
(29,15,23,'submitted','Pendaftaran dikirim',NULL,'2026-09-26 02:04:00','2026-09-26 02:04:00'),
(30,15,4,'verified','Berkas terverifikasi',NULL,'2026-09-28 02:04:00','2026-09-28 02:04:00'),
(31,16,24,'submitted','Pendaftaran dikirim',NULL,'2026-09-30 03:48:00','2026-09-30 03:48:00'),
(32,16,4,'verified','Berkas terverifikasi',NULL,'2026-10-02 03:48:00','2026-10-02 03:48:00'),
(33,17,25,'submitted','Pendaftaran dikirim',NULL,'2026-09-26 10:31:00','2026-09-26 10:31:00'),
(34,17,4,'verified','Berkas terverifikasi',NULL,'2026-09-28 10:31:00','2026-09-28 10:31:00'),
(35,18,26,'submitted','Pendaftaran dikirim',NULL,'2026-09-13 07:24:00','2026-09-13 07:24:00'),
(36,18,4,'verified','Berkas terverifikasi',NULL,'2026-09-15 07:24:00','2026-09-15 07:24:00'),
(37,19,27,'submitted','Pendaftaran dikirim',NULL,'2026-09-12 08:02:00','2026-09-12 08:02:00'),
(38,19,4,'verified','Berkas terverifikasi',NULL,'2026-09-14 08:02:00','2026-09-14 08:02:00'),
(39,20,28,'submitted','Pendaftaran dikirim',NULL,'2026-09-26 00:58:00','2026-09-26 00:58:00'),
(40,20,4,'verified','Berkas terverifikasi',NULL,'2026-09-28 00:58:00','2026-09-28 00:58:00'),
(41,21,29,'submitted','Pendaftaran dikirim',NULL,'2026-09-24 09:28:00','2026-09-24 09:28:00'),
(42,21,4,'verified','Berkas terverifikasi',NULL,'2026-09-26 09:28:00','2026-09-26 09:28:00'),
(43,22,30,'submitted','Pendaftaran dikirim',NULL,'2026-09-17 09:04:00','2026-09-17 09:04:00'),
(44,22,4,'verified','Berkas terverifikasi',NULL,'2026-09-19 09:04:00','2026-09-19 09:04:00'),
(45,23,31,'submitted','Pendaftaran dikirim',NULL,'2026-11-05 02:20:00','2026-11-05 02:20:00'),
(46,23,4,'verified','Berkas terverifikasi',NULL,'2026-11-07 02:20:00','2026-11-07 02:20:00'),
(47,24,32,'submitted','Pendaftaran dikirim',NULL,'2026-10-22 07:46:00','2026-10-22 07:46:00'),
(48,24,4,'verified','Berkas terverifikasi',NULL,'2026-10-24 07:46:00','2026-10-24 07:46:00'),
(49,25,33,'submitted','Pendaftaran dikirim',NULL,'2026-11-07 13:59:00','2026-11-07 13:59:00'),
(50,25,4,'verified','Berkas terverifikasi',NULL,'2026-11-09 13:59:00','2026-11-09 13:59:00'),
(51,26,34,'submitted','Pendaftaran dikirim',NULL,'2026-11-08 03:17:00','2026-11-08 03:17:00'),
(52,26,4,'verified','Berkas terverifikasi',NULL,'2026-11-10 03:17:00','2026-11-10 03:17:00'),
(53,27,35,'submitted','Pendaftaran dikirim',NULL,'2026-10-30 05:31:00','2026-10-30 05:31:00'),
(54,27,4,'verified','Berkas terverifikasi',NULL,'2026-11-01 05:31:00','2026-11-01 05:31:00'),
(55,28,36,'submitted','Pendaftaran dikirim',NULL,'2026-11-06 06:57:00','2026-11-06 06:57:00'),
(56,28,4,'verified','Berkas terverifikasi',NULL,'2026-11-08 06:57:00','2026-11-08 06:57:00'),
(57,29,37,'submitted','Pendaftaran dikirim',NULL,'2026-10-26 09:57:00','2026-10-26 09:57:00'),
(58,29,4,'verified','Berkas terverifikasi',NULL,'2026-10-28 09:57:00','2026-10-28 09:57:00'),
(59,30,38,'submitted','Pendaftaran dikirim',NULL,'2026-10-25 07:00:00','2026-10-25 07:00:00'),
(60,30,4,'verified','Berkas terverifikasi',NULL,'2026-10-27 07:00:00','2026-10-27 07:00:00'),
(61,31,39,'submitted','Pendaftaran dikirim',NULL,'2026-10-30 02:17:00','2026-10-30 02:17:00'),
(62,31,4,'verified','Berkas terverifikasi',NULL,'2026-11-01 02:17:00','2026-11-01 02:17:00'),
(63,32,40,'submitted','Pendaftaran dikirim',NULL,'2026-10-28 05:16:00','2026-10-28 05:16:00'),
(64,32,4,'verified','Berkas terverifikasi',NULL,'2026-10-30 05:16:00','2026-10-30 05:16:00'),
(65,33,41,'submitted','Pendaftaran dikirim',NULL,'2026-10-31 12:07:00','2026-10-31 12:07:00'),
(66,33,4,'verified','Berkas terverifikasi',NULL,'2026-11-02 12:07:00','2026-11-02 12:07:00'),
(67,34,42,'submitted','Pendaftaran dikirim',NULL,'2026-11-04 11:42:00','2026-11-04 11:42:00'),
(68,34,4,'verified','Berkas terverifikasi',NULL,'2026-11-06 11:42:00','2026-11-06 11:42:00'),
(69,35,43,'submitted','Pendaftaran dikirim',NULL,'2026-11-03 05:45:00','2026-11-03 05:45:00'),
(70,35,4,'verified','Berkas terverifikasi',NULL,'2026-11-05 05:45:00','2026-11-05 05:45:00'),
(71,36,44,'submitted','Pendaftaran dikirim',NULL,'2026-10-28 05:04:00','2026-10-28 05:04:00'),
(72,36,4,'verified','Berkas terverifikasi',NULL,'2026-10-30 05:04:00','2026-10-30 05:04:00'),
(73,37,45,'submitted','Pendaftaran dikirim',NULL,'2026-10-24 11:25:00','2026-10-24 11:25:00'),
(74,37,4,'verified','Berkas terverifikasi',NULL,'2026-10-26 11:25:00','2026-10-26 11:25:00'),
(75,38,46,'submitted','Pendaftaran dikirim',NULL,'2026-10-21 04:08:00','2026-10-21 04:08:00'),
(76,38,4,'verified','Berkas terverifikasi',NULL,'2026-10-23 04:08:00','2026-10-23 04:08:00'),
(77,39,47,'submitted','Pendaftaran dikirim',NULL,'2026-10-29 07:25:00','2026-10-29 07:25:00'),
(78,39,4,'verified','Berkas terverifikasi',NULL,'2026-10-31 07:25:00','2026-10-31 07:25:00'),
(79,40,48,'submitted','Pendaftaran dikirim',NULL,'2026-11-05 06:00:00','2026-11-05 06:00:00'),
(80,40,4,'verified','Berkas terverifikasi',NULL,'2026-11-07 06:00:00','2026-11-07 06:00:00'),
(81,41,49,'submitted','Pendaftaran dikirim',NULL,'2026-10-31 03:32:00','2026-10-31 03:32:00'),
(82,41,4,'verified','Berkas terverifikasi',NULL,'2026-11-02 03:32:00','2026-11-02 03:32:00'),
(83,42,50,'submitted','Pendaftaran dikirim',NULL,'2026-11-09 07:03:00','2026-11-09 07:03:00'),
(84,42,4,'verified','Berkas terverifikasi',NULL,'2026-11-11 07:03:00','2026-11-11 07:03:00'),
(85,43,51,'submitted','Pendaftaran dikirim',NULL,'2026-11-05 04:04:00','2026-11-05 04:04:00'),
(86,43,4,'verified','Berkas terverifikasi',NULL,'2026-11-07 04:04:00','2026-11-07 04:04:00'),
(87,44,52,'submitted','Pendaftaran dikirim',NULL,'2026-10-23 13:50:00','2026-10-23 13:50:00'),
(88,44,4,'verified','Berkas terverifikasi',NULL,'2026-10-25 13:50:00','2026-10-25 13:50:00'),
(89,45,53,'submitted','Pendaftaran dikirim',NULL,'2026-10-21 05:32:00','2026-10-21 05:32:00'),
(90,46,54,'submitted','Pendaftaran dikirim',NULL,'2026-10-25 06:55:00','2026-10-25 06:55:00'),
(91,47,55,'submitted','Pendaftaran dikirim',NULL,'2026-11-08 11:50:00','2026-11-08 11:50:00'),
(92,48,56,'submitted','Pendaftaran dikirim',NULL,'2026-10-26 06:07:00','2026-10-26 06:07:00'),
(93,49,57,'submitted','Pendaftaran dikirim',NULL,'2026-11-10 02:53:00','2026-11-10 02:53:00'),
(94,50,58,'submitted','Pendaftaran dikirim',NULL,'2026-10-25 11:54:00','2026-10-25 11:54:00'),
(95,51,59,'submitted','Pendaftaran dikirim',NULL,'2026-11-09 03:33:00','2026-11-09 03:33:00'),
(96,52,60,'submitted','Pendaftaran dikirim',NULL,'2026-10-29 05:04:00','2026-10-29 05:04:00'),
(97,53,61,'submitted','Pendaftaran dikirim',NULL,'2026-10-25 12:03:00','2026-10-25 12:03:00'),
(98,54,62,'submitted','Pendaftaran dikirim',NULL,'2026-11-02 10:28:00','2026-11-02 10:28:00'),
(99,55,63,'submitted','Pendaftaran dikirim',NULL,'2026-11-05 05:46:00','2026-11-05 05:46:00'),
(100,56,64,'submitted','Pendaftaran dikirim',NULL,'2026-10-21 00:43:00','2026-10-21 00:43:00'),
(101,57,65,'submitted','Pendaftaran dikirim',NULL,'2026-10-25 06:29:00','2026-10-25 06:29:00'),
(102,57,4,'revision','Perlu perbaikan berkas','Foto Kartu Keluarga buram dan tidak terbaca. Mohon unggah ulang dengan pencahayaan yang baik.','2026-11-10 09:01:18','2026-11-10 09:01:18'),
(103,58,66,'submitted','Pendaftaran dikirim',NULL,'2026-10-30 13:27:00','2026-10-30 13:27:00'),
(104,58,4,'revision','Perlu perbaikan berkas','Foto Kartu Keluarga buram dan tidak terbaca. Mohon unggah ulang dengan pencahayaan yang baik.','2026-11-10 09:01:19','2026-11-10 09:01:19'),
(105,59,67,'submitted','Pendaftaran dikirim',NULL,'2026-11-02 12:04:00','2026-11-02 12:04:00'),
(106,59,4,'revision','Perlu perbaikan berkas','Foto Kartu Keluarga buram dan tidak terbaca. Mohon unggah ulang dengan pencahayaan yang baik.','2026-11-10 09:01:19','2026-11-10 09:01:19'),
(107,60,68,'submitted','Pendaftaran dikirim',NULL,'2026-10-25 04:07:00','2026-10-25 04:07:00'),
(108,60,4,'rejected','Pendaftaran ditolak','Dokumen ijazah tidak sesuai dengan data pada formulir.','2026-11-09 09:01:20','2026-11-09 09:01:20'),
(109,61,69,'submitted','Pendaftaran dikirim',NULL,'2026-10-29 07:49:00','2026-10-29 07:49:00'),
(110,61,4,'rejected','Pendaftaran ditolak','Dokumen ijazah tidak sesuai dengan data pada formulir.','2026-11-09 09:01:20','2026-11-09 09:01:20'),
(111,68,76,'submitted','Pendaftaran dikirim',NULL,'2026-09-15 05:54:00','2026-09-15 05:54:00'),
(112,68,4,'verified','Berkas terverifikasi',NULL,'2026-09-17 05:54:00','2026-09-17 05:54:00'),
(113,1,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 2','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(114,2,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 3','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(115,3,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 1','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(116,4,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 1','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(117,5,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 1','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(118,6,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 4','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(119,7,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 1','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(120,8,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 1','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(121,9,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 2','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(122,10,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 4','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(123,11,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 3','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(124,12,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 2','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(125,13,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 2','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(126,14,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 1','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(127,15,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 1','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(128,16,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 3','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(129,17,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 4','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(130,18,1,'waitlist','Hasil seleksi otomatis: Cadangan','Peringkat 3','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(131,19,1,'waitlist','Hasil seleksi otomatis: Cadangan','Peringkat 6','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(132,20,1,'waitlist','Hasil seleksi otomatis: Cadangan','Peringkat 2','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(133,21,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 1','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(134,22,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 2','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(135,23,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 3','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(136,24,1,'accepted','Hasil seleksi otomatis: Diterima (pilihan kedua)','Peringkat 2','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(137,25,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 3','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(138,26,1,'declined','Hasil seleksi otomatis: Tidak Diterima','Peringkat 4','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(139,27,1,'waitlist','Hasil seleksi otomatis: Cadangan','Peringkat 4','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(140,28,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 1','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(141,29,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 1','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(142,30,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 5','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(143,31,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 2','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(144,32,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 2','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(145,33,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 1','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(146,34,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 4','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(147,35,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 1','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(148,36,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 1','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(149,37,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 4','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(150,38,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 3','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(151,39,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 2','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(152,40,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 3','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(153,41,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 1','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(154,42,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 2','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(155,43,1,'accepted','Hasil seleksi otomatis: Diterima','Peringkat 2','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(156,44,1,'waitlist','Hasil seleksi otomatis: Cadangan','Peringkat 7','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(157,68,1,'waitlist','Hasil seleksi otomatis: Cadangan','Peringkat 3','2026-11-11 09:01:22','2026-11-11 09:01:22'),
(158,68,1,'accepted','Keputusan manual: Diterima','Diterima (contoh)','2026-11-11 09:01:23','2026-11-11 09:01:23'),
(159,1,1,'enrolled','Daftar ulang selesai — NIS 20270001',NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23');
/*!40000 ALTER TABLE `applicant_histories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `applicants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `applicants` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `academic_year_id` bigint(20) unsigned NOT NULL,
  `batch_id` bigint(20) unsigned DEFAULT NULL,
  `registration_no` varchar(30) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `track_id` bigint(20) unsigned DEFAULT NULL,
  `major_id` bigint(20) unsigned DEFAULT NULL,
  `major2_id` bigint(20) unsigned DEFAULT NULL,
  `full_name` varchar(120) NOT NULL,
  `nisn` varchar(20) DEFAULT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `gender` varchar(1) DEFAULT NULL,
  `birth_place` varchar(80) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `religion` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `village` varchar(80) DEFAULT NULL,
  `district` varchar(80) DEFAULT NULL,
  `city` varchar(80) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `distance_km` decimal(6,2) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `school_origin` varchar(150) DEFAULT NULL,
  `school_npsn` varchar(20) DEFAULT NULL,
  `school_grad_year` smallint(5) unsigned DEFAULT NULL,
  `avg_score` decimal(5,2) DEFAULT NULL,
  `achievement_title` varchar(150) DEFAULT NULL,
  `achievement_level` varchar(20) NOT NULL DEFAULT 'none',
  `father_name` varchar(120) DEFAULT NULL,
  `father_job` varchar(80) DEFAULT NULL,
  `mother_name` varchar(120) DEFAULT NULL,
  `mother_job` varchar(80) DEFAULT NULL,
  `guardian_name` varchar(120) DEFAULT NULL,
  `parent_phone` varchar(30) DEFAULT NULL,
  `parent_income` varchar(30) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `test_score` decimal(5,2) DEFAULT NULL,
  `final_score` decimal(6,2) DEFAULT NULL,
  `rank` smallint(5) unsigned DEFAULT NULL,
  `verified_by` bigint(20) unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `verification_note` text DEFAULT NULL,
  `decision_note` text DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `decided_at` timestamp NULL DEFAULT NULL,
  `enrolled_at` timestamp NULL DEFAULT NULL,
  `student_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `applicants_registration_no_unique` (`registration_no`),
  KEY `applicants_user_id_foreign` (`user_id`),
  KEY `applicants_academic_year_id_foreign` (`academic_year_id`),
  KEY `applicants_batch_id_foreign` (`batch_id`),
  KEY `applicants_track_id_foreign` (`track_id`),
  KEY `applicants_major_id_foreign` (`major_id`),
  KEY `applicants_major2_id_foreign` (`major2_id`),
  KEY `applicants_verified_by_foreign` (`verified_by`),
  KEY `applicants_student_id_foreign` (`student_id`),
  KEY `applicants_full_name_index` (`full_name`),
  KEY `applicants_status_index` (`status`),
  CONSTRAINT `applicants_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE,
  CONSTRAINT `applicants_batch_id_foreign` FOREIGN KEY (`batch_id`) REFERENCES `ppdb_batches` (`id`) ON DELETE SET NULL,
  CONSTRAINT `applicants_major2_id_foreign` FOREIGN KEY (`major2_id`) REFERENCES `majors` (`id`) ON DELETE SET NULL,
  CONSTRAINT `applicants_major_id_foreign` FOREIGN KEY (`major_id`) REFERENCES `majors` (`id`) ON DELETE SET NULL,
  CONSTRAINT `applicants_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE SET NULL,
  CONSTRAINT `applicants_track_id_foreign` FOREIGN KEY (`track_id`) REFERENCES `ppdb_tracks` (`id`) ON DELETE SET NULL,
  CONSTRAINT `applicants_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `applicants_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=69 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `applicants` WRITE;
/*!40000 ALTER TABLE `applicants` DISABLE KEYS */;
INSERT INTO `applicants` VALUES
(1,9,3,1,'PPDB-2027-0001','enrolled',1,1,NULL,'Kevin Purnama','0069953102','3273323103896256','L','Kab. Mekar Sari','2011-05-05','Islam','Jl. Kenanga No. 28 RT 06/06','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',3.30,'083873778846','pendaftar7038c5J@contoh.test','SMP Negeri 1 Kota Cendekia','20194535',2027,93.78,'Juara Olimpiade Sains','provinsi','Muhammad Wijaya','Wiraswasta','Zahra Saputra','Ibu Rumah Tangga',NULL,'081248372435','> Rp 10 juta',NULL,NULL,101.78,2,4,'2026-10-01 00:04:00',NULL,NULL,'2026-09-29 00:04:00','2026-11-11 09:01:22','2026-11-11 09:01:23',207,'2026-11-11 09:00:59','2026-11-11 09:01:23'),
(2,10,3,1,'PPDB-2027-0002','accepted',1,2,NULL,'Wahyu Saputra','0084047218','3273154281670776','L','Kota Mandala','2011-08-08','Islam','Jl. Kenanga No. 27 RT 03/08','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',1.10,'083885347547','pendaftar5620f0T@contoh.test','SMP Islam Nurul Ilmi','20192522',2027,87.26,'Finalis Lomba Robotik','kabupaten','Muhammad Hidayat','Wiraswasta','Olivia Saputra','Ibu Rumah Tangga',NULL,'081238145571','Rp 1 - 3 juta',NULL,NULL,92.26,3,4,'2026-09-30 02:19:00',NULL,NULL,'2026-09-28 02:19:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:00','2026-11-11 09:01:22'),
(3,11,3,1,'PPDB-2027-0003','accepted',2,3,NULL,'Daffa Nugraha','0026994784','3273313380565944','L','Kota Cendekia','2011-08-19','Islam','Jl. Kenanga No. 62 RT 08/01','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',4.30,'083843916624','pendaftar4402Y5Y@contoh.test','MTs Al-Hikmah','20193493',2027,91.97,'Juara Olimpiade Sains','sekolah','Candra Maharani','Wiraswasta','Jasmine Nugraha','Ibu Rumah Tangga',NULL,'081281865472','Rp 1 - 3 juta',NULL,NULL,93.97,1,4,'2026-09-14 01:21:00',NULL,NULL,'2026-09-12 01:21:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:00','2026-11-11 09:01:22'),
(4,12,3,1,'PPDB-2027-0004','accepted',1,1,2,'Yasmin Santoso','0080179101','3273817641948164','P','Kota Cendekia','2011-07-03','Islam','Jl. Kenanga No. 71 RT 07/03','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',9.70,'083837866926','pendaftar61339kQ@contoh.test','SMP Islam Nurul Ilmi','20198566',2027,92.26,'Juara Olimpiade Sains','internasional','Muhammad Syahputra','Wiraswasta','Layla Ramadhan','Ibu Rumah Tangga',NULL,'081238552608','Rp 1 - 3 juta',NULL,NULL,104.26,1,4,'2026-09-14 11:24:00',NULL,NULL,'2026-09-12 11:24:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:00','2026-11-11 09:01:22'),
(5,13,3,1,'PPDB-2027-0005','accepted',4,3,2,'Zahra Hidayat','0037909439','3273903911448935','P','Kab. Mekar Sari','2011-10-08','Islam','Jl. Kenanga No. 58 RT 04/02','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',3.60,'083826594768','pendaftar3999xPT@contoh.test','SMP Negeri 3 Kota Cendekia','20197929',2027,90.21,NULL,'none','Joko Nugraha','Wiraswasta','Bunga Lestari','Ibu Rumah Tangga',NULL,'081299241777','< Rp 1 juta',NULL,NULL,90.21,1,4,'2026-09-29 11:16:00',NULL,NULL,'2026-09-27 11:16:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:01','2026-11-11 09:01:22'),
(6,14,3,1,'PPDB-2027-0006','accepted',5,3,NULL,'Aldi Saputra','0089167389','3273717001852043','L','Kota Mandala','2011-04-22','Islam','Jl. Kenanga No. 39 RT 07/06','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',10.20,'083832400789','pendaftar5896cX4@contoh.test','SMP Islam Nurul Ilmi','20196950',2027,73.21,NULL,'none','Budi Utami','Wiraswasta','Elsa Utami','Ibu Rumah Tangga',NULL,'081253049604','> Rp 10 juta',NULL,56.68,66.60,4,4,'2026-09-14 10:36:00',NULL,NULL,'2026-09-12 10:36:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:01','2026-11-11 09:01:22'),
(7,15,3,1,'PPDB-2027-0007','accepted',1,3,1,'Wulan Santoso','0044978556','3273356271355501','P','Kota Cendekia','2011-05-20','Islam','Jl. Kenanga No. 51 RT 07/09','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',11.70,'083895674172','pendaftar4637pho@contoh.test','SMP Islam Nurul Ilmi','20194250',2027,82.54,'Juara Futsal Antar Pelajar','internasional','Candra Anggraini','Wiraswasta','Olivia Nugraha','Ibu Rumah Tangga',NULL,'081277253442','< Rp 1 juta',NULL,NULL,94.54,1,4,'2026-09-26 09:22:00',NULL,NULL,'2026-09-24 09:22:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:02','2026-11-11 09:01:22'),
(8,16,3,1,'PPDB-2027-0008','accepted',3,2,3,'Dimas Saputra','0086849327','3273567826329357','L','Kab. Mekar Sari','2011-01-14','Islam','Jl. Kenanga No. 76 RT 08/04','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',7.10,'083874048365','pendaftar3139EMT@contoh.test','SMP Kartika Mandiri','20195899',2027,83.39,NULL,'none','Oky Utami','Wiraswasta','Yasmin Rahmawati','Ibu Rumah Tangga',NULL,'081232229887','Rp 1 - 3 juta',NULL,NULL,83.39,1,4,'2026-09-15 10:29:00',NULL,NULL,'2026-09-13 10:29:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:02','2026-11-11 09:01:22'),
(9,17,3,1,'PPDB-2027-0009','accepted',5,3,1,'Dimas Purnama','0085071943','3273565811586197','L','Kab. Mekar Sari','2010-11-18','Islam','Jl. Kenanga No. 70 RT 02/07','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',3.10,'083864771641','pendaftar8147kdb@contoh.test','SMP Kartika Mandiri','20194404',2027,79.34,NULL,'none','Budi Anggraini','Wiraswasta','Olivia Wijaya','Ibu Rumah Tangga',NULL,'081233578352','> Rp 10 juta',NULL,84.47,81.39,2,4,'2026-09-20 01:51:00',NULL,NULL,'2026-09-18 01:51:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:02','2026-11-11 09:01:22'),
(10,18,3,1,'PPDB-2027-0010','accepted',1,1,2,'Lukman Setiawan','0094341326','3273726274899242','L','Kab. Mekar Sari','2011-04-07','Islam','Jl. Kenanga No. 59 RT 08/02','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',7.10,'083880348341','pendaftar7169jdA@contoh.test','SMP Kartika Mandiri','20194131',2027,79.08,'Juara Futsal Antar Pelajar','internasional','Bagas Ramadhan','Wiraswasta','Indah Syahputra','Ibu Rumah Tangga',NULL,'081261585966','> Rp 10 juta',NULL,NULL,91.08,4,4,'2026-10-03 08:46:00',NULL,NULL,'2026-10-01 08:46:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:03','2026-11-11 09:01:22'),
(11,19,3,1,'PPDB-2027-0011','accepted',5,1,2,'Citra Santoso','0067299457','3273590272501504','P','Kab. Mekar Sari','2011-10-23','Islam','Jl. Kenanga No. 55 RT 08/09','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',1.40,'083897117518','pendaftar7520AJ2@contoh.test','SMP Islam Nurul Ilmi','20198161',2027,74.23,'Juara Olimpiade Sains','sekolah','Bagas Permata','Wiraswasta','Dewi Kurniawan','Ibu Rumah Tangga',NULL,'081215566687','Rp 5 - 10 juta',NULL,82.87,79.69,3,4,'2026-09-20 08:28:00',NULL,NULL,'2026-09-18 08:28:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:03','2026-11-11 09:01:22'),
(12,20,3,1,'PPDB-2027-0012','accepted',3,1,3,'Kirana Purnama','0036303883','3273639344262294','P','Kota Mandala','2010-12-06','Islam','Jl. Kenanga No. 17 RT 08/08','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',2.30,'083888933855','pendaftar5873bkY@contoh.test','SMP Harapan Bangsa','20198556',2027,77.72,NULL,'none','Joko Kurniawan','Wiraswasta','Aisyah Kurniawan','Ibu Rumah Tangga',NULL,'081262605910','Rp 1 - 3 juta',NULL,NULL,77.72,2,4,'2026-10-06 13:02:00',NULL,NULL,'2026-10-04 13:02:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:03','2026-11-11 09:01:22'),
(13,21,3,1,'PPDB-2027-0013','accepted',1,2,3,'Elsa Lestari','0067730094','3273530008791660','P','Kota Cendekia','2011-07-18','Islam','Jl. Kenanga No. 42 RT 08/05','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',5.10,'083892472678','pendaftar1475dh3@contoh.test','SMP Negeri 2 Mekar Jaya','20196519',2027,92.68,'Juara Cerdas Cermat','kecamatan','Oky Saputra','Wiraswasta','Nabila Hidayat','Ibu Rumah Tangga',NULL,'081283283273','Rp 1 - 3 juta',NULL,NULL,95.68,2,4,'2026-09-27 13:50:00',NULL,NULL,'2026-09-25 13:50:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:04','2026-11-11 09:01:22'),
(14,22,3,1,'PPDB-2027-0014','accepted',2,2,1,'Dimas Purnama','0074820585','3273718607458945','L','Kota Cendekia','2011-05-31','Islam','Jl. Kenanga No. 34 RT 09/09','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',1.70,'083895348238','pendaftar3929vpE@contoh.test','MTs Al-Hikmah','20192536',2027,94.02,'Finalis Lomba Robotik','sekolah','Budi Kusuma','Wiraswasta','Indah Nugraha','Ibu Rumah Tangga',NULL,'081256075978','> Rp 10 juta',NULL,NULL,96.02,1,4,'2026-09-14 11:42:00',NULL,NULL,'2026-09-12 11:42:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:04','2026-11-11 09:01:22'),
(15,23,3,1,'PPDB-2027-0015','accepted',5,3,1,'Ulfa Purnama','0095463432','3273438361370364','P','Kota Mandala','2011-06-18','Islam','Jl. Kenanga No. 10 RT 06/02','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',1.60,'083865481981','pendaftar59141RQ@contoh.test','SMP Negeri 1 Kota Cendekia','20199294',2027,90.48,NULL,'none','Hendra Ramadhan','Wiraswasta','Indah Saputra','Ibu Rumah Tangga',NULL,'081250162769','Rp 1 - 3 juta',NULL,87.19,89.16,1,4,'2026-09-28 02:04:00',NULL,NULL,'2026-09-26 02:04:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:04','2026-11-11 09:01:22'),
(16,24,3,1,'PPDB-2027-0016','accepted',1,1,2,'Lukman Syahputra','0054730787','3273350709230908','L','Kota Cendekia','2011-01-08','Islam','Jl. Kenanga No. 64 RT 08/01','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',8.60,'083813334841','pendaftar54471TU@contoh.test','MTs Al-Hikmah','20196215',2027,88.15,'Juara Lomba Pidato','internasional','Bagas Hidayat','Wiraswasta','Wulan Wijaya','Ibu Rumah Tangga',NULL,'081299017316','Rp 1 - 3 juta',NULL,NULL,100.15,3,4,'2026-10-02 03:48:00',NULL,NULL,'2026-09-30 03:48:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:05','2026-11-11 09:01:22'),
(17,25,3,1,'PPDB-2027-0017','accepted',2,1,NULL,'Irfan Permata','0073607899','3273891257386318','L','Kota Mandala','2011-05-20','Islam','Jl. Kenanga No. 63 RT 09/03','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',6.70,'083811301375','pendaftar8251Tij@contoh.test','MTs Al-Hikmah','20196878',2027,80.10,NULL,'none','Joko Aprilia','Wiraswasta','Citra Ramadhan','Ibu Rumah Tangga',NULL,'081281705184','Rp 5 - 10 juta',NULL,NULL,80.10,4,4,'2026-09-28 10:31:00',NULL,NULL,'2026-09-26 10:31:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:05','2026-11-11 09:01:22'),
(18,26,3,1,'PPDB-2027-0018','waitlist',4,3,NULL,'Yasmin Setiawan','0066309571','3273444860336425','P','Kab. Mekar Sari','2011-09-12','Islam','Jl. Kenanga No. 63 RT 08/09','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',7.90,'083836001283','pendaftar3845krh@contoh.test','SMP Negeri 1 Kota Cendekia','20192699',2027,82.59,'Juara Olimpiade Sains','sekolah','Gilang Maharani','Wiraswasta','Fitri Lestari','Ibu Rumah Tangga',NULL,'081243497110','Rp 3 - 5 juta',NULL,NULL,84.59,3,4,'2026-09-15 07:24:00',NULL,NULL,'2026-09-13 07:24:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:05','2026-11-11 09:01:22'),
(19,27,3,1,'PPDB-2027-0019','waitlist',1,1,NULL,'Gilang Purnama','0044243552','3273997058340606','L','Kota Mandala','2011-06-29','Islam','Jl. Kenanga No. 74 RT 02/03','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',3.90,'083885772291','pendaftar91383mH@contoh.test','SMP Negeri 1 Kota Cendekia','20194291',2027,86.09,'Finalis Lomba Robotik','kecamatan','Daffa Setiawan','Wiraswasta','Zahra Pratama','Ibu Rumah Tangga',NULL,'081288291126','Rp 5 - 10 juta',NULL,NULL,89.09,6,4,'2026-09-14 08:02:00',NULL,NULL,'2026-09-12 08:02:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:06','2026-11-11 09:01:22'),
(20,28,3,1,'PPDB-2027-0020','waitlist',4,2,1,'Gilang Wijaya','0026093142','3273413444149009','L','Kab. Mekar Sari','2011-01-31','Islam','Jl. Kenanga No. 18 RT 07/06','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',3.70,'083832722937','pendaftar9939Kzl@contoh.test','SMP Negeri 1 Kota Cendekia','20197707',2027,72.38,NULL,'none','Rizky Santoso','Wiraswasta','Dewi Setiawan','Ibu Rumah Tangga',NULL,'081265155017','Rp 5 - 10 juta',NULL,NULL,72.38,2,4,'2026-09-28 00:58:00',NULL,NULL,'2026-09-26 00:58:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:06','2026-11-11 09:01:22'),
(21,29,3,1,'PPDB-2027-0021','accepted',4,1,NULL,'Eko Kusuma','0094447287','3273805007971259','L','Kota Cendekia','2011-02-24','Islam','Jl. Kenanga No. 8 RT 07/02','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',10.10,'083843217096','pendaftar9195cMl@contoh.test','MTs Al-Hikmah','20198876',2027,91.78,NULL,'none','Oky Setiawan','Wiraswasta','Wulan Santoso','Ibu Rumah Tangga',NULL,'081290673393','Rp 1 - 3 juta',NULL,NULL,91.78,1,4,'2026-09-26 09:28:00',NULL,NULL,'2026-09-24 09:28:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:06','2026-11-11 09:01:22'),
(22,30,3,1,'PPDB-2027-0022','accepted',1,3,1,'Fitri Lestari','0018955964','3273691447810579','P','Kota Mandala','2011-03-23','Islam','Jl. Kenanga No. 54 RT 03/03','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',11.30,'083834776949','pendaftar6918lRE@contoh.test','SMP Kartika Mandiri','20197263',2027,83.30,'Juara Futsal Antar Pelajar','kecamatan','Hendra Setiawan','Wiraswasta','Zahra Firmansyah','Ibu Rumah Tangga',NULL,'081240508586','Rp 1 - 3 juta',NULL,NULL,86.30,2,4,'2026-09-19 09:04:00',NULL,NULL,'2026-09-17 09:04:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:07','2026-11-11 09:01:22'),
(23,31,3,2,'PPDB-2027-0023','accepted',2,2,3,'Salsabila Permata','0018611631','3273484451219836','P','Kota Cendekia','2011-09-18','Islam','Jl. Kenanga No. 52 RT 02/07','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',7.70,'083857795564','pendaftar323702E@contoh.test','SMP Kartika Mandiri','20192747',2027,95.59,NULL,'none','Dimas Pratama','Wiraswasta','Vina Kurniawan','Ibu Rumah Tangga',NULL,'081297483738','< Rp 1 juta',NULL,NULL,95.59,3,4,'2026-11-07 02:20:00',NULL,NULL,'2026-11-05 02:20:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:07','2026-11-11 09:01:22'),
(24,32,3,2,'PPDB-2027-0024','accepted',4,1,3,'Fitri Permata','0034150340','3273661107571943','P','Kota Cendekia','2011-09-02','Islam','Jl. Kenanga No. 23 RT 08/06','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',11.30,'083879527755','pendaftar7330IpD@contoh.test','SMP Harapan Bangsa','20192530',2027,88.46,NULL,'none','Oky Kurniawan','Wiraswasta','Bunga Pratama','Ibu Rumah Tangga',NULL,'081292365106','< Rp 1 juta',NULL,NULL,88.46,2,4,'2026-10-24 07:46:00',NULL,NULL,'2026-10-22 07:46:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:07','2026-11-11 09:01:22'),
(25,33,3,2,'PPDB-2027-0025','accepted',2,3,2,'Putra Kurniawan','0095429153','3273220960289420','L','Kota Mandala','2010-12-12','Islam','Jl. Kenanga No. 24 RT 04/06','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',10.60,'083835580515','pendaftar5332KF6@contoh.test','SMP Negeri 3 Kota Cendekia','20191737',2027,96.47,NULL,'none','Dimas Setiawan','Wiraswasta','Citra Saputra','Ibu Rumah Tangga',NULL,'081289769942','< Rp 1 juta',NULL,NULL,96.47,3,4,'2026-11-09 13:59:00',NULL,NULL,'2026-11-07 13:59:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:08','2026-11-11 09:01:22'),
(26,34,3,2,'PPDB-2027-0026','declined',4,3,1,'Citra Pratama','0026389593','3273545724787331','P','Kab. Mekar Sari','2011-04-16','Islam','Jl. Kenanga No. 38 RT 06/01','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',10.30,'083896769995','pendaftar4981MB2@contoh.test','SMP Kartika Mandiri','20194943',2027,73.40,NULL,'none','Naufal Ramadhan','Wiraswasta','Vina Anggraini','Ibu Rumah Tangga',NULL,'081261522266','Rp 1 - 3 juta',NULL,NULL,73.40,4,4,'2026-11-10 03:17:00',NULL,NULL,'2026-11-08 03:17:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:08','2026-11-11 09:01:22'),
(27,35,3,2,'PPDB-2027-0027','waitlist',1,2,3,'Putri Syahputra','0058295910','3273932946575715','P','Kota Mandala','2011-01-26','Islam','Jl. Kenanga No. 31 RT 07/06','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',2.30,'083857372556','pendaftar4050bop@contoh.test','SMP Negeri 1 Kota Cendekia','20192975',2027,78.89,'Juara Olimpiade Sains','kecamatan','Hendra Purnama','Wiraswasta','Kirana Rahmawati','Ibu Rumah Tangga',NULL,'081234211243','Rp 5 - 10 juta',NULL,NULL,81.89,4,4,'2026-11-01 05:31:00',NULL,NULL,'2026-10-30 05:31:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:08','2026-11-11 09:01:22'),
(28,36,3,2,'PPDB-2027-0028','accepted',1,2,3,'Wahyu Nugraha','0084727958','3273201401773968','L','Kab. Mekar Sari','2011-07-13','Islam','Jl. Kenanga No. 52 RT 06/05','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',2.40,'083852552497','pendaftar7599x1z@contoh.test','SMP Kartika Mandiri','20199351',2027,89.86,'Juara Futsal Antar Pelajar','provinsi','Eko Lestari','Wiraswasta','Indah Maharani','Ibu Rumah Tangga',NULL,'081232053603','Rp 3 - 5 juta',NULL,NULL,97.86,1,4,'2026-11-08 06:57:00',NULL,NULL,'2026-11-06 06:57:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:09','2026-11-11 09:01:22'),
(29,37,3,2,'PPDB-2027-0029','accepted',3,1,2,'Maya Saputra','0080261383','3273828706537351','P','Kab. Mekar Sari','2011-07-10','Islam','Jl. Kenanga No. 70 RT 02/05','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',5.70,'083872328576','pendaftar8921CSW@contoh.test','SMP Negeri 2 Mekar Jaya','20197381',2027,87.22,'Juara Olimpiade Sains','sekolah','Candra Syahputra','Wiraswasta','Hana Purnama','Ibu Rumah Tangga',NULL,'081252021224','< Rp 1 juta',NULL,NULL,89.22,1,4,'2026-10-28 09:57:00',NULL,NULL,'2026-10-26 09:57:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:09','2026-11-11 09:01:22'),
(30,38,3,2,'PPDB-2027-0030','accepted',1,1,3,'Fitri Purnama','0076916143','3273849533026062','P','Kab. Mekar Sari','2011-05-07','Islam','Jl. Kenanga No. 4 RT 09/04','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',5.60,'083873718609','pendaftar3449U1y@contoh.test','SMP Harapan Bangsa','20192353',2027,81.45,'Juara Futsal Antar Pelajar','provinsi','Joko Maharani','Wiraswasta','Wulan Lestari','Ibu Rumah Tangga',NULL,'081248381989','> Rp 10 juta',NULL,NULL,89.45,5,4,'2026-10-27 07:00:00',NULL,NULL,'2026-10-25 07:00:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:09','2026-11-11 09:01:22'),
(31,39,3,2,'PPDB-2027-0031','accepted',2,3,1,'Nabila Lestari','0035766365','3273362965894817','P','Kab. Mekar Sari','2010-12-15','Islam','Jl. Kenanga No. 3 RT 08/03','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',5.30,'083853069012','pendaftar78515B0@contoh.test','SMP Harapan Bangsa','20194985',2027,86.63,NULL,'none','Joko Wijaya','Wiraswasta','Bunga Purnama','Ibu Rumah Tangga',NULL,'081238726938','Rp 3 - 5 juta',NULL,NULL,86.63,2,4,'2026-11-01 02:17:00',NULL,NULL,'2026-10-30 02:17:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:10','2026-11-11 09:01:22'),
(32,40,3,2,'PPDB-2027-0032','accepted',5,2,3,'Yasmin Hidayat','0063315882','3273665293644524','P','Kab. Mekar Sari','2011-10-22','Islam','Jl. Kenanga No. 5 RT 02/06','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',6.30,'083819471921','pendaftar1200FSg@contoh.test','SMP Negeri 1 Kota Cendekia','20191817',2027,73.92,NULL,'none','Gilang Pratama','Wiraswasta','Ulfa Hidayat','Ibu Rumah Tangga',NULL,'081230417042','< Rp 1 juta',NULL,67.91,71.52,2,4,'2026-10-30 05:16:00',NULL,NULL,'2026-10-28 05:16:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:10','2026-11-11 09:01:22'),
(33,41,3,2,'PPDB-2027-0033','accepted',4,2,NULL,'Zahra Syahputra','0039551032','3273651923396922','P','Kab. Mekar Sari','2011-05-09','Islam','Jl. Kenanga No. 45 RT 09/08','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',8.90,'083878689306','pendaftar79343L3@contoh.test','SMP Negeri 1 Kota Cendekia','20193468',2027,82.33,NULL,'none','Satria Lestari','Wiraswasta','Salsabila Aprilia','Ibu Rumah Tangga',NULL,'081228929047','Rp 3 - 5 juta',NULL,NULL,82.33,1,4,'2026-11-02 12:07:00',NULL,NULL,'2026-10-31 12:07:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:11','2026-11-11 09:01:22'),
(34,42,3,2,'PPDB-2027-0034','accepted',5,1,2,'Joko Santoso','0025991264','3273952968050577','L','Kota Cendekia','2010-12-18','Islam','Jl. Kenanga No. 53 RT 05/04','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',0.30,'083831038371','pendaftar9296Ubw@contoh.test','SMP Kartika Mandiri','20194352',2027,78.63,NULL,'none','Putra Rahmawati','Wiraswasta','Dewi Rahmawati','Ibu Rumah Tangga',NULL,'081214418109','< Rp 1 juta',NULL,57.98,70.37,4,4,'2026-11-06 11:42:00',NULL,NULL,'2026-11-04 11:42:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:11','2026-11-11 09:01:22'),
(35,43,3,2,'PPDB-2027-0035','accepted',5,2,NULL,'Daffa Permata','0054197165','3273339176178604','L','Kota Mandala','2011-01-10','Islam','Jl. Kenanga No. 28 RT 08/03','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',0.50,'083815938146','pendaftar8968LUk@contoh.test','SMP Negeri 1 Kota Cendekia','20194294',2027,76.86,'Juara Cerdas Cermat','sekolah','Yoga Purnama','Wiraswasta','Kirana Hidayat','Ibu Rumah Tangga',NULL,'081212075524','Rp 5 - 10 juta',NULL,63.63,73.57,1,4,'2026-11-05 05:45:00',NULL,NULL,'2026-11-03 05:45:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:11','2026-11-11 09:01:22'),
(36,44,3,2,'PPDB-2027-0036','accepted',5,1,2,'Irfan Maharani','0031667515','3273359010627066','L','Kota Cendekia','2011-10-12','Islam','Jl. Kenanga No. 41 RT 03/04','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',9.10,'083816801212','pendaftar5436MNX@contoh.test','SMP Negeri 1 Kota Cendekia','20199830',2027,85.71,NULL,'none','Lukman Hidayat','Wiraswasta','Nabila Rahmawati','Ibu Rumah Tangga',NULL,'081260507091','> Rp 10 juta',NULL,81.84,84.16,1,4,'2026-10-30 05:04:00',NULL,NULL,'2026-10-28 05:04:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:11','2026-11-11 09:01:22'),
(37,45,3,2,'PPDB-2027-0037','accepted',2,2,3,'Eko Utami','0013084630','3273872046711038','L','Kab. Mekar Sari','2011-02-28','Islam','Jl. Kenanga No. 67 RT 02/09','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',11.60,'083876864957','pendaftar8623Xk4@contoh.test','SMP Negeri 3 Kota Cendekia','20192165',2027,77.06,NULL,'none','Ahmad Saputra','Wiraswasta','Nabila Utami','Ibu Rumah Tangga',NULL,'081268593380','Rp 3 - 5 juta',NULL,NULL,77.06,4,4,'2026-10-26 11:25:00',NULL,NULL,'2026-10-24 11:25:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:12','2026-11-11 09:01:22'),
(38,46,3,2,'PPDB-2027-0038','accepted',2,1,NULL,'Rizky Permata','0061449950','3273943735509709','L','Kota Cendekia','2011-03-24','Islam','Jl. Kenanga No. 68 RT 08/02','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',5.00,'083862616002','pendaftar2329mCg@contoh.test','MTs Al-Hikmah','20192858',2027,73.14,NULL,'none','Eko Utami','Wiraswasta','Yasmin Lestari','Ibu Rumah Tangga',NULL,'081268404582','Rp 5 - 10 juta',NULL,NULL,73.14,3,4,'2026-10-23 04:08:00',NULL,NULL,'2026-10-21 04:08:00','2026-11-11 09:01:22',NULL,NULL,'2026-11-11 09:01:12','2026-11-11 09:01:22'),
(39,47,3,2,'PPDB-2027-0039','verified',2,1,3,'Indah Anggraini','0059773878','3273550970260039','P','Kota Cendekia','2011-06-30','Islam','Jl. Kenanga No. 77 RT 06/07','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',3.70,'083859569344','pendaftar47483NI@contoh.test','SMP Harapan Bangsa','20191831',2027,88.80,NULL,'none','Yoga Setiawan','Wiraswasta','Indah Setiawan','Ibu Rumah Tangga',NULL,'081234379854','Rp 5 - 10 juta',NULL,NULL,88.80,NULL,4,'2026-10-31 07:25:00',NULL,NULL,'2026-10-29 07:25:00',NULL,NULL,NULL,'2026-11-11 09:01:12','2026-11-11 09:01:23'),
(40,48,3,2,'PPDB-2027-0040','verified',5,3,2,'Bagas Utami','0066076640','3273963625182525','L','Kota Cendekia','2010-12-18','Islam','Jl. Kenanga No. 72 RT 01/04','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',8.10,'083879497834','pendaftar9763DaD@contoh.test','MTs Al-Hikmah','20194894',2027,74.98,'Juara Olimpiade Sains','sekolah','Irfan Syahputra','Wiraswasta','Wulan Hidayat','Ibu Rumah Tangga',NULL,'081214302753','Rp 5 - 10 juta',NULL,65.57,73.22,NULL,4,'2026-11-07 06:00:00',NULL,NULL,'2026-11-05 06:00:00',NULL,NULL,NULL,'2026-11-11 09:01:13','2026-11-11 09:01:23'),
(41,49,3,2,'PPDB-2027-0041','verified',2,1,NULL,'Muhammad Setiawan','0019861623','3273696705490726','L','Kab. Mekar Sari','2011-06-08','Islam','Jl. Kenanga No. 70 RT 05/03','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',2.60,'083818809730','pendaftar3352YLN@contoh.test','SMP Negeri 2 Mekar Jaya','20191220',2027,72.23,NULL,'none','Wahyu Kurniawan','Wiraswasta','Zahra Rahmawati','Ibu Rumah Tangga',NULL,'081230042596','Rp 1 - 3 juta',NULL,NULL,72.23,NULL,4,'2026-11-02 03:32:00',NULL,NULL,'2026-10-31 03:32:00',NULL,NULL,NULL,'2026-11-11 09:01:13','2026-11-11 09:01:23'),
(42,50,3,2,'PPDB-2027-0042','verified',5,1,2,'Indah Permata','0074935802','3273452491719199','P','Kota Mandala','2010-11-19','Islam','Jl. Kenanga No. 49 RT 03/08','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',10.90,'083868882030','pendaftar9441XG7@contoh.test','SMP Harapan Bangsa','20194029',2027,90.79,NULL,'none','Putra Permata','Wiraswasta','Salsabila Ramadhan','Ibu Rumah Tangga',NULL,'081229349808','Rp 1 - 3 juta',NULL,73.51,83.88,NULL,4,'2026-11-11 07:03:00',NULL,NULL,'2026-11-09 07:03:00',NULL,NULL,NULL,'2026-11-11 09:01:13','2026-11-11 09:01:23'),
(43,51,3,2,'PPDB-2027-0043','verified',2,2,3,'Rizky Anggraini','0021683275','3273819979958423','L','Kota Mandala','2010-12-04','Islam','Jl. Kenanga No. 16 RT 07/03','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',2.80,'083846240424','pendaftar5484XMD@contoh.test','SMP Kartika Mandiri','20197931',2027,82.58,NULL,'none','Muhammad Nugraha','Wiraswasta','Gita Nugraha','Ibu Rumah Tangga',NULL,'081246056509','> Rp 10 juta',NULL,NULL,82.58,NULL,4,'2026-11-07 04:04:00',NULL,NULL,'2026-11-05 04:04:00',NULL,NULL,NULL,'2026-11-11 09:01:14','2026-11-11 09:01:23'),
(44,52,3,2,'PPDB-2027-0044','verified',1,1,NULL,'Candra Firmansyah','0085926912','3273481391519444','L','Kota Cendekia','2011-05-11','Islam','Jl. Kenanga No. 37 RT 04/09','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',6.60,'083856752885','pendaftar21841Tk@contoh.test','SMP Negeri 3 Kota Cendekia','20193662',2027,72.02,'Juara Futsal Antar Pelajar','provinsi','Yoga Utami','Wiraswasta','Salsabila Nugraha','Ibu Rumah Tangga',NULL,'081237337070','Rp 1 - 3 juta',NULL,NULL,80.02,NULL,4,'2026-10-25 13:50:00',NULL,NULL,'2026-10-23 13:50:00',NULL,NULL,NULL,'2026-11-11 09:01:14','2026-11-11 09:01:23'),
(45,53,3,2,'PPDB-2027-0045','submitted',4,3,NULL,'Jasmine Anggraini','0043932915','3273963481145122','P','Kota Mandala','2011-05-13','Islam','Jl. Kenanga No. 78 RT 07/07','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',2.70,'083894613848','pendaftar1610ygE@contoh.test','SMP Kartika Mandiri','20194333',2027,72.31,NULL,'none','Budi Ramadhan','Wiraswasta','Aisyah Nugraha','Ibu Rumah Tangga',NULL,'081234273457','Rp 1 - 3 juta',NULL,NULL,72.31,NULL,NULL,NULL,NULL,NULL,'2026-10-21 05:32:00',NULL,NULL,NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(46,54,3,2,'PPDB-2027-0046','submitted',3,3,NULL,'Aisyah Ramadhan','0038084822','3273561750307525','P','Kota Cendekia','2011-08-10','Islam','Jl. Kenanga No. 9 RT 02/02','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',3.80,'083812267869','pendaftar6230jBs@contoh.test','MTs Al-Hikmah','20194320',2027,76.61,NULL,'none','Satria Pratama','Wiraswasta','Salsabila Permata','Ibu Rumah Tangga',NULL,'081272751286','Rp 3 - 5 juta',NULL,NULL,76.61,NULL,NULL,NULL,NULL,NULL,'2026-10-25 06:55:00',NULL,NULL,NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(47,55,3,2,'PPDB-2027-0047','submitted',3,3,2,'Daffa Ramadhan','0090873272','3273340631029280','L','Kota Cendekia','2011-06-04','Islam','Jl. Kenanga No. 38 RT 08/01','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',12.00,'083892864689','pendaftar3257xwJ@contoh.test','SMP Kartika Mandiri','20197217',2027,75.43,'Juara Lomba Pidato','sekolah','Eko Anggraini','Wiraswasta','Vina Ramadhan','Ibu Rumah Tangga',NULL,'081274838495','> Rp 10 juta',NULL,NULL,77.43,NULL,NULL,NULL,NULL,NULL,'2026-11-08 11:50:00',NULL,NULL,NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(48,56,3,2,'PPDB-2027-0048','submitted',4,3,2,'Rani Santoso','0012323922','3273207452367570','P','Kota Mandala','2011-03-19','Islam','Jl. Kenanga No. 68 RT 09/09','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',5.20,'083812504516','pendaftar53281U3@contoh.test','SMP Harapan Bangsa','20199428',2027,80.47,NULL,'none','Hendra Permata','Wiraswasta','Vina Aprilia','Ibu Rumah Tangga',NULL,'081214095488','< Rp 1 juta',NULL,NULL,80.47,NULL,NULL,NULL,NULL,NULL,'2026-10-26 06:07:00',NULL,NULL,NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(49,57,3,2,'PPDB-2027-0049','submitted',5,1,2,'Joko Nugraha','0088043174','3273812599960078','L','Kota Mandala','2011-08-29','Islam','Jl. Kenanga No. 3 RT 07/07','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',9.10,'083843267601','pendaftar3428GiL@contoh.test','SMP Harapan Bangsa','20194439',2027,84.76,'Juara Cerdas Cermat','sekolah','Candra Purnama','Wiraswasta','Jasmine Purnama','Ibu Rumah Tangga',NULL,'081290564474','Rp 5 - 10 juta',NULL,NULL,86.76,NULL,NULL,NULL,NULL,NULL,'2026-11-10 02:53:00',NULL,NULL,NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(50,58,3,2,'PPDB-2027-0050','submitted',5,2,NULL,'Budi Purnama','0091533956','3273786630239260','L','Kab. Mekar Sari','2010-11-18','Islam','Jl. Kenanga No. 62 RT 05/08','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',3.50,'083894995432','pendaftar5143uFe@contoh.test','SMP Negeri 2 Mekar Jaya','20197900',2027,89.81,NULL,'none','Ahmad Nugraha','Wiraswasta','Salsabila Maharani','Ibu Rumah Tangga',NULL,'081270867208','Rp 5 - 10 juta',NULL,NULL,89.81,NULL,NULL,NULL,NULL,NULL,'2026-10-25 11:54:00',NULL,NULL,NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(51,59,3,2,'PPDB-2027-0051','submitted',2,3,NULL,'Satria Saputra','0039371875','3273648076842246','L','Kota Cendekia','2011-08-22','Islam','Jl. Kenanga No. 18 RT 09/06','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',7.60,'083877920013','pendaftar3789hGU@contoh.test','SMP Harapan Bangsa','20192064',2027,76.16,NULL,'none','Satria Syahputra','Wiraswasta','Olivia Setiawan','Ibu Rumah Tangga',NULL,'081252317443','Rp 3 - 5 juta',NULL,NULL,76.16,NULL,NULL,NULL,NULL,NULL,'2026-11-09 03:33:00',NULL,NULL,NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(52,60,3,2,'PPDB-2027-0052','submitted',5,1,3,'Fitri Syahputra','0018847797','3273750032061369','P','Kota Cendekia','2011-03-20','Islam','Jl. Kenanga No. 21 RT 09/06','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',5.00,'083830168332','pendaftar6992Iqw@contoh.test','SMP Islam Nurul Ilmi','20197095',2027,78.88,NULL,'none','Ahmad Saputra','Wiraswasta','Maya Kusuma','Ibu Rumah Tangga',NULL,'081237660920','> Rp 10 juta',NULL,NULL,78.88,NULL,NULL,NULL,NULL,NULL,'2026-10-29 05:04:00',NULL,NULL,NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(53,61,3,2,'PPDB-2027-0053','submitted',2,1,NULL,'Jasmine Maharani','0055780324','3273678408451488','P','Kab. Mekar Sari','2011-10-17','Islam','Jl. Kenanga No. 12 RT 06/01','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',9.50,'083868150458','pendaftar6727sbA@contoh.test','SMP Negeri 1 Kota Cendekia','20198948',2027,94.70,NULL,'none','Dimas Hidayat','Wiraswasta','Maya Maharani','Ibu Rumah Tangga',NULL,'081236782133','Rp 3 - 5 juta',NULL,NULL,94.70,NULL,NULL,NULL,NULL,NULL,'2026-10-25 12:03:00',NULL,NULL,NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(54,62,3,2,'PPDB-2027-0054','submitted',3,1,3,'Oky Rahmawati','0053877375','3273287907521038','L','Kab. Mekar Sari','2011-06-27','Islam','Jl. Kenanga No. 74 RT 05/05','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',7.50,'083839112613','pendaftar9134gaV@contoh.test','SMP Negeri 3 Kota Cendekia','20192809',2027,88.26,'Juara Cerdas Cermat','sekolah','Muhammad Aprilia','Wiraswasta','Fitri Anggraini','Ibu Rumah Tangga',NULL,'081260141704','Rp 3 - 5 juta',NULL,NULL,90.26,NULL,NULL,NULL,NULL,NULL,'2026-11-02 10:28:00',NULL,NULL,NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(55,63,3,2,'PPDB-2027-0055','submitted',3,1,NULL,'Budi Saputra','0040262126','3273156925982667','L','Kota Cendekia','2011-11-06','Islam','Jl. Kenanga No. 9 RT 03/01','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',2.70,'083868276969','pendaftar7078Snl@contoh.test','SMP Negeri 1 Kota Cendekia','20192189',2027,76.06,NULL,'none','Naufal Purnama','Wiraswasta','Putri Wijaya','Ibu Rumah Tangga',NULL,'081274475612','< Rp 1 juta',NULL,NULL,76.06,NULL,NULL,NULL,NULL,NULL,'2026-11-05 05:46:00',NULL,NULL,NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(56,64,3,2,'PPDB-2027-0056','submitted',2,2,1,'Layla Kusuma','0037907481','3273589584726684','P','Kota Cendekia','2011-10-12','Islam','Jl. Kenanga No. 72 RT 03/09','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',6.30,'083811988517','pendaftar47272vv@contoh.test','SMP Harapan Bangsa','20197246',2027,85.04,NULL,'none','Daffa Santoso','Wiraswasta','Maya Rahmawati','Ibu Rumah Tangga',NULL,'081236331712','Rp 1 - 3 juta',NULL,NULL,85.04,NULL,NULL,NULL,NULL,NULL,'2026-10-21 00:43:00',NULL,NULL,NULL,'2026-11-11 09:01:18','2026-11-11 09:01:18'),
(57,65,3,2,'PPDB-2027-0057','revision',5,2,1,'Ahmad Kusuma','0080988728','3273534844843234','L','Kota Cendekia','2011-09-17','Islam','Jl. Kenanga No. 42 RT 01/02','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',7.90,'083844448263','pendaftar46703yI@contoh.test','SMP Negeri 2 Mekar Jaya','20191466',2027,83.84,NULL,'none','Fajar Ramadhan','Wiraswasta','Hana Aprilia','Ibu Rumah Tangga',NULL,'081251836321','< Rp 1 juta',NULL,NULL,83.84,NULL,4,'2026-11-10 09:01:18','Foto Kartu Keluarga buram dan tidak terbaca. Mohon unggah ulang dengan pencahayaan yang baik.',NULL,'2026-10-25 06:29:00',NULL,NULL,NULL,'2026-11-11 09:01:18','2026-11-11 09:01:18'),
(58,66,3,2,'PPDB-2027-0058','revision',2,1,3,'Nabila Rahmawati','0054088494','3273885244468197','P','Kab. Mekar Sari','2010-12-23','Islam','Jl. Kenanga No. 70 RT 06/03','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',1.50,'083820639401','pendaftar2612zpS@contoh.test','SMP Kartika Mandiri','20197542',2027,88.63,NULL,'none','Joko Hidayat','Wiraswasta','Fitri Santoso','Ibu Rumah Tangga',NULL,'081242603211','Rp 3 - 5 juta',NULL,NULL,88.63,NULL,4,'2026-11-10 09:01:19','Foto Kartu Keluarga buram dan tidak terbaca. Mohon unggah ulang dengan pencahayaan yang baik.',NULL,'2026-10-30 13:27:00',NULL,NULL,NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(59,67,3,2,'PPDB-2027-0059','revision',3,1,2,'Candra Aprilia','0049002790','3273321867254816','L','Kota Cendekia','2011-05-16','Islam','Jl. Kenanga No. 50 RT 03/09','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',7.40,'083821337846','pendaftar7741QPH@contoh.test','MTs Al-Hikmah','20191198',2027,86.96,NULL,'none','Gilang Kurniawan','Wiraswasta','Rani Nugraha','Ibu Rumah Tangga',NULL,'081277890493','Rp 3 - 5 juta',NULL,NULL,86.96,NULL,4,'2026-11-10 09:01:19','Foto Kartu Keluarga buram dan tidak terbaca. Mohon unggah ulang dengan pencahayaan yang baik.',NULL,'2026-11-02 12:04:00',NULL,NULL,NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(60,68,3,2,'PPDB-2027-0060','rejected',5,3,1,'Jasmine Maharani','0028787965','3273184533308394','P','Kota Mandala','2010-11-16','Islam','Jl. Kenanga No. 6 RT 04/01','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',0.80,'083887606052','pendaftar2772qwe@contoh.test','SMP Islam Nurul Ilmi','20197905',2027,83.45,NULL,'none','Rizky Saputra','Wiraswasta','Bunga Kusuma','Ibu Rumah Tangga',NULL,'081266547352','< Rp 1 juta',NULL,NULL,83.45,NULL,4,'2026-11-09 09:01:20','Dokumen ijazah tidak sesuai dengan data pada formulir.',NULL,'2026-10-25 04:07:00',NULL,NULL,NULL,'2026-11-11 09:01:20','2026-11-11 09:01:20'),
(61,69,3,2,'PPDB-2027-0061','rejected',2,3,NULL,'Dewi Anggraini','0068389472','3273121695515155','P','Kab. Mekar Sari','2011-01-17','Islam','Jl. Kenanga No. 13 RT 06/05','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',9.00,'083876599093','pendaftar74965Sz@contoh.test','SMP Harapan Bangsa','20197780',2027,78.25,NULL,'none','Oky Anggraini','Wiraswasta','Gita Setiawan','Ibu Rumah Tangga',NULL,'081251708390','> Rp 10 juta',NULL,NULL,78.25,NULL,4,'2026-11-09 09:01:20','Dokumen ijazah tidak sesuai dengan data pada formulir.',NULL,'2026-10-29 07:49:00',NULL,NULL,NULL,'2026-11-11 09:01:20','2026-11-11 09:01:20'),
(62,70,3,2,NULL,'draft',4,3,2,'Bunga Utami','0086942593','3273626384653055','P','Kab. Mekar Sari','2011-08-26','Islam','Jl. Kenanga No. 45 RT 06/08','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',1.00,'083811471667','pendaftar4311EWe@contoh.test','SMP Negeri 2 Mekar Jaya','20197172',2027,88.06,NULL,'none','Kevin Kusuma','Wiraswasta','Maya Nugraha','Ibu Rumah Tangga',NULL,'081245000693','Rp 3 - 5 juta',NULL,NULL,88.06,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:20','2026-11-11 09:01:20'),
(63,71,3,2,NULL,'draft',5,3,NULL,'Aisyah Hidayat','0028013878','3273352550414701','P','Kota Cendekia','2011-05-06','Islam','Jl. Kenanga No. 24 RT 01/03','Mekar Jaya','Cendekia Utara','Kota Mandala','40123',5.80,'083863739423','pendaftar2167hKX@contoh.test','SMP Negeri 1 Kota Cendekia','20196513',2027,94.11,NULL,'none','Muhammad Purnama','Wiraswasta','Kirana Anggraini','Ibu Rumah Tangga',NULL,'081245548797','Rp 5 - 10 juta',NULL,NULL,94.11,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:21','2026-11-11 09:01:21'),
(64,72,3,2,NULL,'draft',5,1,NULL,'Vina Setiawan','0085965581','3273792662493933','P','Kota Cendekia','2010-12-10','Islam','Jl. Kenanga No. 48 RT 02/01','Mekar Jaya','Cendekia Utara','Kab. Mekar Sari','40123',2.50,'083875621103','pendaftar6743up7@contoh.test','SMP Kartika Mandiri','20194243',2027,96.29,'Finalis Lomba Robotik','sekolah','Wahyu Utami','Wiraswasta','Citra Nugraha','Ibu Rumah Tangga',NULL,'081217452994','Rp 1 - 3 juta',NULL,NULL,98.29,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:21','2026-11-11 09:01:21'),
(65,73,3,2,NULL,'draft',2,2,1,'Kirana Rahmawati','0079607868','3273722244851071','P','Kota Cendekia','2011-09-26','Islam','Jl. Kenanga No. 11 RT 06/02','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',7.70,'083897955988','pendaftar98257Xo@contoh.test','SMP Negeri 2 Mekar Jaya','20195726',2027,80.13,NULL,'none','Putra Pratama','Wiraswasta','Indah Syahputra','Ibu Rumah Tangga',NULL,'081280120390','Rp 5 - 10 juta',NULL,NULL,80.13,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:21','2026-11-11 09:01:21'),
(66,74,3,2,NULL,'draft',3,2,3,'Kirana Kurniawan','0037361795','3273693471801404','P','Kota Mandala','2011-06-07','Islam','Jl. Kenanga No. 18 RT 02/05','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',10.70,'083885676374','pendaftar7271bwr@contoh.test','SMP Islam Nurul Ilmi','20195546',2027,88.50,NULL,'none','Oky Hidayat','Wiraswasta','Kirana Aprilia','Ibu Rumah Tangga',NULL,'081254870533','Rp 3 - 5 juta',NULL,NULL,88.50,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(67,75,3,2,NULL,'draft',2,1,3,'Calon Siswa Contoh',NULL,NULL,'P','Kota Cendekia','2011-05-06','Islam','Jl. Kenanga No. 11 RT 08/08','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',10.90,'083882285354','pendaftar@sekolah.test',NULL,'20193126',NULL,NULL,NULL,'none',NULL,'Wiraswasta',NULL,'Ibu Rumah Tangga',NULL,NULL,'> Rp 10 juta',NULL,NULL,87.82,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(68,76,3,1,'PPDB-2027-0062','accepted',1,3,1,'Aulia Rahma Putri','0067307449','3273260649471514','L','Kab. Mekar Sari','2011-05-29','Islam','Jl. Kenanga No. 60 RT 04/05','Mekar Jaya','Cendekia Utara','Kota Cendekia','40123',2.60,'083862674630','diterima@sekolah.test','SMP Kartika Mandiri','20197090',2027,80.44,'Juara Olimpiade Sains','kecamatan','Dimas Kusuma','Wiraswasta','Kirana Kurniawan','Ibu Rumah Tangga',NULL,'081271887517','> Rp 10 juta',NULL,NULL,83.44,3,4,'2026-09-17 05:54:00',NULL,'Diterima (contoh)','2026-09-15 05:54:00','2026-11-11 09:01:23',NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:23');
/*!40000 ALTER TABLE `applicants` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `archive_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `archive_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `color` varchar(20) NOT NULL DEFAULT 'sky',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `archive_categories_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `archive_categories` WRITE;
/*!40000 ALTER TABLE `archive_categories` DISABLE KEYS */;
INSERT INTO `archive_categories` VALUES
(1,'KEP','Kepegawaian','violet','2026-11-11 09:00:55','2026-11-11 09:00:55'),
(2,'KUR','Kurikulum','indigo','2026-11-11 09:00:55','2026-11-11 09:00:55'),
(3,'KES','Kesiswaan','emerald','2026-11-11 09:00:55','2026-11-11 09:00:55'),
(4,'KEU','Keuangan','amber','2026-11-11 09:00:55','2026-11-11 09:00:55'),
(5,'UMUM','Umum','sky','2026-11-11 09:00:55','2026-11-11 09:00:55');
/*!40000 ALTER TABLE `archive_categories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `archives`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `archives` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `kind` varchar(20) NOT NULL DEFAULT 'dokumen',
  `number` varchar(100) DEFAULT NULL,
  `title` varchar(250) NOT NULL,
  `date` date DEFAULT NULL,
  `party` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `file_ext` varchar(10) DEFAULT NULL,
  `file_size` bigint(20) unsigned NOT NULL DEFAULT 0,
  `tags` varchar(250) DEFAULT NULL,
  `is_confidential` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `archives_category_id_foreign` (`category_id`),
  KEY `archives_created_by_foreign` (`created_by`),
  KEY `archives_kind_index` (`kind`),
  CONSTRAINT `archives_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `archive_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `archives_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `archives` WRITE;
/*!40000 ALTER TABLE `archives` DISABLE KEYS */;
INSERT INTO `archives` VALUES
(1,5,'surat_masuk','421.1/001/SCN/XI/2026','Surat Edaran Libur Nasional','2026-11-11','Dinas Pendidikan','Arsip digital contoh.','archives/vb1zJ3kFYb7q5oXD.pdf','pdf',877720,'arsip, umum',0,6,'2026-11-11 09:01:25','2026-11-11 09:01:25'),
(2,1,'sk','421.7/002/SCN/XI/2026','SK Pembagian Tugas Guru','2026-11-05',NULL,'Arsip digital contoh.','archives/bHZZj07c4HTMxg62.pdf','pdf',877716,'arsip, kep',1,6,'2026-11-11 09:01:26','2026-11-11 09:01:26'),
(3,5,'surat_masuk','421.2/003/SCN/XI/2026','Undangan Rapat Koordinasi KKKS','2026-10-30','KKKS Kota','Arsip digital contoh.','archives/GWv1QoVRCV4BUmQB.pdf','pdf',877721,'arsip, umum',0,6,'2026-11-11 09:01:26','2026-11-11 09:01:26'),
(4,4,'laporan','421.7/004/SCN/XI/2026','Laporan Keuangan Semester Ganjil','2026-10-24',NULL,'Arsip digital contoh.','archives/kZ6rhc8i9zvJ4wB6.pdf','pdf',877724,'arsip, keu',0,6,'2026-11-11 09:01:26','2026-11-11 09:01:26'),
(5,3,'surat_keluar','421.7/005/SCN/XI/2026','Surat Keterangan Siswa Aktif','2026-10-18','Orang Tua Siswa','Arsip digital contoh.','archives/8njne6iB7TKBNMBA.pdf','pdf',877720,'arsip, kes',0,6,'2026-11-11 09:01:26','2026-11-11 09:01:26'),
(6,2,'dokumen','421.3/006/SCN/XI/2026','Kalender Pendidikan','2026-10-12',NULL,'Arsip digital contoh.','archives/WtGpTXgn4toR0rWW.pdf','pdf',877709,'arsip, kur',0,6,'2026-11-11 09:01:27','2026-11-11 09:01:27'),
(7,1,'sk','421.2/007/SCN/XI/2026','SK Panitia PPDB','2026-10-06',NULL,'Arsip digital contoh.','archives/jH4vhyI25A2j8px2.pdf','pdf',877706,'arsip, kep',0,6,'2026-11-11 09:01:27','2026-11-11 09:01:27'),
(8,2,'dokumen','421.9/008/SCN/XI/2026','Daftar Hadir Rapat Guru','2026-09-30',NULL,'Arsip digital contoh.','archives/5BKbqTD8M4XwRuM9.pdf','pdf',877715,'arsip, kur',0,6,'2026-11-11 09:01:27','2026-11-11 09:01:27'),
(9,2,'laporan','421.1/009/SCN/XI/2026','Berita Acara Ujian','2026-09-24',NULL,'Arsip digital contoh.','archives/PLTX4bonmkMhqnCu.pdf','pdf',877709,'arsip, kur',0,6,'2026-11-11 09:01:27','2026-11-11 09:01:27'),
(10,3,'surat_keluar','421.6/010/SCN/XI/2026','Permohonan Beasiswa Siswa','2026-09-18','Yayasan Pendidikan','Arsip digital contoh.','archives/pbFaiGDv0MWgcsFz.pdf','pdf',877714,'arsip, kes',0,6,'2026-11-11 09:01:28','2026-11-11 09:01:28');
/*!40000 ALTER TABLE `archives` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `bank_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bank_accounts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `bank_name` varchar(60) NOT NULL,
  `account_number` varchar(40) NOT NULL,
  `account_holder` varchar(120) NOT NULL,
  `branch` varchar(80) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `bank_accounts` WRITE;
/*!40000 ALTER TABLE `bank_accounts` DISABLE KEYS */;
INSERT INTO `bank_accounts` VALUES
(1,'Bank Nusantara','1234567890','SMA Cendekia Nusantara (Dana PPDB)','KCP Kota Cendekia',1,'2026-11-11 09:00:55','2026-11-11 09:00:55');
/*!40000 ALTER TABLE `bank_accounts` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `book_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `book_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `book_categories_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `book_categories` WRITE;
/*!40000 ALTER TABLE `book_categories` DISABLE KEYS */;
INSERT INTO `book_categories` VALUES
(1,'000','Karya Umum','2026-11-11 09:00:55','2026-11-11 09:00:55'),
(2,'100','Filsafat & Psikologi','2026-11-11 09:00:55','2026-11-11 09:00:55'),
(3,'300','Ilmu Sosial','2026-11-11 09:00:55','2026-11-11 09:00:55'),
(4,'400','Bahasa','2026-11-11 09:00:55','2026-11-11 09:00:55'),
(5,'500','Sains & Matematika','2026-11-11 09:00:55','2026-11-11 09:00:55'),
(6,'800','Sastra & Fiksi','2026-11-11 09:00:55','2026-11-11 09:00:55');
/*!40000 ALTER TABLE `book_categories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `books`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `books` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `isbn` varchar(30) DEFAULT NULL,
  `title` varchar(250) NOT NULL,
  `author` varchar(150) DEFAULT NULL,
  `publisher` varchar(120) DEFAULT NULL,
  `year` smallint(5) unsigned DEFAULT NULL,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `shelf` varchar(40) DEFAULT NULL,
  `stock` smallint(5) unsigned NOT NULL DEFAULT 1,
  `available` smallint(5) unsigned NOT NULL DEFAULT 1,
  `cover` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `books_category_id_foreign` (`category_id`),
  KEY `books_title_index` (`title`),
  CONSTRAINT `books_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `book_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `books` WRITE;
/*!40000 ALTER TABLE `books` DISABLE KEYS */;
INSERT INTO `books` VALUES
(1,'9786016033247','Laskar Pelangi','Andrea Hirata','Erlangga',2018,6,'A-08',6,5,NULL,'Koleksi perpustakaan sekolah.',1,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(2,'9786086833946','Bumi Manusia','Pramoedya Ananta Toer','Mizan',2005,6,'B-06',4,3,NULL,'Koleksi perpustakaan sekolah.',1,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(3,'9786023781954','Matematika Dasar SMA','Tim Penulis','Gramedia',2015,5,'C-03',5,4,NULL,'Koleksi perpustakaan sekolah.',1,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(4,'9786040030539','Fisika untuk SMA Kelas XI','Tim Penulis','Mizan',2012,5,'D-06',4,3,NULL,'Koleksi perpustakaan sekolah.',1,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(5,'9786048224859','Kimia Organik Ringkas','Siti Aminah','Mizan',2008,5,'E-01',2,1,NULL,'Koleksi perpustakaan sekolah.',1,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(6,'9786052946943','Biologi Sel dan Genetika','Budi Santoso','Yudhistira',2008,5,'F-03',4,3,NULL,'Koleksi perpustakaan sekolah.',1,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(7,'9786026758348','Sosiologi Masyarakat','Rina Hartati','Erlangga',2017,3,'A-09',3,2,NULL,'Koleksi perpustakaan sekolah.',1,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(8,'9786077252302','Ekonomi Mikro','Hadi Wibowo','Gramedia',2018,3,'B-09',2,1,NULL,'Koleksi perpustakaan sekolah.',1,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(9,'9786021920573','Kamus Besar Bahasa Indonesia','Tim Redaksi','Erlangga',2020,4,'C-07',2,2,NULL,'Koleksi perpustakaan sekolah.',1,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(10,'9786014060397','English Grammar in Use','Raymond Murphy','Mizan',2011,4,'D-05',2,2,NULL,'Koleksi perpustakaan sekolah.',1,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(11,'9786039865086','Atomic Habits','James Clear','Gramedia',2006,2,'E-02',5,5,NULL,'Koleksi perpustakaan sekolah.',1,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(12,'9786022843520','Psikologi Remaja','Dewi Sartika','Mizan',2016,2,'F-08',4,4,NULL,'Koleksi perpustakaan sekolah.',1,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(13,'9786023415839','Ensiklopedia Sains','Tim Penulis','Gramedia',2013,1,'A-08',3,3,NULL,'Koleksi perpustakaan sekolah.',1,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(14,'9786069634349','Sejarah Indonesia Modern','M.C. Ricklefs','Erlangga',2012,3,'B-02',2,2,NULL,'Koleksi perpustakaan sekolah.',1,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(15,'9786072883845','Sang Pemimpi','Andrea Hirata','Mizan',2019,6,'C-05',4,4,NULL,'Koleksi perpustakaan sekolah.',1,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(16,'9786030331309','Pemrograman Dasar','Doni Firmansyah','Gramedia',2005,1,'D-03',5,5,NULL,'Koleksi perpustakaan sekolah.',1,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(17,'9786044138770','Cerita Rakyat Nusantara','Tim Penulis','Yudhistira',2017,6,'E-06',6,6,NULL,'Koleksi perpustakaan sekolah.',1,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(18,'9786094829252','Geografi Dunia','Rizal Pratama','Gramedia',2011,3,'F-01',6,6,NULL,'Koleksi perpustakaan sekolah.',1,'2026-11-11 09:01:28','2026-11-11 09:01:28');
/*!40000 ALTER TABLE `books` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `classrooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `classrooms` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `academic_year_id` bigint(20) unsigned NOT NULL,
  `major_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(50) NOT NULL,
  `grade` tinyint(3) unsigned NOT NULL DEFAULT 10,
  `homeroom_teacher_id` bigint(20) unsigned DEFAULT NULL,
  `capacity` smallint(5) unsigned NOT NULL DEFAULT 36,
  `room` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `classrooms_academic_year_id_name_unique` (`academic_year_id`,`name`),
  KEY `classrooms_major_id_foreign` (`major_id`),
  KEY `classrooms_homeroom_teacher_id_foreign` (`homeroom_teacher_id`),
  CONSTRAINT `classrooms_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE,
  CONSTRAINT `classrooms_homeroom_teacher_id_foreign` FOREIGN KEY (`homeroom_teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `classrooms_major_id_foreign` FOREIGN KEY (`major_id`) REFERENCES `majors` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `classrooms` WRITE;
/*!40000 ALTER TABLE `classrooms` DISABLE KEYS */;
INSERT INTO `classrooms` VALUES
(1,1,1,'X MIPA 1',10,7,36,'R-101',1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(2,1,1,'X MIPA 2',10,8,36,'R-102',1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(3,1,2,'X IPS 1',10,9,36,'R-103',1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(4,1,3,'X BAHASA 1',10,10,36,'R-104',1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(5,1,1,'XI MIPA 1',11,11,36,'R-115',1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(6,1,1,'XI MIPA 2',11,12,36,'R-116',1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(7,1,2,'XI IPS 1',11,13,36,'R-117',1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(8,1,3,'XI BAHASA 1',11,14,36,'R-118',1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(9,1,1,'XII MIPA 1',12,15,36,'R-129',1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(10,1,1,'XII MIPA 2',12,16,36,'R-1210',1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(11,1,2,'XII IPS 1',12,7,36,'R-1211',1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(12,1,3,'XII BAHASA 1',12,8,36,'R-1212',1,'2026-11-11 09:00:57','2026-11-11 09:00:57');
/*!40000 ALTER TABLE `classrooms` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `committee_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `committee_members` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `committee_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `position` varchar(60) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `duties` varchar(300) DEFAULT NULL,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `committee_members_committee_id_foreign` (`committee_id`),
  KEY `committee_members_user_id_foreign` (`user_id`),
  CONSTRAINT `committee_members_committee_id_foreign` FOREIGN KEY (`committee_id`) REFERENCES `committees` (`id`) ON DELETE CASCADE,
  CONSTRAINT `committee_members_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `committee_members` WRITE;
/*!40000 ALTER TABLE `committee_members` DISABLE KEYS */;
INSERT INTO `committee_members` VALUES
(1,1,3,'Drs. Bambang Hartono','Ketua','081210000','Memimpin dan mengoordinasikan seluruh kegiatan PPDB.',0,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(2,1,NULL,'Dra. Siti Rahmawati, M.Pd.','Wakil Ketua','081210001','Mewakili ketua dan mengawasi seleksi.',1,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(3,1,NULL,'Agus Setiyadi, S.Kom.','Sekretaris','081210002','Administrasi dan dokumentasi PPDB.',2,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(4,1,5,'Yuni Astuti, S.E.','Bendahara','081210003','Mengelola dan memverifikasi pembayaran.',3,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(5,1,4,'Rina Marlina, S.Pd.','Koordinator Verifikasi','081210004','Memeriksa kelengkapan dan keabsahan berkas.',4,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(6,1,NULL,'Dinda Pramesti, S.I.Kom.','Seksi Humas','081210005','Sosialisasi dan layanan informasi.',5,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(7,1,NULL,'Doni Firmansyah, S.Kom.','Seksi Teknis','081210006','Dukungan sistem dan perangkat.',6,'2026-11-11 09:01:23','2026-11-11 09:01:23');
/*!40000 ALTER TABLE `committee_members` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `committees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `committees` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `academic_year_id` bigint(20) unsigned NOT NULL,
  `name` varchar(150) NOT NULL,
  `sk_number` varchar(80) DEFAULT NULL,
  `sk_date` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `committees_academic_year_id_foreign` (`academic_year_id`),
  CONSTRAINT `committees_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `committees` WRITE;
/*!40000 ALTER TABLE `committees` DISABLE KEYS */;
INSERT INTO `committees` VALUES
(1,3,'Panitia PPDB 2027/2028','421.2/045/SK/2026','2026-08-28','Panitia penyelenggara PPDB tahun ajaran 2027/2028.',1,'2026-11-11 09:01:23','2026-11-11 09:01:23');
/*!40000 ALTER TABLE `committees` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `complaint_replies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaint_replies` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `complaint_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `message` text NOT NULL,
  `is_internal` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `complaint_replies_complaint_id_foreign` (`complaint_id`),
  KEY `complaint_replies_user_id_foreign` (`user_id`),
  CONSTRAINT `complaint_replies_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE,
  CONSTRAINT `complaint_replies_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `complaint_replies` WRITE;
/*!40000 ALTER TABLE `complaint_replies` DISABLE KEYS */;
INSERT INTO `complaint_replies` VALUES
(1,2,7,'Terima kasih atas laporan Anda. Pengaduan sedang/telah kami tindaklanjuti.',0,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(2,3,7,'Terima kasih atas laporan Anda. Pengaduan sedang/telah kami tindaklanjuti.',0,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(3,4,7,'Terima kasih atas laporan Anda. Pengaduan sedang/telah kami tindaklanjuti.',0,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(4,6,7,'Terima kasih atas laporan Anda. Pengaduan sedang/telah kami tindaklanjuti.',0,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(5,7,7,'Terima kasih atas laporan Anda. Pengaduan sedang/telah kami tindaklanjuti.',0,'2026-11-11 09:01:28','2026-11-11 09:01:28');
/*!40000 ALTER TABLE `complaint_replies` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `complaints`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaints` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ticket_no` varchar(30) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `category` varchar(40) NOT NULL DEFAULT 'Layanan',
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'new',
  `priority` varchar(20) NOT NULL DEFAULT 'normal',
  `assigned_to` bigint(20) unsigned DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `complaints_ticket_no_unique` (`ticket_no`),
  KEY `complaints_assigned_to_foreign` (`assigned_to`),
  KEY `complaints_status_index` (`status`),
  CONSTRAINT `complaints_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `complaints` WRITE;
/*!40000 ALTER TABLE `complaints` DISABLE KEYS */;
INSERT INTO `complaints` VALUES
(1,'ADU-2611-0001','Daffa Nugraha','pelapor0@contoh.test','08195744833','Sarana & Prasarana','Kebersihan toilet perlu ditingkatkan','Dengan hormat, saya ingin menyampaikan hal berikut: Kebersihan toilet perlu ditingkatkan. Mohon ditindaklanjuti. Terima kasih atas perhatiannya.',NULL,'new','normal',NULL,NULL,'2026-11-03 09:01:28','2026-11-11 09:01:28'),
(2,'ADU-2611-0002','Candra Permata','pelapor1@contoh.test','08194494094','Keuangan','Pertanyaan jadwal pembayaran SPP','Dengan hormat, saya ingin menyampaikan hal berikut: Pertanyaan jadwal pembayaran SPP. Mohon ditindaklanjuti. Terima kasih atas perhatiannya.',NULL,'processing','normal',7,NULL,'2026-11-04 09:01:28','2026-11-11 09:01:28'),
(3,'ADU-2611-0003','Candra Permata','pelapor2@contoh.test','08197184479','Saran & Aspirasi','Saran penambahan kegiatan ekstrakurikuler','Dengan hormat, saya ingin menyampaikan hal berikut: Saran penambahan kegiatan ekstrakurikuler. Mohon ditindaklanjuti. Terima kasih atas perhatiannya.',NULL,'resolved','normal',7,'2026-11-09 09:01:28','2026-11-05 09:01:28','2026-11-11 09:01:28'),
(4,'ADU-2611-0004','Naufal Maharani','pelapor3@contoh.test','08198002395','PPDB','Kesulitan mengunggah dokumen PPDB','Dengan hormat, saya ingin menyampaikan hal berikut: Kesulitan mengunggah dokumen PPDB. Mohon ditindaklanjuti. Terima kasih atas perhatiannya.',NULL,'resolved','normal',7,'2026-11-09 09:01:28','2026-11-06 09:01:28','2026-11-11 09:01:28'),
(5,'ADU-2611-0005','Taufik Utami','pelapor4@contoh.test','08195408066','Layanan','Laporan kehilangan barang di kelas','Dengan hormat, saya ingin menyampaikan hal berikut: Laporan kehilangan barang di kelas. Mohon ditindaklanjuti. Terima kasih atas perhatiannya.',NULL,'new','high',NULL,NULL,'2026-11-07 09:01:28','2026-11-11 09:01:28'),
(6,'ADU-2611-0006','Gilang Maharani','pelapor5@contoh.test','08193392757','Akademik','Permohonan surat keterangan','Dengan hormat, saya ingin menyampaikan hal berikut: Permohonan surat keterangan. Mohon ditindaklanjuti. Terima kasih atas perhatiannya.',NULL,'processing','normal',7,NULL,'2026-11-08 09:01:28','2026-11-11 09:01:28'),
(7,'ADU-2611-0007','Joko Utami','pelapor6@contoh.test','08196243333','Saran & Aspirasi','Apresiasi untuk guru piket','Dengan hormat, saya ingin menyampaikan hal berikut: Apresiasi untuk guru piket. Mohon ditindaklanjuti. Terima kasih atas perhatiannya.',NULL,'resolved','normal',7,'2026-11-09 09:01:28','2026-11-09 09:01:28','2026-11-11 09:01:28'),
(8,'ADU-2611-0008','Gilang Kusuma','pelapor7@contoh.test','08199688616','Layanan','Kantin kurang variasi menu sehat','Dengan hormat, saya ingin menyampaikan hal berikut: Kantin kurang variasi menu sehat. Mohon ditindaklanjuti. Terima kasih atas perhatiannya.',NULL,'new','normal',NULL,NULL,'2026-11-10 09:01:28','2026-11-11 09:01:28');
/*!40000 ALTER TABLE `complaints` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `counters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `counters` (
  `key` varchar(100) NOT NULL,
  `value` bigint(20) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `counters` WRITE;
/*!40000 ALTER TABLE `counters` DISABLE KEYS */;
INSERT INTO `counters` VALUES
('ADU-2611',8),
('INV-202611',162),
('KWT-202611',125),
('nis-2024',68),
('nis-2025',67),
('nis-2026',71),
('nis-2027',1),
('PJM-2611',12),
('ppdb-2027',62);
/*!40000 ALTER TABLE `counters` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `document_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `document_types` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT 1,
  `track_id` bigint(20) unsigned DEFAULT NULL,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `document_types_track_id_foreign` (`track_id`),
  CONSTRAINT `document_types_track_id_foreign` FOREIGN KEY (`track_id`) REFERENCES `ppdb_tracks` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `document_types` WRITE;
/*!40000 ALTER TABLE `document_types` DISABLE KEYS */;
INSERT INTO `document_types` VALUES
(1,'Kartu Keluarga (KK)','Pindai/foto berwarna, terbaca jelas',1,NULL,1,1,'2026-11-11 09:00:55','2026-11-11 09:00:55'),
(2,'Akta Kelahiran','Pindai/foto berwarna',1,NULL,2,1,'2026-11-11 09:00:55','2026-11-11 09:00:55'),
(3,'Ijazah / Surat Keterangan Lulus','Boleh SKL sementara bila ijazah belum terbit',1,NULL,3,1,'2026-11-11 09:00:55','2026-11-11 09:00:55'),
(4,'Rapor Semester 1–5','Gabungkan menjadi satu berkas PDF',1,NULL,4,1,'2026-11-11 09:00:55','2026-11-11 09:00:55'),
(5,'Pas Foto 3×4','Latar polos, berwarna',1,NULL,5,1,'2026-11-11 09:00:55','2026-11-11 09:00:55'),
(6,'Sertifikat Prestasi','Sertifikat/piagam juara minimal tingkat kecamatan',1,1,6,1,'2026-11-11 09:00:55','2026-11-11 09:00:55'),
(7,'Surat Keterangan Domisili','Dari kelurahan/RT-RW (untuk verifikasi jarak)',0,2,7,1,'2026-11-11 09:00:55','2026-11-11 09:00:55'),
(8,'Kartu KIP / KKS / SKTM','Bukti keluarga kurang mampu',1,3,8,1,'2026-11-11 09:00:55','2026-11-11 09:00:55');
/*!40000 ALTER TABLE `document_types` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `downloads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `downloads` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(60) NOT NULL DEFAULT 'Umum',
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `file` varchar(255) NOT NULL,
  `file_ext` varchar(10) DEFAULT NULL,
  `file_size` bigint(20) unsigned NOT NULL DEFAULT 0,
  `downloads_count` int(10) unsigned NOT NULL DEFAULT 0,
  `is_public` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `downloads` WRITE;
/*!40000 ALTER TABLE `downloads` DISABLE KEYS */;
INSERT INTO `downloads` VALUES
(1,'Formulir','Formulir Pendaftaran PPDB','Formulir pendaftaran cadangan (offline).','downloads/formulir-pendaftaran-ppdb.pdf','pdf',877722,297,1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(2,'Panduan','Panduan PPDB Online','Langkah-langkah mendaftar PPDB online.','downloads/panduan-ppdb-online.pdf','pdf',877719,189,1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(3,'Kalender & Jadwal','Kalender Akademik','Kalender kegiatan satu tahun ajaran.','downloads/kalender-akademik.pdf','pdf',877718,365,1,'2026-11-11 09:01:25','2026-11-11 09:01:25'),
(4,'Pengumuman Resmi','Tata Tertib Siswa','Aturan dan tata tertib peserta didik.','downloads/tata-tertib-siswa.pdf','pdf',877718,89,1,'2026-11-11 09:01:25','2026-11-11 09:01:25'),
(5,'Umum','Brosur Sekolah','Informasi ringkas sekolah.','downloads/brosur-sekolah.pdf','pdf',877711,91,1,'2026-11-11 09:01:25','2026-11-11 09:01:25'),
(6,'Formulir','Formulir Surat Izin','Surat izin tidak masuk sekolah.','downloads/formulir-surat-izin.pdf','pdf',877718,113,1,'2026-11-11 09:01:25','2026-11-11 09:01:25');
/*!40000 ALTER TABLE `downloads` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(30) NOT NULL DEFAULT 'kegiatan',
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `start_time` varchar(5) DEFAULT NULL,
  `end_time` varchar(5) DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `is_public` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `events_start_date_index` (`start_date`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `events` WRITE;
/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES
(1,'Penilaian Akhir Semester','Agenda resmi sekolah.','ujian','2026-11-18','2026-11-23',NULL,NULL,'Sekolah',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(2,'Rapat Orang Tua / Wali Murid','Agenda resmi sekolah.','rapat','2026-11-14',NULL,'08:00','12:00','Sekolah',0,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(3,'Peringatan Hari Guru Nasional','Agenda resmi sekolah.','kegiatan','2026-11-25',NULL,'08:00','12:00','Sekolah',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(4,'Libur Semester Ganjil','Agenda resmi sekolah.','libur','2026-12-16','2026-12-30',NULL,NULL,'Sekolah',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(5,'Pembagian Rapor','Agenda resmi sekolah.','akademik','2026-12-11',NULL,'08:00','12:00','Sekolah',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(6,'Class Meeting','Agenda resmi sekolah.','kegiatan','2026-12-01','2026-12-03',NULL,NULL,'Sekolah',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(7,'Sosialisasi PPDB ke SMP','Agenda resmi sekolah.','ppdb','2026-11-21',NULL,'08:00','12:00','Sekolah',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(8,'Workshop Guru','Agenda resmi sekolah.','akademik','2026-11-07',NULL,'08:00','12:00','Sekolah',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(9,'Upacara Bendera','Agenda resmi sekolah.','kegiatan','2026-11-12',NULL,'08:00','12:00','Sekolah',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(10,'Tryout Persiapan Kuliah Kelas XII','Agenda resmi sekolah.','ujian','2026-11-28',NULL,'08:00','12:00','Sekolah',1,'2026-11-11 09:01:24','2026-11-11 09:01:24');
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `extracurriculars`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `extracurriculars` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `category` varchar(40) NOT NULL DEFAULT 'Umum',
  `description` text DEFAULT NULL,
  `schedule` varchar(120) DEFAULT NULL,
  `coach` varchar(120) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `extracurriculars` WRITE;
/*!40000 ALTER TABLE `extracurriculars` DISABLE KEYS */;
INSERT INTO `extracurriculars` VALUES
(1,'Pramuka','Kepemimpinan','Kegiatan Pramuka untuk mengembangkan minat, bakat, dan karakter siswa.','Jumat 15.30–17.00','Surya Wijaya, S.Pd.','extracurriculars/tent-tree-emerald-30.svg',0,1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(2,'Paskibra','Kepemimpinan','Kegiatan Paskibra untuk mengembangkan minat, bakat, dan karakter siswa.','Rabu 15.30–17.00','Laila Fitriani, S.S.','extracurriculars/flag-indigo-31.svg',1,1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(3,'Basket','Olahraga','Kegiatan Basket untuk mengembangkan minat, bakat, dan karakter siswa.','Selasa & Kamis 15.30','Surya Wijaya, S.Pd.','extracurriculars/dumbbell-amber-32.svg',2,1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(4,'Futsal','Olahraga','Kegiatan Futsal untuk mengembangkan minat, bakat, dan karakter siswa.','Senin 15.30','Doni Firmansyah, S.Kom.','extracurriculars/trophy-rose-33.svg',3,1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(5,'Paduan Suara','Seni & Budaya','Kegiatan Paduan Suara untuk mengembangkan minat, bakat, dan karakter siswa.','Rabu 15.30','Laila Fitriani, S.S.','extracurriculars/music-sky-34.svg',4,1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(6,'Karya Ilmiah Remaja','Akademik','Kegiatan Karya Ilmiah Remaja untuk mengembangkan minat, bakat, dan karakter siswa.','Kamis 15.30','Winda Lestari, S.Sn.','extracurriculars/microscope-violet-35.svg',5,1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(7,'Robotik','Teknologi','Kegiatan Robotik untuk mengembangkan minat, bakat, dan karakter siswa.','Sabtu 08.00','Surya Wijaya, S.Pd.','extracurriculars/cpu-teal-36.svg',6,1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(8,'Teater','Seni & Budaya','Kegiatan Teater untuk mengembangkan minat, bakat, dan karakter siswa.','Jumat 15.30','Winda Lestari, S.Sn.','extracurriculars/palette-amber-37.svg',7,1,'2026-11-11 09:01:24','2026-11-11 09:01:24');
/*!40000 ALTER TABLE `extracurriculars` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `facilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `facilities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `icon` varchar(40) NOT NULL DEFAULT 'building-2',
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `facilities` WRITE;
/*!40000 ALTER TABLE `facilities` DISABLE KEYS */;
INSERT INTO `facilities` VALUES
(1,'Laboratorium Sains','Laboratorium fisika, kimia, dan biologi dengan peralatan lengkap.','facilities/flask-conical-emerald-20.svg','flask-conical',0,1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(2,'Perpustakaan Digital','Ribuan koleksi cetak dan ruang baca nyaman ber-AC.','facilities/library-indigo-21.svg','library',1,1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(3,'Laboratorium Komputer','Komputer terbaru dan akses internet cepat.','facilities/monitor-sky-22.svg','monitor',2,1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(4,'Lapangan Olahraga','Lapangan basket, futsal, dan voli.','facilities/dumbbell-amber-23.svg','dumbbell',3,1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(5,'Masjid Sekolah','Tempat ibadah yang luas dan bersih.','facilities/church-teal-24.svg','church',4,1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(6,'Kantin Sehat','Menyediakan makanan bergizi dan higienis.','facilities/utensils-rose-25.svg','utensils',5,1,'2026-11-11 09:01:24','2026-11-11 09:01:24');
/*!40000 ALTER TABLE `facilities` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `galleries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `galleries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `cover` varchar(255) DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `galleries` WRITE;
/*!40000 ALTER TABLE `galleries` DISABLE KEYS */;
INSERT INTO `galleries` VALUES
(1,'Upacara Hari Kemerdekaan','Dokumentasi kegiatan upacara hari kemerdekaan.',NULL,'2026-11-06',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(2,'Pentas Seni Tahunan','Dokumentasi kegiatan pentas seni tahunan.',NULL,'2026-10-17',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(3,'Kunjungan Museum','Dokumentasi kegiatan kunjungan museum.',NULL,'2026-09-27',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(4,'Pekan Olahraga Sekolah','Dokumentasi kegiatan pekan olahraga sekolah.',NULL,'2026-09-07',1,'2026-11-11 09:01:24','2026-11-11 09:01:24');
/*!40000 ALTER TABLE `galleries` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `gallery_photos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `gallery_photos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `gallery_id` bigint(20) unsigned NOT NULL,
  `image` varchar(255) NOT NULL,
  `caption` varchar(200) DEFAULT NULL,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `gallery_photos_gallery_id_foreign` (`gallery_id`),
  CONSTRAINT `gallery_photos_gallery_id_foreign` FOREIGN KEY (`gallery_id`) REFERENCES `galleries` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `gallery_photos` WRITE;
/*!40000 ALTER TABLE `gallery_photos` DISABLE KEYS */;
INSERT INTO `gallery_photos` VALUES
(1,1,'galleries/flag-indigo-51.svg','Momen 1 — Upacara Hari Kemerdekaan',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(2,1,'galleries/flag-amber-52.svg','Momen 2 — Upacara Hari Kemerdekaan',2,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(3,1,'galleries/flag-rose-53.svg','Momen 3 — Upacara Hari Kemerdekaan',3,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(4,1,'galleries/flag-sky-54.svg','Momen 4 — Upacara Hari Kemerdekaan',4,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(5,1,'galleries/flag-teal-55.svg','Momen 5 — Upacara Hari Kemerdekaan',5,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(6,1,'galleries/flag-violet-56.svg','Momen 6 — Upacara Hari Kemerdekaan',6,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(7,2,'galleries/music-amber-61.svg','Momen 1 — Pentas Seni Tahunan',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(8,2,'galleries/music-rose-62.svg','Momen 2 — Pentas Seni Tahunan',2,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(9,2,'galleries/music-sky-63.svg','Momen 3 — Pentas Seni Tahunan',3,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(10,2,'galleries/music-teal-64.svg','Momen 4 — Pentas Seni Tahunan',4,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(11,2,'galleries/music-violet-65.svg','Momen 5 — Pentas Seni Tahunan',5,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(12,2,'galleries/music-emerald-66.svg','Momen 6 — Pentas Seni Tahunan',6,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(13,3,'galleries/microscope-rose-71.svg','Momen 1 — Kunjungan Museum',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(14,3,'galleries/microscope-sky-72.svg','Momen 2 — Kunjungan Museum',2,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(15,3,'galleries/microscope-teal-73.svg','Momen 3 — Kunjungan Museum',3,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(16,3,'galleries/microscope-violet-74.svg','Momen 4 — Kunjungan Museum',4,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(17,3,'galleries/microscope-emerald-75.svg','Momen 5 — Kunjungan Museum',5,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(18,3,'galleries/microscope-indigo-76.svg','Momen 6 — Kunjungan Museum',6,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(19,4,'galleries/dumbbell-sky-81.svg','Momen 1 — Pekan Olahraga Sekolah',1,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(20,4,'galleries/dumbbell-teal-82.svg','Momen 2 — Pekan Olahraga Sekolah',2,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(21,4,'galleries/dumbbell-violet-83.svg','Momen 3 — Pekan Olahraga Sekolah',3,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(22,4,'galleries/dumbbell-emerald-84.svg','Momen 4 — Pekan Olahraga Sekolah',4,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(23,4,'galleries/dumbbell-indigo-85.svg','Momen 5 — Pekan Olahraga Sekolah',5,'2026-11-11 09:01:24','2026-11-11 09:01:24'),
(24,4,'galleries/dumbbell-amber-86.svg','Momen 6 — Pekan Olahraga Sekolah',6,'2026-11-11 09:01:24','2026-11-11 09:01:24');
/*!40000 ALTER TABLE `gallery_photos` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `issued_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `issued_documents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(60) NOT NULL,
  `type` varchar(40) NOT NULL,
  `title` varchar(200) NOT NULL,
  `student_id` bigint(20) unsigned DEFAULT NULL,
  `applicant_id` bigint(20) unsigned DEFAULT NULL,
  `teacher_id` bigint(20) unsigned DEFAULT NULL,
  `issued_at` date NOT NULL,
  `issued_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `issued_documents_number_unique` (`number`),
  KEY `issued_documents_student_id_foreign` (`student_id`),
  KEY `issued_documents_applicant_id_foreign` (`applicant_id`),
  KEY `issued_documents_teacher_id_foreign` (`teacher_id`),
  KEY `issued_documents_issued_by_foreign` (`issued_by`),
  KEY `issued_documents_type_index` (`type`),
  CONSTRAINT `issued_documents_applicant_id_foreign` FOREIGN KEY (`applicant_id`) REFERENCES `applicants` (`id`) ON DELETE SET NULL,
  CONSTRAINT `issued_documents_issued_by_foreign` FOREIGN KEY (`issued_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `issued_documents_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE SET NULL,
  CONSTRAINT `issued_documents_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `issued_documents` WRITE;
/*!40000 ALTER TABLE `issued_documents` DISABLE KEYS */;
INSERT INTO `issued_documents` VALUES
(1,'421.3/001/KET/SCN/XI/2026','active','Surat Keterangan Siswa Aktif',1,NULL,NULL,'2026-11-11',6,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(2,'421.3/002/KET/SCN/XI/2026','active','Surat Keterangan Siswa Aktif',2,NULL,NULL,'2026-11-06',6,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(3,'421.3/003/KET/SCN/XI/2026','active','Surat Keterangan Siswa Aktif',3,NULL,NULL,'2026-11-01',6,'2026-11-11 09:01:28','2026-11-11 09:01:28');
/*!40000 ALTER TABLE `issued_documents` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `loans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `loans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `loan_no` varchar(30) NOT NULL,
  `book_id` bigint(20) unsigned NOT NULL,
  `borrower_type` varchar(10) NOT NULL DEFAULT 'student',
  `student_id` bigint(20) unsigned DEFAULT NULL,
  `teacher_id` bigint(20) unsigned DEFAULT NULL,
  `loan_date` date NOT NULL,
  `due_date` date NOT NULL,
  `returned_at` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'borrowed',
  `fine` decimal(12,2) NOT NULL DEFAULT 0.00,
  `fine_paid` tinyint(1) NOT NULL DEFAULT 0,
  `renew_count` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `notes` varchar(250) DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `loans_loan_no_unique` (`loan_no`),
  KEY `loans_book_id_foreign` (`book_id`),
  KEY `loans_student_id_foreign` (`student_id`),
  KEY `loans_teacher_id_foreign` (`teacher_id`),
  KEY `loans_created_by_foreign` (`created_by`),
  KEY `loans_status_index` (`status`),
  CONSTRAINT `loans_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`),
  CONSTRAINT `loans_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `loans_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE SET NULL,
  CONSTRAINT `loans_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `loans` WRITE;
/*!40000 ALTER TABLE `loans` DISABLE KEYS */;
INSERT INTO `loans` VALUES
(1,'PJM-2611-0001',1,'student',1,NULL,'2026-10-28','2026-11-04',NULL,'borrowed',0.00,0,0,NULL,8,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(2,'PJM-2611-0002',2,'student',2,NULL,'2026-10-27','2026-11-03',NULL,'borrowed',0.00,0,0,NULL,8,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(3,'PJM-2611-0003',3,'student',3,NULL,'2026-10-26','2026-11-02',NULL,'borrowed',0.00,0,0,NULL,8,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(4,'PJM-2611-0004',4,'student',4,NULL,'2026-10-25','2026-11-01',NULL,'borrowed',0.00,0,0,NULL,8,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(5,'PJM-2611-0005',5,'student',5,NULL,'2026-11-09','2026-11-16',NULL,'borrowed',0.00,0,0,NULL,8,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(6,'PJM-2611-0006',6,'student',6,NULL,'2026-11-06','2026-11-13',NULL,'borrowed',0.00,0,0,NULL,8,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(7,'PJM-2611-0007',7,'student',7,NULL,'2026-11-10','2026-11-17',NULL,'borrowed',0.00,0,0,NULL,8,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(8,'PJM-2611-0008',8,'student',8,NULL,'2026-11-09','2026-11-16',NULL,'borrowed',0.00,0,0,NULL,8,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(9,'PJM-2611-0009',9,'student',9,NULL,'2026-11-05','2026-11-12','2026-11-11','returned',0.00,1,0,NULL,8,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(10,'PJM-2611-0010',10,'student',10,NULL,'2026-11-09','2026-11-16','2026-11-11','returned',0.00,1,0,NULL,8,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(11,'PJM-2611-0011',11,'student',11,NULL,'2026-11-09','2026-11-16','2026-11-11','returned',0.00,1,0,NULL,8,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(12,'PJM-2611-0012',12,'student',12,NULL,'2026-11-07','2026-11-14','2026-11-11','returned',0.00,1,0,NULL,8,'2026-11-11 09:01:28','2026-11-11 09:01:28');
/*!40000 ALTER TABLE `loans` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `majors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `majors` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `color` varchar(20) NOT NULL DEFAULT 'emerald',
  `icon` varchar(40) NOT NULL DEFAULT 'book-open',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `majors_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `majors` WRITE;
/*!40000 ALTER TABLE `majors` DISABLE KEYS */;
INSERT INTO `majors` VALUES
(1,'MIPA','Matematika dan Ilmu Pengetahuan Alam','Fokus pada matematika, fisika, kimia, dan biologi untuk persiapan sains, teknologi, dan kesehatan.','emerald','cpu',1,'2026-11-11 09:00:55','2026-11-11 09:00:55'),
(2,'IPS','Ilmu Pengetahuan Sosial','Mendalami ekonomi, sosiologi, geografi, dan sejarah untuk bidang sosial, bisnis, dan hukum.','amber','scale',1,'2026-11-11 09:00:55','2026-11-11 09:00:55'),
(3,'BAHASA','Bahasa dan Budaya','Mengasah kemampuan bahasa, sastra, dan budaya untuk komunikasi, media, dan diplomasi.','rose','book-open',1,'2026-11-11 09:00:55','2026-11-11 09:00:55');
/*!40000 ALTER TABLE `majors` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_01_01_000100_create_core_and_academic_tables',1),
(5,'2026_01_01_000200_create_ppdb_and_finance_tables',1),
(6,'2026_01_01_000300_create_content_and_office_tables',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `slug` varchar(160) NOT NULL,
  `content` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `show_in_menu` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `seo_title` varchar(160) DEFAULT NULL,
  `seo_description` varchar(300) DEFAULT NULL,
  `seo_keywords` varchar(300) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pages_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES
(1,'Profil Sekolah','profil-sekolah','<h2>Tentang Kami</h2><p>SMA Cendekia Nusantara adalah sekolah menengah atas yang berkomitmen mencetak lulusan cerdas, berkarakter, dan berdaya saing. Kami memadukan kurikulum nasional dengan penguatan literasi, numerasi, teknologi, serta pendidikan karakter.</p><h3>Keunggulan</h3><ul><li>Guru profesional dan bersertifikat pendidik</li><li>Laboratorium sains dan komputer yang lengkap</li><li>Program ekstrakurikuler beragam</li><li>Bimbingan karier dan persiapan perguruan tinggi</li></ul>',NULL,1,1,1,NULL,'Halaman Profil Sekolah SMA Cendekia Nusantara.','profil sekolah, sekolah, sma cendekia nusantara','2026-11-11 09:00:56','2026-11-11 09:00:56'),
(2,'Visi & Misi','visi-misi','<h2>Visi</h2><p>Menjadi sekolah unggul yang melahirkan generasi cerdas, berkarakter, dan berdaya saing global.</p><h2>Misi</h2><ol><li>Menyelenggarakan pembelajaran yang aktif, kreatif, dan menyenangkan.</li><li>Menanamkan nilai integritas, disiplin, dan kepedulian sosial.</li><li>Mengembangkan bakat dan prestasi akademik maupun non-akademik.</li><li>Mewujudkan lingkungan sekolah yang bersih, aman, dan ramah.</li></ol>',NULL,1,1,2,NULL,'Halaman Visi & Misi SMA Cendekia Nusantara.','visi & misi, sekolah, sma cendekia nusantara','2026-11-11 09:00:56','2026-11-11 09:00:56'),
(3,'Sejarah Sekolah','sejarah','<h2>Perjalanan Kami</h2><p>Sekolah ini berdiri pada tahun 1998 atas dorongan masyarakat yang menginginkan pendidikan menengah berkualitas di wilayahnya. Dari beberapa ruang kelas sederhana, kini tumbuh menjadi sekolah dengan fasilitas modern dan ribuan alumni yang berkiprah di berbagai bidang.</p>',NULL,1,1,3,NULL,'Halaman Sejarah Sekolah SMA Cendekia Nusantara.','sejarah sekolah, sekolah, sma cendekia nusantara','2026-11-11 09:00:56','2026-11-11 09:00:56'),
(4,'Struktur Organisasi','struktur-organisasi','<h2>Struktur Organisasi</h2><p>Kepala sekolah dibantu oleh wakil kepala sekolah bidang kurikulum, kesiswaan, sarana prasarana, dan humas, serta koordinator tata usaha dan perpustakaan. Daftar lengkap guru dan staf dapat dilihat pada halaman Guru & Staf.</p>',NULL,1,1,4,NULL,'Halaman Struktur Organisasi SMA Cendekia Nusantara.','struktur organisasi, sekolah, sma cendekia nusantara','2026-11-11 09:00:56','2026-11-11 09:00:56');
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `payment_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_types` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `kind` varchar(20) NOT NULL DEFAULT 'other',
  `amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payment_types_code_unique` (`code`),
  KEY `payment_types_kind_index` (`kind`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `payment_types` WRITE;
/*!40000 ALTER TABLE `payment_types` DISABLE KEYS */;
INSERT INTO `payment_types` VALUES
(1,'PPDB-DAFTAR','Biaya Pendaftaran PPDB','registration',0.00,'Dibuat otomatis saat pendaftar mengirim formulir (nominal mengikuti gelombang).',1,'2026-11-11 09:00:55','2026-11-11 09:00:55'),
(2,'PPDB-ULANG','Biaya Daftar Ulang','reregistration',0.00,'Dibuat otomatis setelah pengumuman bagi yang diterima (nominal mengikuti gelombang).',1,'2026-11-11 09:00:55','2026-11-11 09:00:55'),
(3,'SPP','SPP Bulanan','tuition',250000.00,'Iuran pembinaan bulanan.',1,'2026-11-11 09:00:55','2026-11-11 09:00:55'),
(4,'SERAGAM','Paket Seragam','other',850000.00,'Seragam sekolah satu paket.',1,'2026-11-11 09:00:55','2026-11-11 09:00:55'),
(5,'KEGIATAN','Iuran Kegiatan Siswa','other',150000.00,'Kegiatan OSIS, study tour, dan lainnya.',1,'2026-11-11 09:00:55','2026-11-11 09:00:55');
/*!40000 ALTER TABLE `payment_types` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `invoice_no` varchar(30) NOT NULL,
  `payment_type_id` bigint(20) unsigned NOT NULL,
  `applicant_id` bigint(20) unsigned DEFAULT NULL,
  `student_id` bigint(20) unsigned DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `amount` decimal(14,2) NOT NULL,
  `method` varchar(20) DEFAULT NULL,
  `bank_account_id` bigint(20) unsigned DEFAULT NULL,
  `sender_name` varchar(120) DEFAULT NULL,
  `proof` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'unpaid',
  `due_date` date DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `receipt_no` varchar(30) DEFAULT NULL,
  `verified_by` bigint(20) unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `note` varchar(300) DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_invoice_no_unique` (`invoice_no`),
  UNIQUE KEY `payments_receipt_no_unique` (`receipt_no`),
  KEY `payments_payment_type_id_foreign` (`payment_type_id`),
  KEY `payments_applicant_id_foreign` (`applicant_id`),
  KEY `payments_student_id_foreign` (`student_id`),
  KEY `payments_bank_account_id_foreign` (`bank_account_id`),
  KEY `payments_verified_by_foreign` (`verified_by`),
  KEY `payments_created_by_foreign` (`created_by`),
  KEY `payments_status_index` (`status`),
  CONSTRAINT `payments_applicant_id_foreign` FOREIGN KEY (`applicant_id`) REFERENCES `applicants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payments_bank_account_id_foreign` FOREIGN KEY (`bank_account_id`) REFERENCES `bank_accounts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `payments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `payments_payment_type_id_foreign` FOREIGN KEY (`payment_type_id`) REFERENCES `payment_types` (`id`),
  CONSTRAINT `payments_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payments_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=163 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES
(1,'INV-202611-0001',1,1,207,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Kevin Purnama','payments/Vc1HhwWsQR9n.png','paid','2026-10-06','2026-09-29 05:04:00','KWT-202611-0001',5,'2026-09-30 00:04:00',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:01:23'),
(2,'INV-202611-0002',1,2,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Wahyu Saputra','payments/vSPwmu5o7xfZ.png','paid','2026-10-06','2026-09-28 07:19:00','KWT-202611-0002',5,'2026-09-29 02:19:00',NULL,NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(3,'INV-202611-0003',1,3,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Daffa Nugraha','payments/BFhxJTfPmwbw.png','paid','2026-10-06','2026-09-12 06:21:00','KWT-202611-0003',5,'2026-09-13 01:21:00',NULL,NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(4,'INV-202611-0004',1,4,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Yasmin Santoso','payments/34GyzUzvA5yH.png','paid','2026-10-06','2026-09-12 16:24:00','KWT-202611-0004',5,'2026-09-13 11:24:00',NULL,NULL,'2026-11-11 09:01:01','2026-11-11 09:01:01'),
(5,'INV-202611-0005',1,5,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Zahra Hidayat','payments/CbaSiqZuVtSb.png','paid','2026-10-06','2026-09-27 16:16:00','KWT-202611-0005',5,'2026-09-28 11:16:00',NULL,NULL,'2026-11-11 09:01:01','2026-11-11 09:01:01'),
(6,'INV-202611-0006',1,6,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Aldi Saputra','payments/9IEs2cq9kAjA.png','paid','2026-10-06','2026-09-12 15:36:00','KWT-202611-0006',5,'2026-09-13 10:36:00',NULL,NULL,'2026-11-11 09:01:01','2026-11-11 09:01:01'),
(7,'INV-202611-0007',1,7,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Wulan Santoso','payments/evxY8QvDCoza.png','paid','2026-10-06','2026-09-24 14:22:00','KWT-202611-0007',5,'2026-09-25 09:22:00',NULL,NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(8,'INV-202611-0008',1,8,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Dimas Saputra','payments/SjN5IPeKUxTP.png','paid','2026-10-06','2026-09-13 15:29:00','KWT-202611-0008',5,'2026-09-14 10:29:00',NULL,NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(9,'INV-202611-0009',1,9,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Dimas Purnama','payments/tMwvpVlx4Auw.png','paid','2026-10-06','2026-09-18 06:51:00','KWT-202611-0009',5,'2026-09-19 01:51:00',NULL,NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(10,'INV-202611-0010',1,10,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Lukman Setiawan','payments/i1R44Yc1DqbZ.png','paid','2026-10-06','2026-10-01 13:46:00','KWT-202611-0010',5,'2026-10-02 08:46:00',NULL,NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(11,'INV-202611-0011',1,11,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Citra Santoso','payments/8cucHu7fvcHw.png','paid','2026-10-06','2026-09-18 13:28:00','KWT-202611-0011',5,'2026-09-19 08:28:00',NULL,NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(12,'INV-202611-0012',1,12,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Kirana Purnama','payments/gUK3x8CNouk9.png','paid','2026-10-06','2026-10-04 18:02:00','KWT-202611-0012',5,'2026-10-05 13:02:00',NULL,NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(13,'INV-202611-0013',1,13,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Elsa Lestari','payments/kBUJsFTLhHyH.png','paid','2026-10-06','2026-09-25 18:50:00','KWT-202611-0013',5,'2026-09-26 13:50:00',NULL,NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(14,'INV-202611-0014',1,14,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Dimas Purnama','payments/DHIl18Cf3uEu.png','paid','2026-10-06','2026-09-12 16:42:00','KWT-202611-0014',5,'2026-09-13 11:42:00',NULL,NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(15,'INV-202611-0015',1,15,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Ulfa Purnama','payments/b42bk74K9oQm.png','paid','2026-10-06','2026-09-26 07:04:00','KWT-202611-0015',5,'2026-09-27 02:04:00',NULL,NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(16,'INV-202611-0016',1,16,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Lukman Syahputra','payments/WZVCCgJVYFlS.png','paid','2026-10-06','2026-09-30 08:48:00','KWT-202611-0016',5,'2026-10-01 03:48:00',NULL,NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(17,'INV-202611-0017',1,17,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Irfan Permata','payments/Fvh1SQY3wwlu.png','paid','2026-10-06','2026-09-26 15:31:00','KWT-202611-0017',5,'2026-09-27 10:31:00',NULL,NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(18,'INV-202611-0018',1,18,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Yasmin Setiawan','payments/6asAzx5Genzk.png','paid','2026-10-06','2026-09-13 12:24:00','KWT-202611-0018',5,'2026-09-14 07:24:00',NULL,NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(19,'INV-202611-0019',1,19,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Gilang Purnama','payments/DKY8Edo4hoie.png','paid','2026-10-06','2026-09-12 13:02:00','KWT-202611-0019',5,'2026-09-13 08:02:00',NULL,NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(20,'INV-202611-0020',1,20,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Gilang Wijaya','payments/Ffed5WRu9WIu.png','paid','2026-10-06','2026-09-26 05:58:00','KWT-202611-0020',5,'2026-09-27 00:58:00',NULL,NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(21,'INV-202611-0021',1,21,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Eko Kusuma','payments/536AMQg4i1Nx.png','paid','2026-10-06','2026-09-24 14:28:00','KWT-202611-0021',5,'2026-09-25 09:28:00',NULL,NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(22,'INV-202611-0022',1,22,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Fitri Lestari','payments/mzktutjgP9qJ.png','paid','2026-10-06','2026-09-17 14:04:00','KWT-202611-0022',5,'2026-09-18 09:04:00',NULL,NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(23,'INV-202611-0023',1,23,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Salsabila Permata','payments/ld4OHCARnBEF.png','paid','2026-11-25','2026-11-05 07:20:00','KWT-202611-0023',5,'2026-11-06 02:20:00',NULL,NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(24,'INV-202611-0024',1,24,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Fitri Permata','payments/ZYa6Tb79iVEB.png','paid','2026-11-25','2026-10-22 12:46:00','KWT-202611-0024',5,'2026-10-23 07:46:00',NULL,NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(25,'INV-202611-0025',1,25,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Putra Kurniawan','payments/RqC312L2XyIJ.png','paid','2026-11-25','2026-11-07 18:59:00','KWT-202611-0025',5,'2026-11-08 13:59:00',NULL,NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(26,'INV-202611-0026',1,26,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Citra Pratama','payments/MCuFhW2bwSx3.png','paid','2026-11-25','2026-11-08 08:17:00','KWT-202611-0026',5,'2026-11-09 03:17:00',NULL,NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(27,'INV-202611-0027',1,27,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Putri Syahputra','payments/q2lH9CSBlPpO.png','paid','2026-11-25','2026-10-30 10:31:00','KWT-202611-0027',5,'2026-10-31 05:31:00',NULL,NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(28,'INV-202611-0028',1,28,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Wahyu Nugraha','payments/T869z4Pj7kJi.png','paid','2026-11-25','2026-11-06 11:57:00','KWT-202611-0028',5,'2026-11-07 06:57:00',NULL,NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(29,'INV-202611-0029',1,29,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Maya Saputra','payments/jyGHTLEeHzYA.png','paid','2026-11-25','2026-10-26 14:57:00','KWT-202611-0029',5,'2026-10-27 09:57:00',NULL,NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(30,'INV-202611-0030',1,30,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Fitri Purnama','payments/FWzMMIbhclfa.png','paid','2026-11-25','2026-10-25 12:00:00','KWT-202611-0030',5,'2026-10-26 07:00:00',NULL,NULL,'2026-11-11 09:01:10','2026-11-11 09:01:10'),
(31,'INV-202611-0031',1,31,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Nabila Lestari','payments/ypN0NH4q3PEr.png','paid','2026-11-25','2026-10-30 07:17:00','KWT-202611-0031',5,'2026-10-31 02:17:00',NULL,NULL,'2026-11-11 09:01:10','2026-11-11 09:01:10'),
(32,'INV-202611-0032',1,32,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Yasmin Hidayat','payments/rjqJMtLUim5X.png','paid','2026-11-25','2026-10-28 10:16:00','KWT-202611-0032',5,'2026-10-29 05:16:00',NULL,NULL,'2026-11-11 09:01:10','2026-11-11 09:01:10'),
(33,'INV-202611-0033',1,33,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Zahra Syahputra','payments/JjadIudUvBrS.png','paid','2026-11-25','2026-10-31 17:07:00','KWT-202611-0033',5,'2026-11-01 12:07:00',NULL,NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(34,'INV-202611-0034',1,34,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Joko Santoso','payments/njElgHLJTNuH.png','paid','2026-11-25','2026-11-04 16:42:00','KWT-202611-0034',5,'2026-11-05 11:42:00',NULL,NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(35,'INV-202611-0035',1,35,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Daffa Permata','payments/3S7I7qm3dG5J.png','paid','2026-11-25','2026-11-03 10:45:00','KWT-202611-0035',5,'2026-11-04 05:45:00',NULL,NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(36,'INV-202611-0036',1,36,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Irfan Maharani','payments/2eWXauPgaJgl.png','paid','2026-11-25','2026-10-28 10:04:00','KWT-202611-0036',5,'2026-10-29 05:04:00',NULL,NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(37,'INV-202611-0037',1,37,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Eko Utami','payments/yib3wsk2wTV3.png','paid','2026-11-25','2026-10-24 16:25:00','KWT-202611-0037',5,'2026-10-25 11:25:00',NULL,NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(38,'INV-202611-0038',1,38,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Rizky Permata','payments/N20eXG6rtrri.png','paid','2026-11-25','2026-10-21 09:08:00','KWT-202611-0038',5,'2026-10-22 04:08:00',NULL,NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(39,'INV-202611-0039',1,39,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Indah Anggraini','payments/JwcbPMhJIvvg.png','paid','2026-11-25','2026-10-29 12:25:00','KWT-202611-0039',5,'2026-10-30 07:25:00',NULL,NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(40,'INV-202611-0040',1,40,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Bagas Utami','payments/kg5hK50k8SJo.png','paid','2026-11-25','2026-11-05 11:00:00','KWT-202611-0040',5,'2026-11-06 06:00:00',NULL,NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(41,'INV-202611-0041',1,41,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Muhammad Setiawan','payments/O44VYjjIHQTH.png','paid','2026-11-25','2026-10-31 08:32:00','KWT-202611-0041',5,'2026-11-01 03:32:00',NULL,NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(42,'INV-202611-0042',1,42,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Indah Permata','payments/ERUnZbEPlciK.png','paid','2026-11-25','2026-11-09 12:03:00','KWT-202611-0042',5,'2026-11-10 07:03:00',NULL,NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(43,'INV-202611-0043',1,43,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Rizky Anggraini','payments/bwX5Bk33h5Lw.png','paid','2026-11-25','2026-11-05 09:04:00','KWT-202611-0043',5,'2026-11-06 04:04:00',NULL,NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(44,'INV-202611-0044',1,44,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Candra Firmansyah','payments/U7e8AqONnJxE.png','paid','2026-11-25','2026-10-23 18:50:00','KWT-202611-0044',5,'2026-10-24 13:50:00',NULL,NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(45,'INV-202611-0045',1,45,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Jasmine Anggraini','payments/EnTivShKK3dn.png','paid','2026-11-25','2026-10-21 10:32:00','KWT-202611-0045',5,'2026-10-22 05:32:00',NULL,NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(46,'INV-202611-0046',1,46,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,NULL,NULL,NULL,NULL,'unpaid','2026-11-25',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(47,'INV-202611-0047',1,47,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Daffa Ramadhan','payments/U4SrZ5zIHu7K.png','paid','2026-11-25','2026-11-08 16:50:00','KWT-202611-0046',5,'2026-11-09 11:50:00',NULL,NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(48,'INV-202611-0048',1,48,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Rani Santoso','payments/YzThgJww0Zei.png','paid','2026-11-25','2026-10-26 11:07:00','KWT-202611-0047',5,'2026-10-27 06:07:00',NULL,NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(49,'INV-202611-0049',1,49,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Joko Nugraha','payments/GZAForSrBvEs.png','paid','2026-11-25','2026-11-10 07:53:00','KWT-202611-0048',5,'2026-11-11 02:53:00',NULL,NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(50,'INV-202611-0050',1,50,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Budi Purnama','payments/3v4zbGn0v9Q4.png','pending','2026-11-25','2026-10-25 16:54:00',NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(51,'INV-202611-0051',1,51,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Satria Saputra','payments/HsYLYcoqPbMY.png','paid','2026-11-25','2026-11-09 08:33:00','KWT-202611-0049',5,'2026-11-10 03:33:00',NULL,NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(52,'INV-202611-0052',1,52,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Fitri Syahputra','payments/1MmgAxTUqr9L.png','paid','2026-11-25','2026-10-29 10:04:00','KWT-202611-0050',5,'2026-10-30 05:04:00',NULL,NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(53,'INV-202611-0053',1,53,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Jasmine Maharani','payments/c8PvM23r5AQm.png','pending','2026-11-25','2026-10-25 17:03:00',NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(54,'INV-202611-0054',1,54,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Oky Rahmawati','payments/73a6h8MpyURS.png','paid','2026-11-25','2026-11-02 15:28:00','KWT-202611-0051',5,'2026-11-03 10:28:00',NULL,NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(55,'INV-202611-0055',1,55,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Budi Saputra','payments/S2nBcz6LtCw7.png','paid','2026-11-25','2026-11-05 10:46:00','KWT-202611-0052',5,'2026-11-06 05:46:00',NULL,NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(56,'INV-202611-0056',1,56,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Layla Kusuma','payments/iIPeK1vww9R3.png','pending','2026-11-25','2026-10-21 05:43:00',NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:18','2026-11-11 09:01:18'),
(57,'INV-202611-0057',1,57,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Ahmad Kusuma','payments/sLzEyVpTyXU4.png','paid','2026-11-25','2026-10-25 11:29:00','KWT-202611-0053',5,'2026-10-26 06:29:00',NULL,NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(58,'INV-202611-0058',1,58,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Nabila Rahmawati','payments/72dYcuE9Mm0E.png','paid','2026-11-25','2026-10-30 18:27:00','KWT-202611-0054',5,'2026-10-31 13:27:00',NULL,NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(59,'INV-202611-0059',1,59,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Candra Aprilia','payments/Fnlr7r5dNxl5.png','paid','2026-11-25','2026-11-02 17:04:00','KWT-202611-0055',5,'2026-11-03 12:04:00',NULL,NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(60,'INV-202611-0060',1,60,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Jasmine Maharani','payments/5vU6bfqZpXgT.png','paid','2026-11-25','2026-10-25 09:07:00','KWT-202611-0056',5,'2026-10-26 04:07:00',NULL,NULL,'2026-11-11 09:01:20','2026-11-11 09:01:20'),
(61,'INV-202611-0061',1,61,NULL,'Biaya pendaftaran PPDB Gelombang 1',150000.00,'transfer',1,'Dewi Anggraini','payments/8tmTJzDJ0yqO.png','paid','2026-11-25','2026-10-29 12:49:00','KWT-202611-0057',5,'2026-10-30 07:49:00',NULL,NULL,'2026-11-11 09:01:20','2026-11-11 09:01:20'),
(62,'INV-202611-0062',1,68,NULL,'Biaya pendaftaran PPDB Gelombang Prestasi Dini',150000.00,'transfer',1,'Aulia Rahma Putri','payments/JgbwN4sKsIcP.png','paid','2026-10-06','2026-09-15 10:54:00','KWT-202611-0058',5,'2026-09-16 05:54:00',NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(63,'INV-202611-0063',2,1,207,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,'tunai',NULL,NULL,NULL,'paid','2026-12-01','2026-11-08 09:01:23','KWT-202611-0059',5,'2026-11-08 09:01:23',NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:23'),
(64,'INV-202611-0064',2,2,NULL,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,NULL,NULL,NULL,NULL,'unpaid','2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(65,'INV-202611-0065',2,3,NULL,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,NULL,NULL,NULL,NULL,'unpaid','2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(66,'INV-202611-0066',2,4,NULL,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,NULL,NULL,NULL,NULL,'unpaid','2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(67,'INV-202611-0067',2,5,NULL,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,NULL,NULL,NULL,NULL,'unpaid','2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(68,'INV-202611-0068',2,6,NULL,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,NULL,NULL,NULL,NULL,'unpaid','2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(69,'INV-202611-0069',2,7,NULL,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,NULL,NULL,NULL,NULL,'unpaid','2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(70,'INV-202611-0070',2,8,NULL,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,NULL,NULL,NULL,NULL,'unpaid','2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(71,'INV-202611-0071',2,9,NULL,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,NULL,NULL,NULL,NULL,'unpaid','2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(72,'INV-202611-0072',2,10,NULL,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,NULL,NULL,NULL,NULL,'unpaid','2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(73,'INV-202611-0073',2,11,NULL,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,NULL,NULL,NULL,NULL,'unpaid','2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(74,'INV-202611-0074',2,12,NULL,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,NULL,NULL,NULL,NULL,'unpaid','2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(75,'INV-202611-0075',2,13,NULL,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,NULL,NULL,NULL,NULL,'unpaid','2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(76,'INV-202611-0076',2,14,NULL,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,NULL,NULL,NULL,NULL,'unpaid','2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(77,'INV-202611-0077',2,15,NULL,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,NULL,NULL,NULL,NULL,'unpaid','2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(78,'INV-202611-0078',2,16,NULL,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,NULL,NULL,NULL,NULL,'unpaid','2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(79,'INV-202611-0079',2,17,NULL,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,NULL,NULL,NULL,NULL,'unpaid','2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(80,'INV-202611-0080',2,21,NULL,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,NULL,NULL,NULL,NULL,'unpaid','2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(81,'INV-202611-0081',2,22,NULL,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,NULL,NULL,NULL,NULL,'unpaid','2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(82,'INV-202611-0082',2,68,NULL,'Biaya daftar ulang Gelombang Prestasi Dini',1500000.00,NULL,NULL,NULL,NULL,'unpaid','2026-12-01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(83,'INV-202611-0083',3,NULL,1,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0060',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(84,'INV-202611-0084',3,NULL,1,'SPP November 2026',250000.00,NULL,NULL,NULL,NULL,'unpaid','2026-11-20',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(85,'INV-202611-0085',3,NULL,2,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0061',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(86,'INV-202611-0086',3,NULL,2,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0062',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(87,'INV-202611-0087',3,NULL,3,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0063',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(88,'INV-202611-0088',3,NULL,3,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0064',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(89,'INV-202611-0089',3,NULL,4,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0065',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(90,'INV-202611-0090',3,NULL,4,'SPP November 2026',250000.00,NULL,NULL,NULL,NULL,'unpaid','2026-11-20',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(91,'INV-202611-0091',3,NULL,5,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0066',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(92,'INV-202611-0092',3,NULL,5,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0067',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(93,'INV-202611-0093',3,NULL,6,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0068',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(94,'INV-202611-0094',3,NULL,6,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0069',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(95,'INV-202611-0095',3,NULL,7,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0070',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(96,'INV-202611-0096',3,NULL,7,'SPP November 2026',250000.00,NULL,NULL,NULL,NULL,'unpaid','2026-11-20',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(97,'INV-202611-0097',3,NULL,8,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0071',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(98,'INV-202611-0098',3,NULL,8,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0072',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(99,'INV-202611-0099',3,NULL,9,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0073',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(100,'INV-202611-0100',3,NULL,9,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0074',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(101,'INV-202611-0101',3,NULL,10,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0075',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(102,'INV-202611-0102',3,NULL,10,'SPP November 2026',250000.00,NULL,NULL,NULL,NULL,'unpaid','2026-11-20',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(103,'INV-202611-0103',3,NULL,11,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0076',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(104,'INV-202611-0104',3,NULL,11,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0077',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(105,'INV-202611-0105',3,NULL,12,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0078',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(106,'INV-202611-0106',3,NULL,12,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0079',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(107,'INV-202611-0107',3,NULL,13,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0080',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(108,'INV-202611-0108',3,NULL,13,'SPP November 2026',250000.00,NULL,NULL,NULL,NULL,'unpaid','2026-11-20',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(109,'INV-202611-0109',3,NULL,14,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0081',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(110,'INV-202611-0110',3,NULL,14,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0082',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(111,'INV-202611-0111',3,NULL,15,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0083',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(112,'INV-202611-0112',3,NULL,15,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0084',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(113,'INV-202611-0113',3,NULL,16,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0085',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(114,'INV-202611-0114',3,NULL,16,'SPP November 2026',250000.00,NULL,NULL,NULL,NULL,'unpaid','2026-11-20',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(115,'INV-202611-0115',3,NULL,17,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0086',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(116,'INV-202611-0116',3,NULL,17,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0087',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(117,'INV-202611-0117',3,NULL,18,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0088',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(118,'INV-202611-0118',3,NULL,18,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0089',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(119,'INV-202611-0119',3,NULL,19,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0090',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(120,'INV-202611-0120',3,NULL,19,'SPP November 2026',250000.00,NULL,NULL,NULL,NULL,'unpaid','2026-11-20',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(121,'INV-202611-0121',3,NULL,20,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0091',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(122,'INV-202611-0122',3,NULL,20,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0092',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(123,'INV-202611-0123',3,NULL,21,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0093',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(124,'INV-202611-0124',3,NULL,21,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0094',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(125,'INV-202611-0125',3,NULL,22,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0095',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(126,'INV-202611-0126',3,NULL,22,'SPP November 2026',250000.00,NULL,NULL,NULL,NULL,'unpaid','2026-11-20',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(127,'INV-202611-0127',3,NULL,23,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0096',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(128,'INV-202611-0128',3,NULL,23,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0097',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(129,'INV-202611-0129',3,NULL,24,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0098',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(130,'INV-202611-0130',3,NULL,24,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0099',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(131,'INV-202611-0131',3,NULL,25,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0100',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(132,'INV-202611-0132',3,NULL,25,'SPP November 2026',250000.00,NULL,NULL,NULL,NULL,'unpaid','2026-11-20',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(133,'INV-202611-0133',3,NULL,26,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0101',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(134,'INV-202611-0134',3,NULL,26,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0102',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(135,'INV-202611-0135',3,NULL,27,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0103',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(136,'INV-202611-0136',3,NULL,27,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0104',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(137,'INV-202611-0137',3,NULL,28,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0105',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(138,'INV-202611-0138',3,NULL,28,'SPP November 2026',250000.00,NULL,NULL,NULL,NULL,'unpaid','2026-11-20',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(139,'INV-202611-0139',3,NULL,29,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0106',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(140,'INV-202611-0140',3,NULL,29,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0107',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(141,'INV-202611-0141',3,NULL,30,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0108',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(142,'INV-202611-0142',3,NULL,30,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0109',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(143,'INV-202611-0143',3,NULL,31,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0110',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(144,'INV-202611-0144',3,NULL,31,'SPP November 2026',250000.00,NULL,NULL,NULL,NULL,'unpaid','2026-11-20',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(145,'INV-202611-0145',3,NULL,32,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0111',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(146,'INV-202611-0146',3,NULL,32,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0112',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(147,'INV-202611-0147',3,NULL,33,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0113',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(148,'INV-202611-0148',3,NULL,33,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0114',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(149,'INV-202611-0149',3,NULL,34,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0115',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(150,'INV-202611-0150',3,NULL,34,'SPP November 2026',250000.00,NULL,NULL,NULL,NULL,'unpaid','2026-11-20',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(151,'INV-202611-0151',3,NULL,35,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0116',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(152,'INV-202611-0152',3,NULL,35,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0117',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(153,'INV-202611-0153',3,NULL,36,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0118',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(154,'INV-202611-0154',3,NULL,36,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0119',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(155,'INV-202611-0155',3,NULL,37,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0120',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(156,'INV-202611-0156',3,NULL,37,'SPP November 2026',250000.00,NULL,NULL,NULL,NULL,'unpaid','2026-11-20',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(157,'INV-202611-0157',3,NULL,38,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0121',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(158,'INV-202611-0158',3,NULL,38,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0122',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(159,'INV-202611-0159',3,NULL,39,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0123',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(160,'INV-202611-0160',3,NULL,39,'SPP November 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-11-20','2026-11-09 17:00:00','KWT-202611-0124',5,'2026-11-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(161,'INV-202611-0161',3,NULL,40,'SPP Oktober 2026',250000.00,'tunai',NULL,NULL,NULL,'paid','2026-10-20','2026-10-09 17:00:00','KWT-202611-0125',5,'2026-10-09 17:00:00',NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(162,'INV-202611-0162',3,NULL,40,'SPP November 2026',250000.00,NULL,NULL,NULL,NULL,'unpaid','2026-11-20',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `post_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `post_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `color` varchar(20) NOT NULL DEFAULT 'emerald',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `post_categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `post_categories` WRITE;
/*!40000 ALTER TABLE `post_categories` DISABLE KEYS */;
INSERT INTO `post_categories` VALUES
(1,'Berita','berita','emerald','2026-11-11 09:00:55','2026-11-11 09:00:55'),
(2,'Prestasi','prestasi','amber','2026-11-11 09:00:55','2026-11-11 09:00:55'),
(3,'Kegiatan','kegiatan','sky','2026-11-11 09:00:55','2026-11-11 09:00:55'),
(4,'Akademik','akademik','indigo','2026-11-11 09:00:55','2026-11-11 09:00:55'),
(5,'PPDB','ppdb','teal','2026-11-11 09:00:55','2026-11-11 09:00:55');
/*!40000 ALTER TABLE `post_categories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `posts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `type` varchar(20) NOT NULL DEFAULT 'berita',
  `title` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `excerpt` varchar(400) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `cover` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `author_id` bigint(20) unsigned DEFAULT NULL,
  `views` int(10) unsigned NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `seo_title` varchar(160) DEFAULT NULL,
  `seo_description` varchar(300) DEFAULT NULL,
  `seo_keywords` varchar(300) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `posts_slug_unique` (`slug`),
  KEY `posts_category_id_foreign` (`category_id`),
  KEY `posts_author_id_foreign` (`author_id`),
  KEY `posts_type_index` (`type`),
  KEY `posts_status_index` (`status`),
  CONSTRAINT `posts_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `posts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `post_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
INSERT INTO `posts` VALUES
(1,5,'pengumuman','PPDB Online 2027/2028 Resmi Dibuka','ppdb-online-20272028-resmi-dibuka','Pendaftaran peserta didik baru dibuka secara online. Simak jadwal, jalur, dan cara mendaftar.','<p>Pendaftaran peserta didik baru dibuka secara online. Simak jadwal, jalur, dan cara mendaftar.</p><p>Kegiatan ini diikuti dengan antusias oleh seluruh warga sekolah. Panitia berharap acara serupa dapat terus dilaksanakan untuk menumbuhkan semangat belajar, kebersamaan, dan prestasi.</p><h2>Rincian Kegiatan</h2><ul><li>Pembukaan dan sambutan kepala sekolah</li><li>Rangkaian kegiatan inti bersama siswa dan guru</li><li>Dokumentasi dan evaluasi</li></ul><p>Informasi lanjutan dapat dilihat pada halaman agenda dan pengumuman resmi sekolah. Terima kasih atas dukungan seluruh pihak.</p>','posts/sparkles-teal-10.svg','published','2026-11-10 09:01:23',7,780,0,'PPDB Online 2027/2028 Resmi Dibuka','Pendaftaran peserta didik baru dibuka secara online. Simak jadwal, jalur, dan cara mendaftar. SMA Cendekia Nusantara.','sekolah, ppdb, sma cendekia nusantara','2026-11-11 09:01:23','2026-11-11 09:01:23'),
(2,2,'berita','Tim Olimpiade Sains Raih Medali Emas Tingkat Provinsi','tim-olimpiade-sains-raih-medali-emas-tingkat-provinsi','Tiga siswa kami membawa pulang medali emas pada Olimpiade Sains tingkat provinsi.','<p>Tiga siswa kami membawa pulang medali emas pada Olimpiade Sains tingkat provinsi.</p><p>Kegiatan ini diikuti dengan antusias oleh seluruh warga sekolah. Panitia berharap acara serupa dapat terus dilaksanakan untuk menumbuhkan semangat belajar, kebersamaan, dan prestasi.</p><h2>Rincian Kegiatan</h2><ul><li>Pembukaan dan sambutan kepala sekolah</li><li>Rangkaian kegiatan inti bersama siswa dan guru</li><li>Dokumentasi dan evaluasi</li></ul><p>Informasi lanjutan dapat dilihat pada halaman agenda dan pengumuman resmi sekolah. Terima kasih atas dukungan seluruh pihak.</p>','posts/trophy-amber-11.svg','published','2026-11-07 09:01:23',7,119,1,'Tim Olimpiade Sains Raih Medali Emas Tingkat Provinsi','Tiga siswa kami membawa pulang medali emas pada Olimpiade Sains tingkat provinsi. SMA Cendekia Nusantara.','sekolah, prestasi, sma cendekia nusantara','2026-11-11 09:01:24','2026-11-11 09:01:24'),
(3,3,'berita','Peringatan Hari Pendidikan Nasional Berlangsung Meriah','peringatan-hari-pendidikan-nasional-berlangsung-meriah','Upacara, lomba, dan pentas seni memeriahkan peringatan di lapangan sekolah.','<p>Upacara, lomba, dan pentas seni memeriahkan peringatan di lapangan sekolah.</p><p>Kegiatan ini diikuti dengan antusias oleh seluruh warga sekolah. Panitia berharap acara serupa dapat terus dilaksanakan untuk menumbuhkan semangat belajar, kebersamaan, dan prestasi.</p><h2>Rincian Kegiatan</h2><ul><li>Pembukaan dan sambutan kepala sekolah</li><li>Rangkaian kegiatan inti bersama siswa dan guru</li><li>Dokumentasi dan evaluasi</li></ul><p>Informasi lanjutan dapat dilihat pada halaman agenda dan pengumuman resmi sekolah. Terima kasih atas dukungan seluruh pihak.</p>','posts/flag-rose-12.svg','published','2026-11-04 09:01:24',7,424,0,'Peringatan Hari Pendidikan Nasional Berlangsung Meriah','Upacara, lomba, dan pentas seni memeriahkan peringatan di lapangan sekolah. SMA Cendekia Nusantara.','sekolah, kegiatan, sma cendekia nusantara','2026-11-11 09:01:24','2026-11-11 09:01:24'),
(4,4,'pengumuman','Jadwal Penilaian Akhir Semester Ganjil','jadwal-penilaian-akhir-semester-ganjil','Penilaian akhir semester dilaksanakan sesuai jadwal terlampir. Siswa wajib hadir 15 menit lebih awal.','<p>Penilaian akhir semester dilaksanakan sesuai jadwal terlampir. Siswa wajib hadir 15 menit lebih awal.</p><p>Kegiatan ini diikuti dengan antusias oleh seluruh warga sekolah. Panitia berharap acara serupa dapat terus dilaksanakan untuk menumbuhkan semangat belajar, kebersamaan, dan prestasi.</p><h2>Rincian Kegiatan</h2><ul><li>Pembukaan dan sambutan kepala sekolah</li><li>Rangkaian kegiatan inti bersama siswa dan guru</li><li>Dokumentasi dan evaluasi</li></ul><p>Informasi lanjutan dapat dilihat pada halaman agenda dan pengumuman resmi sekolah. Terima kasih atas dukungan seluruh pihak.</p>','posts/clipboard-check-indigo-13.svg','published','2026-11-01 09:01:24',7,849,0,'Jadwal Penilaian Akhir Semester Ganjil','Penilaian akhir semester dilaksanakan sesuai jadwal terlampir. Siswa wajib hadir 15 menit lebih awal. SMA Cendekia Nusantara.','sekolah, akademik, sma cendekia nusantara','2026-11-11 09:01:24','2026-11-11 09:01:24'),
(5,3,'berita','Kunjungan Edukasi ke Museum Sains dan Teknologi','kunjungan-edukasi-ke-museum-sains-dan-teknologi','Siswa kelas XI belajar langsung konsep fisika dan teknologi melalui kunjungan edukasi.','<p>Siswa kelas XI belajar langsung konsep fisika dan teknologi melalui kunjungan edukasi.</p><p>Kegiatan ini diikuti dengan antusias oleh seluruh warga sekolah. Panitia berharap acara serupa dapat terus dilaksanakan untuk menumbuhkan semangat belajar, kebersamaan, dan prestasi.</p><h2>Rincian Kegiatan</h2><ul><li>Pembukaan dan sambutan kepala sekolah</li><li>Rangkaian kegiatan inti bersama siswa dan guru</li><li>Dokumentasi dan evaluasi</li></ul><p>Informasi lanjutan dapat dilihat pada halaman agenda dan pengumuman resmi sekolah. Terima kasih atas dukungan seluruh pihak.</p>','posts/microscope-sky-14.svg','published','2026-10-29 09:01:24',7,876,0,'Kunjungan Edukasi ke Museum Sains dan Teknologi','Siswa kelas XI belajar langsung konsep fisika dan teknologi melalui kunjungan edukasi. SMA Cendekia Nusantara.','sekolah, kegiatan, sma cendekia nusantara','2026-11-11 09:01:24','2026-11-11 09:01:24'),
(6,4,'artikel','Tips Belajar Efektif Menjelang Ujian','tips-belajar-efektif-menjelang-ujian','Atur jadwal, tidur cukup, dan latihan soal secara rutin agar siap menghadapi ujian.','<p>Atur jadwal, tidur cukup, dan latihan soal secara rutin agar siap menghadapi ujian.</p><p>Kegiatan ini diikuti dengan antusias oleh seluruh warga sekolah. Panitia berharap acara serupa dapat terus dilaksanakan untuk menumbuhkan semangat belajar, kebersamaan, dan prestasi.</p><h2>Rincian Kegiatan</h2><ul><li>Pembukaan dan sambutan kepala sekolah</li><li>Rangkaian kegiatan inti bersama siswa dan guru</li><li>Dokumentasi dan evaluasi</li></ul><p>Informasi lanjutan dapat dilihat pada halaman agenda dan pengumuman resmi sekolah. Terima kasih atas dukungan seluruh pihak.</p>','posts/book-open-emerald-15.svg','published','2026-10-26 09:01:24',7,737,0,'Tips Belajar Efektif Menjelang Ujian','Atur jadwal, tidur cukup, dan latihan soal secara rutin agar siap menghadapi ujian. SMA Cendekia Nusantara.','sekolah, akademik, sma cendekia nusantara','2026-11-11 09:01:24','2026-11-11 09:01:24'),
(7,4,'berita','Pelatihan Guru: Pembelajaran Berbasis Proyek','pelatihan-guru-pembelajaran-berbasis-proyek','Seluruh guru mengikuti pelatihan untuk menerapkan pembelajaran berbasis proyek di kelas.','<p>Seluruh guru mengikuti pelatihan untuk menerapkan pembelajaran berbasis proyek di kelas.</p><p>Kegiatan ini diikuti dengan antusias oleh seluruh warga sekolah. Panitia berharap acara serupa dapat terus dilaksanakan untuk menumbuhkan semangat belajar, kebersamaan, dan prestasi.</p><h2>Rincian Kegiatan</h2><ul><li>Pembukaan dan sambutan kepala sekolah</li><li>Rangkaian kegiatan inti bersama siswa dan guru</li><li>Dokumentasi dan evaluasi</li></ul><p>Informasi lanjutan dapat dilihat pada halaman agenda dan pengumuman resmi sekolah. Terima kasih atas dukungan seluruh pihak.</p>','posts/users-violet-16.svg','published','2026-10-23 09:01:24',7,731,0,'Pelatihan Guru: Pembelajaran Berbasis Proyek','Seluruh guru mengikuti pelatihan untuk menerapkan pembelajaran berbasis proyek di kelas. SMA Cendekia Nusantara.','sekolah, akademik, sma cendekia nusantara','2026-11-11 09:01:24','2026-11-11 09:01:24'),
(8,4,'pengumuman','Pengumuman Libur Semester dan Kegiatan Remedial','pengumuman-libur-semester-dan-kegiatan-remedial','Libur semester dimulai setelah pembagian rapor. Remedial bagi siswa yang membutuhkan.','<p>Libur semester dimulai setelah pembagian rapor. Remedial bagi siswa yang membutuhkan.</p><p>Kegiatan ini diikuti dengan antusias oleh seluruh warga sekolah. Panitia berharap acara serupa dapat terus dilaksanakan untuk menumbuhkan semangat belajar, kebersamaan, dan prestasi.</p><h2>Rincian Kegiatan</h2><ul><li>Pembukaan dan sambutan kepala sekolah</li><li>Rangkaian kegiatan inti bersama siswa dan guru</li><li>Dokumentasi dan evaluasi</li></ul><p>Informasi lanjutan dapat dilihat pada halaman agenda dan pengumuman resmi sekolah. Terima kasih atas dukungan seluruh pihak.</p>','posts/calendar-days-amber-17.svg','published','2026-10-20 09:01:24',7,271,0,'Pengumuman Libur Semester dan Kegiatan Remedial','Libur semester dimulai setelah pembagian rapor. Remedial bagi siswa yang membutuhkan. SMA Cendekia Nusantara.','sekolah, akademik, sma cendekia nusantara','2026-11-11 09:01:24','2026-11-11 09:01:24'),
(9,3,'berita','Festival Seni dan Budaya Sekolah','festival-seni-dan-budaya-sekolah','Pentas tari, musik, dan teater dari ekstrakurikuler tampil memukau pada festival tahunan.','<p>Pentas tari, musik, dan teater dari ekstrakurikuler tampil memukau pada festival tahunan.</p><p>Kegiatan ini diikuti dengan antusias oleh seluruh warga sekolah. Panitia berharap acara serupa dapat terus dilaksanakan untuk menumbuhkan semangat belajar, kebersamaan, dan prestasi.</p><h2>Rincian Kegiatan</h2><ul><li>Pembukaan dan sambutan kepala sekolah</li><li>Rangkaian kegiatan inti bersama siswa dan guru</li><li>Dokumentasi dan evaluasi</li></ul><p>Informasi lanjutan dapat dilihat pada halaman agenda dan pengumuman resmi sekolah. Terima kasih atas dukungan seluruh pihak.</p>','posts/music-rose-18.svg','published','2026-10-17 09:01:24',7,177,0,'Festival Seni dan Budaya Sekolah','Pentas tari, musik, dan teater dari ekstrakurikuler tampil memukau pada festival tahunan. SMA Cendekia Nusantara.','sekolah, kegiatan, sma cendekia nusantara','2026-11-11 09:01:24','2026-11-11 09:01:24'),
(10,1,'berita','Perpustakaan Tambah 300 Koleksi Buku Baru','perpustakaan-tambah-300-koleksi-buku-baru','Koleksi fiksi, sains, dan referensi bertambah. Ayo kunjungi dan pinjam!','<p>Koleksi fiksi, sains, dan referensi bertambah. Ayo kunjungi dan pinjam!</p><p>Kegiatan ini diikuti dengan antusias oleh seluruh warga sekolah. Panitia berharap acara serupa dapat terus dilaksanakan untuk menumbuhkan semangat belajar, kebersamaan, dan prestasi.</p><h2>Rincian Kegiatan</h2><ul><li>Pembukaan dan sambutan kepala sekolah</li><li>Rangkaian kegiatan inti bersama siswa dan guru</li><li>Dokumentasi dan evaluasi</li></ul><p>Informasi lanjutan dapat dilihat pada halaman agenda dan pengumuman resmi sekolah. Terima kasih atas dukungan seluruh pihak.</p>','posts/library-teal-19.svg','published','2026-10-14 09:01:24',7,446,0,'Perpustakaan Tambah 300 Koleksi Buku Baru','Koleksi fiksi, sains, dan referensi bertambah. Ayo kunjungi dan pinjam! SMA Cendekia Nusantara.','sekolah, berita, sma cendekia nusantara','2026-11-11 09:01:24','2026-11-11 09:01:24'),
(11,1,'berita','Draft: Rencana Study Tour Semester Genap','draft-study-tour','Rencana kegiatan.','<p>Masih dalam penyusunan.</p>',NULL,'draft',NULL,7,0,0,NULL,NULL,NULL,'2026-11-11 09:01:24','2026-11-11 09:01:24');
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `ppdb_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ppdb_batches` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `academic_year_id` bigint(20) unsigned NOT NULL,
  `name` varchar(80) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `announcement_date` date DEFAULT NULL,
  `reregistration_start` date DEFAULT NULL,
  `reregistration_end` date DEFAULT NULL,
  `registration_fee` decimal(14,2) NOT NULL DEFAULT 0.00,
  `reregistration_fee` decimal(14,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_announced` tinyint(1) NOT NULL DEFAULT 0,
  `announced_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ppdb_batches_academic_year_id_foreign` (`academic_year_id`),
  CONSTRAINT `ppdb_batches_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `ppdb_batches` WRITE;
/*!40000 ALTER TABLE `ppdb_batches` DISABLE KEYS */;
INSERT INTO `ppdb_batches` VALUES
(1,3,'Gelombang Prestasi Dini','2026-09-12','2026-10-06','2026-10-16','2026-10-17','2026-12-01',150000.00,1500000.00,1,1,'2026-11-11 09:01:23','Khusus jalur prestasi.','2026-11-11 09:00:59','2026-11-11 09:01:23'),
(2,3,'Gelombang 1','2026-10-21','2026-11-25','2026-12-02','2026-12-03','2026-12-23',150000.00,1500000.00,1,0,NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(3,3,'Gelombang 2','2026-12-11','2027-01-10','2027-01-20','2027-01-21','2027-02-09',200000.00,1750000.00,1,0,NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59');
/*!40000 ALTER TABLE `ppdb_batches` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `ppdb_quotas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ppdb_quotas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `academic_year_id` bigint(20) unsigned NOT NULL,
  `major_id` bigint(20) unsigned NOT NULL,
  `track_id` bigint(20) unsigned NOT NULL,
  `quota` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ppdb_quotas_academic_year_id_major_id_track_id_unique` (`academic_year_id`,`major_id`,`track_id`),
  KEY `ppdb_quotas_major_id_foreign` (`major_id`),
  KEY `ppdb_quotas_track_id_foreign` (`track_id`),
  CONSTRAINT `ppdb_quotas_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ppdb_quotas_major_id_foreign` FOREIGN KEY (`major_id`) REFERENCES `majors` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ppdb_quotas_track_id_foreign` FOREIGN KEY (`track_id`) REFERENCES `ppdb_tracks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `ppdb_quotas` WRITE;
/*!40000 ALTER TABLE `ppdb_quotas` DISABLE KEYS */;
INSERT INTO `ppdb_quotas` VALUES
(1,3,1,1,5,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(2,3,1,2,8,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(3,3,1,3,3,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(4,3,1,4,2,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(5,3,1,5,8,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(6,3,2,1,3,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(7,3,2,2,6,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(8,3,2,3,2,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(9,3,2,4,1,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(10,3,2,5,6,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(11,3,3,1,3,'2026-11-11 09:00:59','2026-11-11 09:01:23'),
(12,3,3,2,4,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(13,3,3,3,2,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(14,3,3,4,1,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(15,3,3,5,4,'2026-11-11 09:00:59','2026-11-11 09:00:59');
/*!40000 ALTER TABLE `ppdb_quotas` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `ppdb_tracks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ppdb_tracks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `name` varchar(80) NOT NULL,
  `description` text DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ppdb_tracks_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `ppdb_tracks` WRITE;
/*!40000 ALTER TABLE `ppdb_tracks` DISABLE KEYS */;
INSERT INTO `ppdb_tracks` VALUES
(1,'PRESTASI','Jalur Prestasi','Berdasarkan nilai rapor dan prestasi akademik/non-akademik.','Memiliki sertifikat prestasi minimal tingkat kecamatan\nNilai rata-rata rapor minimal 80',1,1,'2026-11-11 09:00:55','2026-11-11 09:00:55'),
(2,'ZONASI','Jalur Zonasi','Berdasarkan jarak tempat tinggal ke sekolah (semakin dekat semakin diutamakan).','Domisili sesuai Kartu Keluarga minimal 1 tahun\nMengisi jarak rumah ke sekolah',2,1,'2026-11-11 09:00:55','2026-11-11 09:00:55'),
(3,'AFIRMASI','Jalur Afirmasi','Untuk calon peserta didik dari keluarga ekonomi tidak mampu.','Melampirkan KIP/KKS/PKH atau SKTM\nTerdaftar pada DTKS',3,1,'2026-11-11 09:00:55','2026-11-11 09:00:55'),
(4,'MUTASI','Perpindahan Tugas Orang Tua','Untuk anak yang orang tuanya dipindahtugaskan.','Surat penugasan dari instansi\nBukti kepindahan domisili',4,1,'2026-11-11 09:00:55','2026-11-11 09:00:55'),
(5,'REGULER','Jalur Reguler','Seleksi umum berdasarkan nilai rapor dan tes seleksi.','Mengikuti tes seleksi akademik',5,1,'2026-11-11 09:00:55','2026-11-11 09:00:55');
/*!40000 ALTER TABLE `ppdb_tracks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `seo_redirects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `seo_redirects` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `from_path` varchar(250) NOT NULL,
  `to_url` varchar(500) NOT NULL,
  `status_code` smallint(5) unsigned NOT NULL DEFAULT 301,
  `hits` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `seo_redirects_from_path_unique` (`from_path`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `seo_redirects` WRITE;
/*!40000 ALTER TABLE `seo_redirects` DISABLE KEYS */;
INSERT INTO `seo_redirects` VALUES
(1,'/ppdb-online','/ppdb',301,0,1,'2026-11-11 09:01:28','2026-11-11 09:01:28'),
(2,'/info-sekolah','/profil/profil-sekolah',301,0,1,'2026-11-11 09:01:28','2026-11-11 09:01:28');
/*!40000 ALTER TABLE `seo_redirects` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES
('analytics_id',''),
('currency','Rp'),
('google_verification',''),
('headmaster_greeting','Selamat datang di website resmi kami. Kami berkomitmen menghadirkan pendidikan yang berkualitas, membentuk karakter, dan menumbuhkan semangat belajar sepanjang hayat bagi seluruh peserta didik.'),
('headmaster_name','Dra. Siti Rahmawati, M.Pd.'),
('headmaster_nip','196805121994032004'),
('library_fine_per_day','1000'),
('library_loan_days','7'),
('library_max_items','3'),
('library_max_renew','2'),
('logo','branding/graduation-cap-emerald-7.svg'),
('map_embed',''),
('mission','Menyelenggarakan pembelajaran yang aktif, kreatif, dan menyenangkan.\nMenanamkan nilai integritas, disiplin, dan kepedulian sosial.\nMengembangkan bakat dan prestasi akademik maupun non-akademik.\nMewujudkan lingkungan sekolah yang bersih, aman, dan ramah.'),
('per_page','15'),
('ppdb_info','Calon peserta didik wajib membuat akun, melengkapi formulir, mengunggah dokumen persyaratan, dan menyelesaikan pembayaran biaya pendaftaran.'),
('ppdb_open','1'),
('ppdb_require_fee_verify','1'),
('ppdb_waitlist_percent','30'),
('ppdb_weight_rapor','60'),
('ppdb_weight_test','40'),
('running_text','Pendaftaran Peserta Didik Baru (PPDB) online telah dibuka — daftar sekarang melalui menu PPDB.'),
('school_accreditation','A'),
('school_address','Jl. Pendidikan No. 17, Kelurahan Mekar Jaya, Kota Cendekia 40123'),
('school_city','Kota Cendekia'),
('school_email','info@sman-cendekia.sch.id'),
('school_founded','1998'),
('school_name','SMA Cendekia Nusantara'),
('school_npsn','20199001'),
('school_phone','(022) 5550 1234'),
('school_tagline','Cerdas, Berkarakter, Berprestasi'),
('school_whatsapp','6281234567890'),
('seo_description','Website resmi SMA Cendekia Nusantara: profil sekolah, berita, agenda, galeri, perpustakaan, dan pendaftaran peserta didik baru (PPDB) online.'),
('seo_keywords','sma, sekolah, ppdb online, penerimaan siswa baru, sekolah unggul'),
('seo_og_image','branding/school-teal-3.svg'),
('seo_title','SMA Cendekia Nusantara — Sekolah Unggul & PPDB Online'),
('social_facebook','https://facebook.com/'),
('social_instagram','https://instagram.com/'),
('social_youtube','https://youtube.com/'),
('vision','Menjadi sekolah unggul yang melahirkan generasi cerdas, berkarakter, dan berdaya saing global.');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sliders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sliders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `subtitle` varchar(300) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `button_label` varchar(40) DEFAULT NULL,
  `button_url` varchar(300) DEFAULT NULL,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sliders` WRITE;
/*!40000 ALTER TABLE `sliders` DISABLE KEYS */;
INSERT INTO `sliders` VALUES
(1,'Selamat Datang di SMA Cendekia Nusantara','Cerdas, berkarakter, berprestasi — bersama membangun masa depan.','sliders/graduation-cap-emerald-1.svg','Lihat PPDB','/ppdb',0,1,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(2,'PPDB Online Telah Dibuka','Daftar dari rumah, pantau status kapan saja, tanpa antre.','sliders/sparkles-indigo-2.svg','Daftar Sekarang','/ppdb/daftar',1,1,'2026-11-11 09:01:23','2026-11-11 09:01:23'),
(3,'Prestasi Tanpa Batas','Ratusan penghargaan akademik dan non-akademik diraih siswa kami.','sliders/trophy-amber-3.svg','Lihat Prestasi','/prestasi',2,1,'2026-11-11 09:01:23','2026-11-11 09:01:23');
/*!40000 ALTER TABLE `sliders` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `students`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `students` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nis` varchar(30) DEFAULT NULL,
  `nisn` varchar(20) DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `gender` varchar(1) NOT NULL DEFAULT 'L',
  `birth_place` varchar(80) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `religion` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `father_name` varchar(120) DEFAULT NULL,
  `mother_name` varchar(120) DEFAULT NULL,
  `guardian_name` varchar(120) DEFAULT NULL,
  `parent_phone` varchar(30) DEFAULT NULL,
  `parent_job` varchar(80) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `major_id` bigint(20) unsigned DEFAULT NULL,
  `classroom_id` bigint(20) unsigned DEFAULT NULL,
  `entry_year` smallint(5) unsigned DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `applicant_id` bigint(20) unsigned DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `students_nis_unique` (`nis`),
  KEY `students_major_id_foreign` (`major_id`),
  KEY `students_classroom_id_foreign` (`classroom_id`),
  KEY `students_nisn_index` (`nisn`),
  KEY `students_name_index` (`name`),
  KEY `students_status_index` (`status`),
  CONSTRAINT `students_classroom_id_foreign` FOREIGN KEY (`classroom_id`) REFERENCES `classrooms` (`id`) ON DELETE SET NULL,
  CONSTRAINT `students_major_id_foreign` FOREIGN KEY (`major_id`) REFERENCES `majors` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=208 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `students` WRITE;
/*!40000 ALTER TABLE `students` DISABLE KEYS */;
INSERT INTO `students` VALUES
(1,'20260001','0036909308','Dimas Maharani','L','Kota Mandala','2011-11-23','Islam','Jl. Melati No. 11, Kota Cendekia','085737745076',NULL,'Fajar Pratama','Bunga Ramadhan',NULL,'081250644182','Guru',NULL,1,1,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(2,'20260002','0069343194','Fajar Maharani','L','Kota Cendekia','2012-08-10','Islam','Jl. Melati No. 71, Kota Cendekia','085764263052',NULL,'Joko Ramadhan','Ulfa Santoso',NULL,'081282679953','Petani',NULL,1,1,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(3,'20260003','0077445529','Satria Setiawan','L','Kota Mandala','2011-12-27','Islam','Jl. Melati No. 69, Kota Cendekia','085770697149',NULL,'Lukman Lestari','Wulan Permata',NULL,'081255010145','Petani',NULL,1,1,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(4,'20260004','0065066480','Yasmin Lestari','P','Kota Mandala','2012-03-03','Islam','Jl. Melati No. 33, Kota Cendekia','085732391604',NULL,'Ahmad Aprilia','Wulan Maharani',NULL,'081240841777','Petani',NULL,1,1,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(5,'20260005','0016864256','Vina Permata','P','Kab. Mekar Sari','2012-03-31','Islam','Jl. Melati No. 26, Kota Cendekia','085750175337',NULL,'Candra Setiawan','Tiara Setiawan',NULL,'081224243690','Karyawan Swasta',NULL,1,1,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(6,'20260006','0058963360','Salsabila Santoso','P','Kota Cendekia','2012-10-01','Islam','Jl. Melati No. 2, Kota Cendekia','085762032549',NULL,'Hendra Wijaya','Citra Setiawan',NULL,'081280563124','PNS',NULL,1,1,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(7,'20260007','0059829229','Ahmad Kurniawan','L','Kota Cendekia','2012-02-24','Islam','Jl. Melati No. 38, Kota Cendekia','085739133209',NULL,'Eko Purnama','Putri Ramadhan',NULL,'081280629391','Wiraswasta',NULL,1,1,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(8,'20260008','0071379937','Vina Saputra','P','Kota Mandala','2012-07-26','Islam','Jl. Melati No. 68, Kota Cendekia','085726007671',NULL,'Satria Nugraha','Dewi Maharani',NULL,'081243986487','PNS',NULL,1,1,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(9,'20260009','0040849173','Vina Nugraha','P','Kota Cendekia','2012-09-25','Islam','Jl. Melati No. 50, Kota Cendekia','085759507514',NULL,'Muhammad Syahputra','Tiara Syahputra',NULL,'081252641048','Petani',NULL,1,1,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(10,'20260010','0013509500','Naufal Wijaya','L','Kota Cendekia','2012-01-27','Islam','Jl. Melati No. 14, Kota Cendekia','085794173764',NULL,'Oky Anggraini','Ulfa Ramadhan',NULL,'081274889286','Wiraswasta',NULL,1,1,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(11,'20260011','0037543479','Zahra Syahputra','P','Kota Mandala','2012-05-16','Islam','Jl. Melati No. 45, Kota Cendekia','085789818830',NULL,'Yoga Wijaya','Nabila Aprilia',NULL,'081226370586','Petani',NULL,1,1,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(12,'20260012','0063599719','Citra Firmansyah','P','Kota Cendekia','2012-10-16','Islam','Jl. Melati No. 5, Kota Cendekia','085721117836',NULL,'Taufik Aprilia','Aisyah Ramadhan',NULL,'081237608886','Wiraswasta',NULL,1,1,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(13,'20260013','0012397250','Fajar Syahputra','L','Kota Cendekia','2012-03-27','Islam','Jl. Melati No. 79, Kota Cendekia','085799801000',NULL,'Yoga Wijaya','Zahra Maharani',NULL,'081258430337','Guru',NULL,1,1,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(14,'20260014','0020630087','Naufal Ramadhan','L','Kota Mandala','2012-06-30','Islam','Jl. Melati No. 66, Kota Cendekia','085774958077',NULL,'Budi Saputra','Yasmin Ramadhan',NULL,'081282446071','Guru',NULL,1,1,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(15,'20260015','0065685994','Bunga Rahmawati','P','Kab. Mekar Sari','2012-08-20','Islam','Jl. Melati No. 54, Kota Cendekia','085756016767',NULL,'Oky Santoso','Rani Aprilia',NULL,'081238694117','PNS',NULL,1,1,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(16,'20260016','0069677810','Irfan Saputra','L','Kota Cendekia','2012-06-19','Islam','Jl. Melati No. 93, Kota Cendekia','085758612277',NULL,'Kevin Anggraini','Wulan Aprilia',NULL,'081285598178','Petani',NULL,1,1,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(17,'20260017','0078323197','Naufal Hidayat','L','Kota Mandala','2012-03-01','Islam','Jl. Melati No. 52, Kota Cendekia','085724859591',NULL,'Muhammad Utami','Citra Wijaya',NULL,'081210627680','Karyawan Swasta',NULL,1,1,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(18,'20260018','0015855661','Candra Kurniawan','L','Kota Cendekia','2012-08-29','Islam','Jl. Melati No. 41, Kota Cendekia','085746003906',NULL,'Joko Firmansyah','Indah Nugraha',NULL,'081255964177','Guru',NULL,1,1,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(19,'20260019','0099470220','Gilang Firmansyah','L','Kota Mandala','2011-12-24','Islam','Jl. Melati No. 15, Kota Cendekia','085744284698',NULL,'Putra Ramadhan','Ulfa Santoso',NULL,'081280581306','Guru',NULL,1,1,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(20,'20260020','0089141628','Muhammad Wijaya','L','Kota Mandala','2012-03-06','Islam','Jl. Melati No. 40, Kota Cendekia','085784589657',NULL,'Wahyu Syahputra','Rani Aprilia',NULL,'081293837764','Guru',NULL,1,2,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(21,'20260021','0045032426','Rani Setiawan','P','Kota Cendekia','2011-11-30','Islam','Jl. Melati No. 54, Kota Cendekia','085749700892',NULL,'Ahmad Utami','Bunga Santoso',NULL,'081281825569','PNS',NULL,1,2,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(22,'20260022','0076568360','Muhammad Syahputra','L','Kab. Mekar Sari','2012-09-11','Islam','Jl. Melati No. 8, Kota Cendekia','085783287120',NULL,'Budi Syahputra','Gita Anggraini',NULL,'081258075307','Petani',NULL,1,2,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(23,'20260023','0083377091','Citra Wijaya','P','Kota Cendekia','2011-11-24','Islam','Jl. Melati No. 52, Kota Cendekia','085743396829',NULL,'Irfan Setiawan','Putri Lestari',NULL,'081263665323','Karyawan Swasta',NULL,1,2,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(24,'20260024','0092307967','Zahra Syahputra','P','Kab. Mekar Sari','2012-05-26','Islam','Jl. Melati No. 90, Kota Cendekia','085738385928',NULL,'Oky Rahmawati','Rani Anggraini',NULL,'081293550526','PNS',NULL,1,2,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(25,'20260025','0053790592','Salsabila Firmansyah','P','Kota Cendekia','2012-01-12','Islam','Jl. Melati No. 56, Kota Cendekia','085776934361',NULL,'Dimas Utami','Olivia Nugraha',NULL,'081292316881','Wiraswasta',NULL,1,2,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(26,'20260026','0060412051','Daffa Kusuma','L','Kota Cendekia','2011-12-01','Islam','Jl. Melati No. 37, Kota Cendekia','085748750385',NULL,'Kevin Maharani','Maya Rahmawati',NULL,'081287718119','Petani',NULL,1,2,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(27,'20260027','0012803961','Bagas Anggraini','L','Kab. Mekar Sari','2012-08-03','Islam','Jl. Melati No. 90, Kota Cendekia','085783029435',NULL,'Budi Utami','Zahra Hidayat',NULL,'081223296848','PNS',NULL,1,2,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(28,'20260028','0043567901','Hendra Saputra','L','Kab. Mekar Sari','2012-06-23','Islam','Jl. Melati No. 63, Kota Cendekia','085714809305',NULL,'Hendra Rahmawati','Ulfa Hidayat',NULL,'081211013996','Karyawan Swasta',NULL,1,2,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(29,'20260029','0027219174','Irfan Syahputra','L','Kab. Mekar Sari','2012-06-15','Islam','Jl. Melati No. 59, Kota Cendekia','085718497145',NULL,'Aldi Hidayat','Kirana Nugraha',NULL,'081251328547','Karyawan Swasta',NULL,1,2,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(30,'20260030','0039201706','Rani Setiawan','P','Kab. Mekar Sari','2012-06-01','Islam','Jl. Melati No. 50, Kota Cendekia','085721036280',NULL,'Oky Rahmawati','Yasmin Ramadhan',NULL,'081226826253','PNS',NULL,1,2,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(31,'20260031','0080279768','Tiara Utami','P','Kota Cendekia','2012-05-22','Islam','Jl. Melati No. 82, Kota Cendekia','085769272907',NULL,'Daffa Kusuma','Hana Santoso',NULL,'081287075432','Petani',NULL,1,2,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(32,'20260032','0056506746','Irfan Kurniawan','L','Kota Mandala','2012-04-21','Islam','Jl. Melati No. 75, Kota Cendekia','085799006481',NULL,'Eko Setiawan','Nabila Nugraha',NULL,'081299579058','Wiraswasta',NULL,1,2,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(33,'20260033','0035659726','Ahmad Wijaya','L','Kota Cendekia','2012-04-15','Islam','Jl. Melati No. 74, Kota Cendekia','085791234471',NULL,'Wahyu Purnama','Aisyah Saputra',NULL,'081295219249','Wiraswasta',NULL,1,2,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(34,'20260034','0044600309','Citra Permata','P','Kab. Mekar Sari','2012-04-03','Islam','Jl. Melati No. 72, Kota Cendekia','085754307205',NULL,'Daffa Pratama','Fitri Permata',NULL,'081294100744','PNS',NULL,1,2,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(35,'20260035','0096382773','Hana Lestari','P','Kota Mandala','2012-10-13','Islam','Jl. Melati No. 87, Kota Cendekia','085721097948',NULL,'Budi Hidayat','Layla Purnama',NULL,'081299169405','Karyawan Swasta',NULL,1,2,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(36,'20260036','0074974427','Bagas Permata','L','Kota Mandala','2012-10-27','Islam','Jl. Melati No. 57, Kota Cendekia','085793099670',NULL,'Fajar Pratama','Tiara Anggraini',NULL,'081279404711','Petani',NULL,1,2,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(37,'20260037','0045453748','Eko Permata','L','Kab. Mekar Sari','2012-03-05','Islam','Jl. Melati No. 41, Kota Cendekia','085795503936',NULL,'Muhammad Purnama','Fitri Santoso',NULL,'081276905505','Karyawan Swasta',NULL,2,3,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(38,'20260038','0025496965','Indah Kusuma','P','Kota Cendekia','2012-01-12','Islam','Jl. Melati No. 87, Kota Cendekia','085758312959',NULL,'Irfan Hidayat','Fitri Permata',NULL,'081226094622','Karyawan Swasta',NULL,2,3,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(39,'20260039','0093795582','Candra Ramadhan','L','Kab. Mekar Sari','2012-01-14','Islam','Jl. Melati No. 81, Kota Cendekia','085723021778',NULL,'Fajar Nugraha','Layla Santoso',NULL,'081263239762','Wiraswasta',NULL,2,3,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(40,'20260040','0081558692','Zahra Purnama','P','Kab. Mekar Sari','2012-04-07','Islam','Jl. Melati No. 83, Kota Cendekia','085718621542',NULL,'Satria Syahputra','Kirana Kurniawan',NULL,'081294528254','Guru',NULL,2,3,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(41,'20260041','0091022663','Fajar Hidayat','L','Kota Mandala','2012-04-23','Islam','Jl. Melati No. 92, Kota Cendekia','085790337495',NULL,'Yoga Maharani','Wulan Maharani',NULL,'081269398048','Karyawan Swasta',NULL,2,3,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(42,'20260042','0064611917','Dewi Lestari','P','Kab. Mekar Sari','2012-08-16','Islam','Jl. Melati No. 34, Kota Cendekia','085773255708',NULL,'Budi Purnama','Vina Kusuma',NULL,'081289920707','Wiraswasta',NULL,2,3,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(43,'20260043','0041761276','Yasmin Pratama','P','Kab. Mekar Sari','2011-11-26','Islam','Jl. Melati No. 57, Kota Cendekia','085730235485',NULL,'Kevin Maharani','Olivia Ramadhan',NULL,'081292998259','PNS',NULL,2,3,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(44,'20260044','0070408085','Bagas Utami','L','Kota Cendekia','2012-09-15','Islam','Jl. Melati No. 27, Kota Cendekia','085710529555',NULL,'Budi Anggraini','Nabila Nugraha',NULL,'081273523444','Petani',NULL,2,3,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(45,'20260045','0024450275','Gilang Kusuma','L','Kab. Mekar Sari','2012-05-25','Islam','Jl. Melati No. 60, Kota Cendekia','085716652247',NULL,'Wahyu Permata','Salsabila Kusuma',NULL,'081252184377','Wiraswasta',NULL,2,3,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(46,'20260046','0088270945','Putri Setiawan','P','Kota Cendekia','2012-01-13','Islam','Jl. Melati No. 17, Kota Cendekia','085755044848',NULL,'Eko Santoso','Tiara Kurniawan',NULL,'081265314231','PNS',NULL,2,3,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(47,'20260047','0031418528','Yoga Hidayat','L','Kab. Mekar Sari','2012-06-03','Islam','Jl. Melati No. 93, Kota Cendekia','085778958823',NULL,'Irfan Wijaya','Dewi Kusuma',NULL,'081252590307','Wiraswasta',NULL,2,3,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(48,'20260048','0010683989','Putra Santoso','L','Kota Cendekia','2012-09-19','Islam','Jl. Melati No. 10, Kota Cendekia','085714733964',NULL,'Eko Anggraini','Kirana Nugraha',NULL,'081220543349','Wiraswasta',NULL,2,3,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(49,'20260049','0020586563','Putri Maharani','P','Kota Cendekia','2012-06-14','Islam','Jl. Melati No. 51, Kota Cendekia','085731642944',NULL,'Hendra Wijaya','Olivia Anggraini',NULL,'081233221629','PNS',NULL,2,3,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(50,'20260050','0045763247','Budi Lestari','L','Kab. Mekar Sari','2012-04-16','Islam','Jl. Melati No. 61, Kota Cendekia','085778805568',NULL,'Joko Ramadhan','Elsa Permata',NULL,'081261456892','PNS',NULL,2,3,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(51,'20260051','0075194169','Candra Permata','L','Kota Mandala','2012-09-09','Islam','Jl. Melati No. 99, Kota Cendekia','085772594904',NULL,'Wahyu Utami','Wulan Anggraini',NULL,'081248787651','Guru',NULL,2,3,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(52,'20260052','0063302180','Citra Anggraini','P','Kota Cendekia','2012-03-22','Islam','Jl. Melati No. 85, Kota Cendekia','085787646050',NULL,'Irfan Rahmawati','Ulfa Rahmawati',NULL,'081262827009','PNS',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(53,'20260053','0083988460','Oky Santoso','L','Kota Cendekia','2012-03-05','Islam','Jl. Melati No. 60, Kota Cendekia','085771932009',NULL,'Satria Nugraha','Aisyah Ramadhan',NULL,'081228642533','Petani',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(54,'20260054','0095964969','Nabila Nugraha','P','Kota Mandala','2012-10-28','Islam','Jl. Melati No. 62, Kota Cendekia','085724045217',NULL,'Lukman Rahmawati','Wulan Utami',NULL,'081224747117','Petani',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(55,'20260055','0037048096','Bunga Firmansyah','P','Kab. Mekar Sari','2012-02-03','Islam','Jl. Melati No. 80, Kota Cendekia','085778612070',NULL,'Oky Kusuma','Dewi Utami',NULL,'081233843437','Petani',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(56,'20260056','0060272559','Vina Syahputra','P','Kab. Mekar Sari','2012-04-28','Islam','Jl. Melati No. 27, Kota Cendekia','085745712777',NULL,'Dimas Santoso','Ulfa Hidayat',NULL,'081280264042','PNS',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(57,'20260057','0023194398','Dewi Santoso','P','Kota Cendekia','2012-11-03','Islam','Jl. Melati No. 59, Kota Cendekia','085720404251',NULL,'Naufal Santoso','Putri Kusuma',NULL,'081287873873','Guru',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(58,'20260058','0054720530','Hana Permata','P','Kota Mandala','2012-03-31','Islam','Jl. Melati No. 48, Kota Cendekia','085762901485',NULL,'Aldi Ramadhan','Wulan Aprilia',NULL,'081232086440','Petani',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(59,'20260059','0098388200','Salsabila Permata','P','Kota Cendekia','2012-10-21','Islam','Jl. Melati No. 83, Kota Cendekia','085783689055',NULL,'Aldi Nugraha','Olivia Hidayat',NULL,'081254421906','PNS',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(60,'20260060','0031934547','Nabila Kusuma','P','Kota Mandala','2012-05-15','Islam','Jl. Melati No. 17, Kota Cendekia','085762232879',NULL,'Gilang Maharani','Aisyah Pratama',NULL,'081239769715','Petani',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(61,'20260061','0011316729','Yoga Purnama','L','Kab. Mekar Sari','2012-07-20','Islam','Jl. Melati No. 16, Kota Cendekia','085761894894',NULL,'Ahmad Pratama','Jasmine Lestari',NULL,'081251197349','Karyawan Swasta',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(62,'20260062','0045108623','Maya Wijaya','P','Kota Cendekia','2012-09-10','Islam','Jl. Melati No. 39, Kota Cendekia','085782442762',NULL,'Bagas Ramadhan','Olivia Pratama',NULL,'081273582240','PNS',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(63,'20260063','0066842372','Taufik Firmansyah','L','Kota Mandala','2012-06-23','Islam','Jl. Melati No. 34, Kota Cendekia','085719157713',NULL,'Naufal Kusuma','Putri Anggraini',NULL,'081233498985','Wiraswasta',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(64,'20260064','0092551684','Aisyah Permata','P','Kota Mandala','2012-08-27','Islam','Jl. Melati No. 89, Kota Cendekia','085766257674',NULL,'Budi Nugraha','Aisyah Ramadhan',NULL,'081260213522','Guru',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(65,'20260065','0059380077','Oky Pratama','L','Kab. Mekar Sari','2012-05-07','Islam','Jl. Melati No. 31, Kota Cendekia','085724409269',NULL,'Dimas Firmansyah','Maya Anggraini',NULL,'081282832015','Wiraswasta',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(66,'20260066','0077621892','Dewi Saputra','P','Kota Cendekia','2012-07-27','Islam','Jl. Melati No. 72, Kota Cendekia','085794585245',NULL,'Kevin Firmansyah','Olivia Wijaya',NULL,'081234877647','PNS',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(67,'20260067','0063931775','Lukman Purnama','L','Kota Mandala','2011-12-06','Islam','Jl. Melati No. 83, Kota Cendekia','085780903190',NULL,'Naufal Utami','Fitri Purnama',NULL,'081262608918','Guru',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(68,'20260068','0082227571','Vina Ramadhan','P','Kota Mandala','2012-04-13','Islam','Jl. Melati No. 47, Kota Cendekia','085755496023',NULL,'Taufik Setiawan','Wulan Kusuma',NULL,'081296195564','Guru',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(69,'20260069','0024192146','Ahmad Setiawan','L','Kab. Mekar Sari','2012-01-24','Islam','Jl. Melati No. 33, Kota Cendekia','085750440409',NULL,'Wahyu Santoso','Vina Purnama',NULL,'081226075308','Petani',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(70,'20260070','0096875033','Fitri Purnama','P','Kab. Mekar Sari','2012-09-20','Islam','Jl. Melati No. 9, Kota Cendekia','085747253763',NULL,'Fajar Santoso','Kirana Nugraha',NULL,'081229407890','Karyawan Swasta',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(71,'20260071','0091122852','Rani Santoso','P','Kab. Mekar Sari','2012-02-20','Islam','Jl. Melati No. 61, Kota Cendekia','085717995340',NULL,'Kevin Maharani','Indah Utami',NULL,'081295652261','Guru',NULL,3,4,2026,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(72,'20250001','0087862245','Nabila Saputra','P','Kab. Mekar Sari','2010-12-10','Islam','Jl. Melati No. 59, Kota Cendekia','085745948781',NULL,'Ahmad Rahmawati','Salsabila Kurniawan',NULL,'081258594540','Petani',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(73,'20250002','0091117960','Rani Aprilia','P','Kab. Mekar Sari','2011-05-04','Islam','Jl. Melati No. 95, Kota Cendekia','085748118068',NULL,'Daffa Firmansyah','Kirana Syahputra',NULL,'081247335173','Petani',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(74,'20250003','0091444813','Fitri Syahputra','P','Kota Mandala','2011-05-15','Islam','Jl. Melati No. 60, Kota Cendekia','085793221757',NULL,'Fajar Santoso','Wulan Kurniawan',NULL,'081226687502','Wiraswasta',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(75,'20250004','0036505115','Gilang Saputra','L','Kota Mandala','2011-08-24','Islam','Jl. Melati No. 52, Kota Cendekia','085755479377',NULL,'Joko Firmansyah','Olivia Anggraini',NULL,'081213145321','Wiraswasta',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(76,'20250005','0022472010','Hana Setiawan','P','Kota Mandala','2011-05-10','Islam','Jl. Melati No. 44, Kota Cendekia','085741757021',NULL,'Fajar Utami','Zahra Syahputra',NULL,'081248411424','Guru',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(77,'20250006','0091240488','Zahra Rahmawati','P','Kota Mandala','2011-03-24','Islam','Jl. Melati No. 34, Kota Cendekia','085719678435',NULL,'Daffa Ramadhan','Rani Setiawan',NULL,'081265778779','Petani',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(78,'20250007','0055972628','Rizky Setiawan','L','Kota Cendekia','2011-04-07','Islam','Jl. Melati No. 47, Kota Cendekia','085716100460',NULL,'Joko Nugraha','Nabila Setiawan',NULL,'081280245537','Karyawan Swasta',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(79,'20250008','0080480532','Citra Firmansyah','P','Kota Mandala','2011-03-24','Islam','Jl. Melati No. 34, Kota Cendekia','085797315655',NULL,'Fajar Permata','Wulan Aprilia',NULL,'081268730887','Guru',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(80,'20250009','0071576115','Oky Nugraha','L','Kota Mandala','2011-10-19','Islam','Jl. Melati No. 13, Kota Cendekia','085734275032',NULL,'Ahmad Rahmawati','Kirana Lestari',NULL,'081294000990','Karyawan Swasta',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(81,'20250010','0039829988','Yoga Purnama','L','Kab. Mekar Sari','2011-06-10','Islam','Jl. Melati No. 20, Kota Cendekia','085716064326',NULL,'Oky Aprilia','Fitri Firmansyah',NULL,'081258835057','Wiraswasta',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(82,'20250011','0015884178','Putra Kurniawan','L','Kota Mandala','2011-02-15','Islam','Jl. Melati No. 94, Kota Cendekia','085768203894',NULL,'Putra Purnama','Yasmin Ramadhan',NULL,'081247848135','Petani',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(83,'20250012','0064884127','Salsabila Firmansyah','P','Kota Mandala','2011-07-25','Islam','Jl. Melati No. 64, Kota Cendekia','085717896349',NULL,'Oky Syahputra','Nabila Ramadhan',NULL,'081238453490','Petani',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(84,'20250013','0052837511','Irfan Firmansyah','L','Kota Cendekia','2011-07-18','Islam','Jl. Melati No. 4, Kota Cendekia','085774473312',NULL,'Candra Setiawan','Jasmine Syahputra',NULL,'081248238252','Guru',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(85,'20250014','0052474166','Nabila Rahmawati','P','Kab. Mekar Sari','2011-05-03','Islam','Jl. Melati No. 16, Kota Cendekia','085789707095',NULL,'Budi Syahputra','Olivia Ramadhan',NULL,'081225218042','Petani',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(86,'20250015','0070236764','Ulfa Lestari','P','Kab. Mekar Sari','2011-06-03','Islam','Jl. Melati No. 28, Kota Cendekia','085744548194',NULL,'Ahmad Anggraini','Citra Syahputra',NULL,'081219103489','Karyawan Swasta',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(87,'20250016','0052885462','Dewi Nugraha','P','Kota Mandala','2011-03-16','Islam','Jl. Melati No. 61, Kota Cendekia','085764824490',NULL,'Irfan Kusuma','Elsa Nugraha',NULL,'081236855198','Wiraswasta',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(88,'20250017','0083799921','Tiara Anggraini','P','Kota Mandala','2011-01-30','Islam','Jl. Melati No. 4, Kota Cendekia','085710468990',NULL,'Bagas Firmansyah','Indah Permata',NULL,'081299652576','PNS',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(89,'20250018','0083186346','Daffa Permata','L','Kota Mandala','2011-06-18','Islam','Jl. Melati No. 84, Kota Cendekia','085796365049',NULL,'Bagas Wijaya','Dewi Kurniawan',NULL,'081294753133','Wiraswasta',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(90,'20250019','0061479640','Aldi Firmansyah','L','Kota Cendekia','2011-09-14','Islam','Jl. Melati No. 51, Kota Cendekia','085766241408',NULL,'Gilang Saputra','Zahra Syahputra',NULL,'081216207136','PNS',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(91,'20250020','0041295314','Olivia Lestari','P','Kab. Mekar Sari','2011-09-17','Islam','Jl. Melati No. 48, Kota Cendekia','085755327512',NULL,'Lukman Saputra','Layla Saputra',NULL,'081250813982','Petani',NULL,1,5,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(92,'20250021','0029419909','Joko Pratama','L','Kab. Mekar Sari','2011-09-30','Islam','Jl. Melati No. 49, Kota Cendekia','085750869756',NULL,'Wahyu Setiawan','Maya Ramadhan',NULL,'081221431724','Wiraswasta',NULL,1,6,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(93,'20250022','0096515315','Tiara Kusuma','P','Kab. Mekar Sari','2010-11-30','Islam','Jl. Melati No. 81, Kota Cendekia','085714836443',NULL,'Daffa Maharani','Fitri Pratama',NULL,'081236513336','Wiraswasta',NULL,1,6,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(94,'20250023','0025432892','Aisyah Santoso','P','Kota Cendekia','2011-06-14','Islam','Jl. Melati No. 11, Kota Cendekia','085751447322',NULL,'Putra Setiawan','Gita Pratama',NULL,'081264352481','Karyawan Swasta',NULL,1,6,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(95,'20250024','0050100278','Gita Syahputra','P','Kab. Mekar Sari','2011-04-01','Islam','Jl. Melati No. 45, Kota Cendekia','085724599424',NULL,'Wahyu Kurniawan','Wulan Nugraha',NULL,'081292825615','PNS',NULL,1,6,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(96,'20250025','0034407052','Muhammad Utami','L','Kota Cendekia','2011-01-31','Islam','Jl. Melati No. 72, Kota Cendekia','085728413006',NULL,'Taufik Syahputra','Zahra Setiawan',NULL,'081262686789','Guru',NULL,1,6,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(97,'20250026','0080100938','Jasmine Utami','P','Kota Cendekia','2011-03-31','Islam','Jl. Melati No. 79, Kota Cendekia','085771594020',NULL,'Wahyu Kurniawan','Gita Saputra',NULL,'081271332433','Wiraswasta',NULL,1,6,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(98,'20250027','0036285976','Putra Permata','L','Kota Mandala','2010-12-07','Islam','Jl. Melati No. 94, Kota Cendekia','085733399177',NULL,'Lukman Permata','Hana Wijaya',NULL,'081246882324','Petani',NULL,1,6,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(99,'20250028','0020010580','Rani Utami','P','Kab. Mekar Sari','2011-10-27','Islam','Jl. Melati No. 51, Kota Cendekia','085740225710',NULL,'Candra Nugraha','Rani Kurniawan',NULL,'081299484448','Karyawan Swasta',NULL,1,6,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(100,'20250029','0045719002','Bagas Hidayat','L','Kab. Mekar Sari','2011-02-09','Islam','Jl. Melati No. 38, Kota Cendekia','085796464975',NULL,'Candra Setiawan','Aisyah Wijaya',NULL,'081256945352','Karyawan Swasta',NULL,1,6,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(101,'20250030','0058410642','Daffa Maharani','L','Kota Cendekia','2011-01-18','Islam','Jl. Melati No. 15, Kota Cendekia','085735041376',NULL,'Taufik Maharani','Gita Setiawan',NULL,'081236251827','Petani',NULL,1,6,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(102,'20250031','0018294908','Putra Wijaya','L','Kab. Mekar Sari','2011-03-21','Islam','Jl. Melati No. 69, Kota Cendekia','085726138353',NULL,'Bagas Kurniawan','Nabila Permata',NULL,'081271924599','Petani',NULL,1,6,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(103,'20250032','0098910381','Citra Wijaya','P','Kota Mandala','2011-04-29','Islam','Jl. Melati No. 89, Kota Cendekia','085795184967',NULL,'Daffa Setiawan','Gita Syahputra',NULL,'081278005876','Petani',NULL,1,6,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(104,'20250033','0076242012','Ulfa Firmansyah','P','Kab. Mekar Sari','2011-02-27','Islam','Jl. Melati No. 95, Kota Cendekia','085743233055',NULL,'Budi Purnama','Citra Utami',NULL,'081256213560','Wiraswasta',NULL,1,6,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(105,'20250034','0045181230','Putra Aprilia','L','Kab. Mekar Sari','2011-02-10','Islam','Jl. Melati No. 34, Kota Cendekia','085781182497',NULL,'Budi Wijaya','Tiara Purnama',NULL,'081285956510','Karyawan Swasta',NULL,1,6,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(106,'20250035','0065488378','Nabila Kurniawan','P','Kab. Mekar Sari','2011-08-31','Islam','Jl. Melati No. 41, Kota Cendekia','085721084680',NULL,'Candra Santoso','Tiara Maharani',NULL,'081243979753','Karyawan Swasta',NULL,1,6,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(107,'20250036','0091237264','Ulfa Syahputra','P','Kota Cendekia','2011-07-09','Islam','Jl. Melati No. 64, Kota Cendekia','085774595196',NULL,'Irfan Permata','Aisyah Santoso',NULL,'081278609736','Karyawan Swasta',NULL,1,6,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(108,'20250037','0049073953','Oky Kurniawan','L','Kota Cendekia','2011-05-08','Islam','Jl. Melati No. 10, Kota Cendekia','085787644832',NULL,'Ahmad Santoso','Citra Lestari',NULL,'081239338277','Petani',NULL,2,7,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(109,'20250038','0084744885','Dimas Maharani','L','Kab. Mekar Sari','2011-01-30','Islam','Jl. Melati No. 98, Kota Cendekia','085760595998',NULL,'Putra Saputra','Wulan Anggraini',NULL,'081268123140','PNS',NULL,2,7,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(110,'20250039','0055001951','Lukman Permata','L','Kota Mandala','2011-07-30','Islam','Jl. Melati No. 16, Kota Cendekia','085769639832',NULL,'Dimas Syahputra','Jasmine Santoso',NULL,'081276459117','Karyawan Swasta',NULL,2,7,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(111,'20250040','0063743421','Dewi Kurniawan','P','Kota Cendekia','2011-08-14','Islam','Jl. Melati No. 59, Kota Cendekia','085736413851',NULL,'Oky Firmansyah','Olivia Kurniawan',NULL,'081296977210','Petani',NULL,2,7,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(112,'20250041','0027785254','Jasmine Aprilia','P','Kota Cendekia','2011-08-24','Islam','Jl. Melati No. 44, Kota Cendekia','085755978008',NULL,'Yoga Utami','Hana Syahputra',NULL,'081263392245','PNS',NULL,2,7,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(113,'20250042','0073315725','Daffa Hidayat','L','Kab. Mekar Sari','2011-04-23','Islam','Jl. Melati No. 69, Kota Cendekia','085711492842',NULL,'Naufal Pratama','Jasmine Rahmawati',NULL,'081249318313','Wiraswasta',NULL,2,7,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(114,'20250043','0018451030','Budi Rahmawati','L','Kota Cendekia','2011-04-28','Islam','Jl. Melati No. 4, Kota Cendekia','085736414399',NULL,'Naufal Permata','Nabila Syahputra',NULL,'081214858930','PNS',NULL,2,7,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(115,'20250044','0031369402','Daffa Aprilia','L','Kota Mandala','2011-06-12','Islam','Jl. Melati No. 23, Kota Cendekia','085773964015',NULL,'Eko Saputra','Jasmine Aprilia',NULL,'081222008254','Karyawan Swasta',NULL,2,7,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(116,'20250045','0039598760','Dimas Setiawan','L','Kab. Mekar Sari','2010-12-14','Islam','Jl. Melati No. 69, Kota Cendekia','085798302114',NULL,'Eko Saputra','Aisyah Purnama',NULL,'081279011107','Wiraswasta',NULL,2,7,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(117,'20250046','0032571978','Naufal Lestari','L','Kab. Mekar Sari','2011-07-23','Islam','Jl. Melati No. 29, Kota Cendekia','085732467679',NULL,'Candra Kusuma','Aisyah Ramadhan',NULL,'081292876988','Guru',NULL,2,7,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(118,'20250047','0031782066','Hana Syahputra','P','Kab. Mekar Sari','2011-03-22','Islam','Jl. Melati No. 75, Kota Cendekia','085767743312',NULL,'Fajar Saputra','Ulfa Maharani',NULL,'081220335639','Guru',NULL,2,7,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(119,'20250048','0036074602','Bagas Santoso','L','Kab. Mekar Sari','2011-02-01','Islam','Jl. Melati No. 19, Kota Cendekia','085795702483',NULL,'Gilang Saputra','Yasmin Rahmawati',NULL,'081258059837','Karyawan Swasta',NULL,2,7,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(120,'20250049','0014698039','Gita Setiawan','P','Kota Mandala','2011-03-30','Islam','Jl. Melati No. 94, Kota Cendekia','085781197487',NULL,'Bagas Lestari','Zahra Hidayat',NULL,'081292289986','Karyawan Swasta',NULL,2,7,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(121,'20250050','0084774736','Yoga Lestari','L','Kab. Mekar Sari','2011-01-28','Islam','Jl. Melati No. 90, Kota Cendekia','085787330880',NULL,'Aldi Purnama','Aisyah Ramadhan',NULL,'081233686589','PNS',NULL,2,7,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(122,'20250051','0074610474','Joko Aprilia','L','Kota Cendekia','2011-08-24','Islam','Jl. Melati No. 95, Kota Cendekia','085727614478',NULL,'Joko Setiawan','Hana Wijaya',NULL,'081237729319','Wiraswasta',NULL,2,7,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(123,'20250052','0022026265','Rani Permata','P','Kota Cendekia','2011-04-30','Islam','Jl. Melati No. 31, Kota Cendekia','085799424315',NULL,'Eko Hidayat','Kirana Ramadhan',NULL,'081231769132','Wiraswasta',NULL,2,7,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(124,'20250053','0038277695','Ulfa Kurniawan','P','Kab. Mekar Sari','2011-01-03','Islam','Jl. Melati No. 11, Kota Cendekia','085715257923',NULL,'Ahmad Ramadhan','Zahra Ramadhan',NULL,'081274677092','Petani',NULL,3,8,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(125,'20250054','0060816382','Indah Firmansyah','P','Kota Mandala','2010-12-18','Islam','Jl. Melati No. 83, Kota Cendekia','085774725319',NULL,'Oky Hidayat','Citra Firmansyah',NULL,'081229009901','PNS',NULL,3,8,2025,'active',NULL,NULL,'2026-11-11 09:00:58','2026-11-11 09:00:58'),
(126,'20250055','0014374956','Gilang Utami','L','Kab. Mekar Sari','2011-05-26','Islam','Jl. Melati No. 18, Kota Cendekia','085788180196',NULL,'Oky Rahmawati','Hana Permata',NULL,'081243258599','Wiraswasta',NULL,3,8,2025,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(127,'20250056','0068346127','Yasmin Kurniawan','P','Kab. Mekar Sari','2011-02-01','Islam','Jl. Melati No. 2, Kota Cendekia','085743595732',NULL,'Oky Utami','Jasmine Firmansyah',NULL,'081216285904','Karyawan Swasta',NULL,3,8,2025,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(128,'20250057','0025580737','Bagas Utami','L','Kota Mandala','2011-01-11','Islam','Jl. Melati No. 92, Kota Cendekia','085774756802',NULL,'Lukman Kusuma','Kirana Nugraha',NULL,'081217020649','Wiraswasta',NULL,3,8,2025,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(129,'20250058','0046647550','Yasmin Nugraha','P','Kota Cendekia','2011-06-15','Islam','Jl. Melati No. 5, Kota Cendekia','085743537084',NULL,'Kevin Syahputra','Elsa Hidayat',NULL,'081240843247','PNS',NULL,3,8,2025,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(130,'20250059','0095161652','Budi Maharani','L','Kab. Mekar Sari','2011-05-22','Islam','Jl. Melati No. 11, Kota Cendekia','085723398815',NULL,'Kevin Aprilia','Tiara Lestari',NULL,'081254236386','Karyawan Swasta',NULL,3,8,2025,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(131,'20250060','0020275292','Satria Kurniawan','L','Kota Mandala','2011-08-08','Islam','Jl. Melati No. 35, Kota Cendekia','085775747437',NULL,'Satria Nugraha','Putri Aprilia',NULL,'081219661147','Wiraswasta',NULL,3,8,2025,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(132,'20250061','0017360058','Hana Santoso','P','Kab. Mekar Sari','2011-08-04','Islam','Jl. Melati No. 59, Kota Cendekia','085734838690',NULL,'Naufal Rahmawati','Hana Kurniawan',NULL,'081259054333','PNS',NULL,3,8,2025,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(133,'20250062','0082753016','Bunga Santoso','P','Kota Cendekia','2011-02-09','Islam','Jl. Melati No. 20, Kota Cendekia','085787266271',NULL,'Joko Utami','Tiara Purnama',NULL,'081290992694','PNS',NULL,3,8,2025,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(134,'20250063','0058353367','Yoga Hidayat','L','Kota Mandala','2011-06-18','Islam','Jl. Melati No. 33, Kota Cendekia','085756653946',NULL,'Eko Kusuma','Vina Aprilia',NULL,'081216404387','Petani',NULL,3,8,2025,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(135,'20250064','0069578396','Jasmine Saputra','P','Kab. Mekar Sari','2011-09-26','Islam','Jl. Melati No. 55, Kota Cendekia','085731196228',NULL,'Eko Maharani','Ulfa Permata',NULL,'081219514168','Karyawan Swasta',NULL,3,8,2025,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(136,'20250065','0025568228','Elsa Kurniawan','P','Kota Cendekia','2011-02-17','Islam','Jl. Melati No. 89, Kota Cendekia','085769964376',NULL,'Dimas Permata','Olivia Lestari',NULL,'081273001835','Petani',NULL,3,8,2025,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(137,'20250066','0053082794','Ahmad Santoso','L','Kota Mandala','2011-11-08','Islam','Jl. Melati No. 78, Kota Cendekia','085793394197',NULL,'Daffa Purnama','Aisyah Permata',NULL,'081256330589','Karyawan Swasta',NULL,3,8,2025,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(138,'20250067','0050750177','Aisyah Anggraini','P','Kota Cendekia','2011-02-18','Islam','Jl. Melati No. 42, Kota Cendekia','085749263031',NULL,'Eko Aprilia','Gita Maharani',NULL,'081254952771','Karyawan Swasta',NULL,3,8,2025,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(139,'20240001','0075024531','Irfan Aprilia','L','Kota Cendekia','2010-03-28','Islam','Jl. Melati No. 18, Kota Cendekia','085729819572',NULL,'Daffa Saputra','Tiara Purnama',NULL,'081239005672','Guru',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(140,'20240002','0022039597','Gilang Saputra','L','Kota Mandala','2010-04-12','Islam','Jl. Melati No. 48, Kota Cendekia','085745210742',NULL,'Yoga Kurniawan','Rani Utami',NULL,'081220795627','Petani',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(141,'20240003','0099511391','Eko Firmansyah','L','Kab. Mekar Sari','2010-05-05','Islam','Jl. Melati No. 93, Kota Cendekia','085790584119',NULL,'Yoga Saputra','Elsa Pratama',NULL,'081229573851','Karyawan Swasta',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(142,'20240004','0027566630','Fajar Lestari','L','Kab. Mekar Sari','2010-07-15','Islam','Jl. Melati No. 98, Kota Cendekia','085797201241',NULL,'Budi Pratama','Gita Saputra',NULL,'081243678764','Wiraswasta',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(143,'20240005','0081624749','Aisyah Aprilia','P','Kota Mandala','2010-03-01','Islam','Jl. Melati No. 79, Kota Cendekia','085742665754',NULL,'Satria Ramadhan','Hana Purnama',NULL,'081214264182','Guru',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(144,'20240006','0073842080','Dewi Utami','P','Kab. Mekar Sari','2010-05-12','Islam','Jl. Melati No. 79, Kota Cendekia','085729692926',NULL,'Aldi Pratama','Jasmine Firmansyah',NULL,'081242460661','Petani',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(145,'20240007','0065567837','Joko Hidayat','L','Kota Mandala','2010-09-11','Islam','Jl. Melati No. 15, Kota Cendekia','085786050660',NULL,'Kevin Anggraini','Hana Purnama',NULL,'081241930740','Guru',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(146,'20240008','0011265501','Jasmine Hidayat','P','Kota Cendekia','2009-11-22','Islam','Jl. Melati No. 50, Kota Cendekia','085779259584',NULL,'Irfan Lestari','Putri Santoso',NULL,'081275218880','PNS',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(147,'20240009','0036264731','Rizky Lestari','L','Kab. Mekar Sari','2010-04-10','Islam','Jl. Melati No. 28, Kota Cendekia','085727694154',NULL,'Satria Maharani','Elsa Ramadhan',NULL,'081290271889','PNS',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(148,'20240010','0052408817','Dimas Anggraini','L','Kota Cendekia','2010-10-31','Islam','Jl. Melati No. 22, Kota Cendekia','085762368637',NULL,'Aldi Firmansyah','Dewi Rahmawati',NULL,'081268068113','Guru',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(149,'20240011','0077518488','Jasmine Kurniawan','P','Kota Cendekia','2010-05-19','Islam','Jl. Melati No. 22, Kota Cendekia','085787489002',NULL,'Candra Kusuma','Putri Rahmawati',NULL,'081254832076','PNS',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(150,'20240012','0076420681','Yoga Lestari','L','Kota Mandala','2009-11-17','Islam','Jl. Melati No. 52, Kota Cendekia','085754749280',NULL,'Yoga Syahputra','Olivia Syahputra',NULL,'081254348796','PNS',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(151,'20240013','0049386136','Taufik Rahmawati','L','Kab. Mekar Sari','2010-04-25','Islam','Jl. Melati No. 71, Kota Cendekia','085727750009',NULL,'Candra Ramadhan','Olivia Kurniawan',NULL,'081212084273','Petani',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(152,'20240014','0078486467','Joko Pratama','L','Kota Mandala','2010-03-08','Islam','Jl. Melati No. 51, Kota Cendekia','085736786930',NULL,'Eko Nugraha','Olivia Permata',NULL,'081274634287','PNS',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(153,'20240015','0065684858','Kirana Setiawan','P','Kab. Mekar Sari','2009-12-13','Islam','Jl. Melati No. 37, Kota Cendekia','085724320686',NULL,'Ahmad Santoso','Zahra Anggraini',NULL,'081278460534','PNS',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(154,'20240016','0041734270','Eko Pratama','L','Kab. Mekar Sari','2010-02-11','Islam','Jl. Melati No. 2, Kota Cendekia','085728571986',NULL,'Candra Kurniawan','Ulfa Pratama',NULL,'081260865589','Karyawan Swasta',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(155,'20240017','0045655498','Rizky Pratama','L','Kab. Mekar Sari','2010-05-04','Islam','Jl. Melati No. 51, Kota Cendekia','085714379026',NULL,'Aldi Kurniawan','Tiara Permata',NULL,'081217268273','Petani',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(156,'20240018','0010827430','Gilang Santoso','L','Kab. Mekar Sari','2010-01-15','Islam','Jl. Melati No. 3, Kota Cendekia','085777587916',NULL,'Candra Pratama','Zahra Maharani',NULL,'081290032616','Karyawan Swasta',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(157,'20240019','0043924184','Daffa Kurniawan','L','Kota Mandala','2010-09-14','Islam','Jl. Melati No. 24, Kota Cendekia','085784326802',NULL,'Yoga Syahputra','Maya Firmansyah',NULL,'081210490501','Wiraswasta',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(158,'20240020','0032622503','Wulan Permata','P','Kota Cendekia','2010-01-23','Islam','Jl. Melati No. 90, Kota Cendekia','085794696228',NULL,'Yoga Purnama','Olivia Saputra',NULL,'081280536740','Wiraswasta',NULL,1,9,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(159,'20240021','0036608022','Olivia Pratama','P','Kota Mandala','2010-06-30','Islam','Jl. Melati No. 55, Kota Cendekia','085768646187',NULL,'Rizky Setiawan','Gita Lestari',NULL,'081262756725','Petani',NULL,1,10,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(160,'20240022','0080421376','Indah Aprilia','P','Kab. Mekar Sari','2010-07-03','Islam','Jl. Melati No. 80, Kota Cendekia','085757923780',NULL,'Dimas Lestari','Zahra Santoso',NULL,'081275332796','Guru',NULL,1,10,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(161,'20240023','0033579321','Olivia Nugraha','P','Kota Cendekia','2010-03-29','Islam','Jl. Melati No. 73, Kota Cendekia','085714373620',NULL,'Rizky Setiawan','Dewi Wijaya',NULL,'081268586586','Guru',NULL,1,10,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(162,'20240024','0017742923','Yoga Pratama','L','Kota Mandala','2010-06-03','Islam','Jl. Melati No. 72, Kota Cendekia','085713226271',NULL,'Gilang Anggraini','Gita Santoso',NULL,'081265122977','PNS',NULL,1,10,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(163,'20240025','0090362170','Maya Kurniawan','P','Kota Mandala','2010-10-15','Islam','Jl. Melati No. 27, Kota Cendekia','085768222284',NULL,'Eko Anggraini','Vina Maharani',NULL,'081251506964','PNS',NULL,1,10,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(164,'20240026','0091504976','Dewi Lestari','P','Kota Mandala','2010-01-02','Islam','Jl. Melati No. 46, Kota Cendekia','085776097587',NULL,'Eko Pratama','Elsa Pratama',NULL,'081221502644','PNS',NULL,1,10,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(165,'20240027','0038313065','Satria Syahputra','L','Kota Mandala','2009-12-05','Islam','Jl. Melati No. 42, Kota Cendekia','085742107009',NULL,'Candra Maharani','Salsabila Santoso',NULL,'081220248614','Wiraswasta',NULL,1,10,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(166,'20240028','0079688503','Gilang Nugraha','L','Kab. Mekar Sari','2010-08-25','Islam','Jl. Melati No. 69, Kota Cendekia','085743054544',NULL,'Yoga Kusuma','Rani Wijaya',NULL,'081231131646','PNS',NULL,1,10,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(167,'20240029','0097616439','Tiara Firmansyah','P','Kab. Mekar Sari','2010-02-17','Islam','Jl. Melati No. 61, Kota Cendekia','085723800192',NULL,'Wahyu Pratama','Fitri Anggraini',NULL,'081299370702','Guru',NULL,1,10,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(168,'20240030','0016758509','Putri Setiawan','P','Kota Cendekia','2010-01-11','Islam','Jl. Melati No. 78, Kota Cendekia','085714469992',NULL,'Joko Kusuma','Elsa Syahputra',NULL,'081285688091','Petani',NULL,1,10,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(169,'20240031','0079481356','Taufik Aprilia','L','Kab. Mekar Sari','2010-02-09','Islam','Jl. Melati No. 14, Kota Cendekia','085727707632',NULL,'Taufik Ramadhan','Jasmine Aprilia',NULL,'081236227891','Guru',NULL,1,10,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(170,'20240032','0081222440','Taufik Santoso','L','Kota Mandala','2009-12-22','Islam','Jl. Melati No. 79, Kota Cendekia','085721079582',NULL,'Fajar Kurniawan','Layla Hidayat',NULL,'081214890929','Guru',NULL,1,10,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(171,'20240033','0094452053','Satria Aprilia','L','Kota Cendekia','2010-09-28','Islam','Jl. Melati No. 58, Kota Cendekia','085754861556',NULL,'Satria Nugraha','Dewi Lestari',NULL,'081216896489','Karyawan Swasta',NULL,1,10,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(172,'20240034','0026856479','Yasmin Santoso','P','Kota Mandala','2010-02-07','Islam','Jl. Melati No. 77, Kota Cendekia','085789862228',NULL,'Hendra Nugraha','Zahra Setiawan',NULL,'081238709295','PNS',NULL,1,10,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(173,'20240035','0041294488','Dimas Rahmawati','L','Kota Cendekia','2010-03-23','Islam','Jl. Melati No. 67, Kota Cendekia','085744374715',NULL,'Candra Firmansyah','Indah Purnama',NULL,'081245013608','Guru',NULL,1,10,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(174,'20240036','0057071906','Gilang Pratama','L','Kota Mandala','2010-02-11','Islam','Jl. Melati No. 96, Kota Cendekia','085792337787',NULL,'Ahmad Syahputra','Olivia Setiawan',NULL,'081258581524','Wiraswasta',NULL,2,11,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(175,'20240037','0030748083','Vina Kurniawan','P','Kota Mandala','2010-06-25','Islam','Jl. Melati No. 77, Kota Cendekia','085737650281',NULL,'Satria Hidayat','Salsabila Nugraha',NULL,'081265095748','Petani',NULL,2,11,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(176,'20240038','0072385959','Tiara Saputra','P','Kab. Mekar Sari','2010-04-25','Islam','Jl. Melati No. 47, Kota Cendekia','085743771849',NULL,'Wahyu Hidayat','Zahra Wijaya',NULL,'081215035490','Guru',NULL,2,11,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(177,'20240039','0074138827','Rizky Syahputra','L','Kota Mandala','2010-07-01','Islam','Jl. Melati No. 81, Kota Cendekia','085792423732',NULL,'Satria Wijaya','Vina Utami',NULL,'081277955164','Guru',NULL,2,11,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(178,'20240040','0094725898','Hendra Saputra','L','Kota Mandala','2010-06-17','Islam','Jl. Melati No. 18, Kota Cendekia','085729769790',NULL,'Joko Saputra','Wulan Hidayat',NULL,'081276547472','Petani',NULL,2,11,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(179,'20240041','0030877461','Irfan Nugraha','L','Kota Mandala','2010-02-25','Islam','Jl. Melati No. 76, Kota Cendekia','085793910331',NULL,'Dimas Maharani','Aisyah Lestari',NULL,'081291150341','Wiraswasta',NULL,2,11,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(180,'20240042','0041456661','Vina Santoso','P','Kota Cendekia','2010-01-16','Islam','Jl. Melati No. 91, Kota Cendekia','085765280903',NULL,'Kevin Permata','Yasmin Santoso',NULL,'081280095960','Wiraswasta',NULL,2,11,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(181,'20240043','0069369188','Yasmin Anggraini','P','Kota Mandala','2010-03-30','Islam','Jl. Melati No. 64, Kota Cendekia','085792849094',NULL,'Irfan Wijaya','Olivia Syahputra',NULL,'081248184199','Wiraswasta',NULL,2,11,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(182,'20240044','0062597253','Aldi Saputra','L','Kab. Mekar Sari','2009-11-22','Islam','Jl. Melati No. 17, Kota Cendekia','085751488110',NULL,'Eko Kusuma','Hana Rahmawati',NULL,'081264593059','Wiraswasta',NULL,2,11,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(183,'20240045','0042147655','Joko Setiawan','L','Kab. Mekar Sari','2009-12-25','Islam','Jl. Melati No. 78, Kota Cendekia','085759711385',NULL,'Dimas Utami','Dewi Wijaya',NULL,'081246323205','PNS',NULL,2,11,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(184,'20240046','0058497668','Oky Firmansyah','L','Kota Mandala','2010-01-10','Islam','Jl. Melati No. 43, Kota Cendekia','085753805749',NULL,'Eko Nugraha','Salsabila Santoso',NULL,'081227737868','PNS',NULL,2,11,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(185,'20240047','0072147379','Candra Wijaya','L','Kota Mandala','2010-04-06','Islam','Jl. Melati No. 21, Kota Cendekia','085756530843',NULL,'Hendra Lestari','Aisyah Purnama',NULL,'081232703767','Guru',NULL,2,11,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(186,'20240048','0042475114','Fajar Maharani','L','Kota Mandala','2010-05-22','Islam','Jl. Melati No. 48, Kota Cendekia','085763571775',NULL,'Irfan Rahmawati','Aisyah Saputra',NULL,'081227934200','Petani',NULL,2,11,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(187,'20240049','0021370001','Jasmine Permata','P','Kota Cendekia','2010-03-17','Islam','Jl. Melati No. 49, Kota Cendekia','085719599349',NULL,'Dimas Syahputra','Zahra Purnama',NULL,'081216484331','Guru',NULL,2,11,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(188,'20240050','0047517654','Kirana Santoso','P','Kab. Mekar Sari','2009-12-09','Islam','Jl. Melati No. 3, Kota Cendekia','085741656047',NULL,'Yoga Anggraini','Yasmin Rahmawati',NULL,'081229832833','Guru',NULL,3,12,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(189,'20240051','0040129426','Oky Nugraha','L','Kota Mandala','2010-04-30','Islam','Jl. Melati No. 82, Kota Cendekia','085725104630',NULL,'Kevin Wijaya','Nabila Permata',NULL,'081255288659','PNS',NULL,3,12,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(190,'20240052','0059264608','Rani Maharani','P','Kota Mandala','2010-04-06','Islam','Jl. Melati No. 18, Kota Cendekia','085712313739',NULL,'Naufal Purnama','Layla Utami',NULL,'081259162455','Karyawan Swasta',NULL,3,12,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(191,'20240053','0010878131','Yoga Pratama','L','Kab. Mekar Sari','2010-02-20','Islam','Jl. Melati No. 24, Kota Cendekia','085757664618',NULL,'Fajar Wijaya','Yasmin Lestari',NULL,'081296058934','Petani',NULL,3,12,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(192,'20240054','0014581253','Rani Ramadhan','P','Kota Cendekia','2010-02-20','Islam','Jl. Melati No. 53, Kota Cendekia','085736331770',NULL,'Wahyu Pratama','Yasmin Wijaya',NULL,'081298922929','Wiraswasta',NULL,3,12,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(193,'20240055','0086131795','Bagas Maharani','L','Kab. Mekar Sari','2010-07-10','Islam','Jl. Melati No. 24, Kota Cendekia','085746099853',NULL,'Wahyu Firmansyah','Tiara Anggraini',NULL,'081261232547','Petani',NULL,3,12,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(194,'20240056','0093597996','Oky Syahputra','L','Kota Cendekia','2010-11-06','Islam','Jl. Melati No. 40, Kota Cendekia','085724411310',NULL,'Satria Purnama','Dewi Kurniawan',NULL,'081225322249','Petani',NULL,3,12,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(195,'20240057','0066677173','Lukman Kusuma','L','Kota Cendekia','2010-01-11','Islam','Jl. Melati No. 4, Kota Cendekia','085743049316',NULL,'Gilang Setiawan','Citra Hidayat',NULL,'081259375101','Guru',NULL,3,12,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(196,'20240058','0057754077','Tiara Anggraini','P','Kab. Mekar Sari','2010-09-02','Islam','Jl. Melati No. 8, Kota Cendekia','085731203854',NULL,'Kevin Setiawan','Layla Lestari',NULL,'081276410924','Petani',NULL,3,12,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(197,'20240059','0031169828','Yasmin Utami','P','Kota Cendekia','2009-12-28','Islam','Jl. Melati No. 48, Kota Cendekia','085716996619',NULL,'Rizky Hidayat','Ulfa Utami',NULL,'081255836801','Petani',NULL,3,12,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(198,'20240060','0069497832','Taufik Ramadhan','L','Kota Cendekia','2010-01-31','Islam','Jl. Melati No. 95, Kota Cendekia','085776394462',NULL,'Dimas Purnama','Fitri Setiawan',NULL,'081252052152','Wiraswasta',NULL,3,12,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(199,'20240061','0074319641','Maya Syahputra','P','Kota Cendekia','2010-09-21','Islam','Jl. Melati No. 30, Kota Cendekia','085719076035',NULL,'Eko Anggraini','Rani Pratama',NULL,'081268207825','Wiraswasta',NULL,3,12,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(200,'20240062','0035591830','Wahyu Permata','L','Kota Mandala','2010-08-28','Islam','Jl. Melati No. 79, Kota Cendekia','085784453748',NULL,'Naufal Purnama','Kirana Nugraha',NULL,'081287905801','Karyawan Swasta',NULL,3,12,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(201,'20240063','0060485265','Lukman Aprilia','L','Kota Cendekia','2010-02-07','Islam','Jl. Melati No. 67, Kota Cendekia','085787779202',NULL,'Rizky Saputra','Salsabila Anggraini',NULL,'081273541069','PNS',NULL,3,12,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(202,'20240064','0099074283','Hendra Wijaya','L','Kota Mandala','2010-07-29','Islam','Jl. Melati No. 61, Kota Cendekia','085735539146',NULL,'Satria Permata','Jasmine Wijaya',NULL,'081283325260','Karyawan Swasta',NULL,3,12,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(203,'20240065','0026121010','Nabila Santoso','P','Kota Cendekia','2010-08-08','Islam','Jl. Melati No. 45, Kota Cendekia','085717871136',NULL,'Ahmad Firmansyah','Nabila Firmansyah',NULL,'081284531755','PNS',NULL,3,12,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(204,'20240066','0029835836','Bagas Maharani','L','Kota Mandala','2009-12-27','Islam','Jl. Melati No. 82, Kota Cendekia','085753785235',NULL,'Putra Ramadhan','Aisyah Kusuma',NULL,'081236214910','Petani',NULL,3,12,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(205,'20240067','0062520175','Wulan Kurniawan','P','Kab. Mekar Sari','2010-01-17','Islam','Jl. Melati No. 73, Kota Cendekia','085760540934',NULL,'Fajar Nugraha','Jasmine Ramadhan',NULL,'081220371708','Guru',NULL,3,12,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(206,'20240068','0016535365','Satria Permata','L','Kab. Mekar Sari','2010-06-06','Islam','Jl. Melati No. 81, Kota Cendekia','085743447792',NULL,'Daffa Anggraini','Aisyah Saputra',NULL,'081223799623','PNS',NULL,3,12,2024,'active',NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(207,'20270001','0069953102','Kevin Purnama','L','Kab. Mekar Sari','2011-05-05','Islam','Jl. Kenanga No. 28 RT 06/06 Mekar Jaya Cendekia Utara Kota Mandala','083873778846','pendaftar7038c5J@contoh.test','Muhammad Wijaya','Zahra Saputra',NULL,'081248372435','Wiraswasta',NULL,1,1,2027,'active',1,NULL,'2026-11-11 09:01:23','2026-11-11 09:01:23');
/*!40000 ALTER TABLE `students` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `teachers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `teachers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nip` varchar(30) DEFAULT NULL,
  `nuptk` varchar(30) DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `gender` varchar(1) NOT NULL DEFAULT 'L',
  `birth_place` varchar(80) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `religion` varchar(20) DEFAULT NULL,
  `position` varchar(80) NOT NULL DEFAULT 'Guru Mata Pelajaran',
  `subject` varchar(100) DEFAULT NULL,
  `employment_status` varchar(30) NOT NULL DEFAULT 'GTY',
  `education` varchar(20) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `join_date` date DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `show_on_site` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `teachers_nip_unique` (`nip`),
  KEY `teachers_name_index` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `teachers` WRITE;
/*!40000 ALTER TABLE `teachers` DISABLE KEYS */;
INSERT INTO `teachers` VALUES
(1,'198403152016011000',NULL,'Dra. Siti Rahmawati, M.Pd.','P','Kota Cendekia','1990-09-12','Islam','Kepala Sekolah','Bahasa Indonesia','PNS','S2','081319495309','dra.siti.rahmawati@sman-cendekia.sch.id',NULL,'2011-11-11',NULL,'Pendidik berdedikasi bidang Bahasa Indonesia.',1,1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(2,'197709152016011001',NULL,'Drs. Bambang Hartono','L','Kota Cendekia','1981-09-16','Islam','Wakil Kepala Sekolah','Matematika','PNS','S1','081314917501','drs.bambang.hartono@sman-cendekia.sch.id',NULL,'2020-11-11',NULL,'Pendidik berdedikasi bidang Matematika.',1,1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(3,'198701152016021002',NULL,'Rina Marlina, S.Pd.','P','Kota Cendekia','1991-03-30','Islam','Wakil Kepala Sekolah','Biologi','PNS','S1','081319453715','rina.marlina@sman-cendekia.sch.id',NULL,'2011-11-11',NULL,'Pendidik berdedikasi bidang Biologi.',1,1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(4,NULL,NULL,'Agus Setiyadi, S.Kom.','L','Kota Cendekia','1973-02-04','Islam','Staf Tata Usaha','Administrasi','GTY','S1','081317620529','agus.setiyadi@sman-cendekia.sch.id',NULL,'2009-11-11',NULL,'Pendidik berdedikasi bidang Administrasi.',1,1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(5,NULL,NULL,'Yuni Astuti, S.E.','P','Kota Cendekia','1978-06-30','Islam','Bendahara','Keuangan','GTY','S1','081316149671','yuni.astuti@sman-cendekia.sch.id',NULL,'2020-11-11',NULL,'Pendidik berdedikasi bidang Keuangan.',1,1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(6,NULL,NULL,'Hendri Gunawan, S.Pd.','L','Kota Cendekia','1974-11-07','Islam','Pustakawan','Perpustakaan','GTY','S1','081318135944','hendri.gunawan@sman-cendekia.sch.id',NULL,'2014-11-11',NULL,'Pendidik berdedikasi bidang Perpustakaan.',1,1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(7,'199001152019021006',NULL,'Dewi Anggraini, S.Pd.','P','Kota Cendekia','1979-07-21','Islam','Wali Kelas','Fisika','PPPK','S1','081317223740','dewi.anggraini@sman-cendekia.sch.id',NULL,'2023-11-11',NULL,'Pendidik berdedikasi bidang Fisika.',1,1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(8,'198508152011021007',NULL,'Fajar Nugroho, M.Pd.','L','Kota Cendekia','1979-09-09','Islam','Wali Kelas','Kimia','PNS','S2','081319015079','fajar.nugroho@sman-cendekia.sch.id',NULL,'2021-11-11',NULL,'Pendidik berdedikasi bidang Kimia.',1,1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(9,NULL,NULL,'Laila Fitriani, S.S.','P','Kota Cendekia','1992-06-26','Islam','Wali Kelas','Bahasa Inggris','GTY','S1','081319231680','laila.fitriani@sman-cendekia.sch.id',NULL,'2022-11-11',NULL,'Pendidik berdedikasi bidang Bahasa Inggris.',1,1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(10,NULL,NULL,'Taufik Hidayat, S.Pd.','L','Kota Cendekia','1995-03-09','Islam','Wali Kelas','Sejarah','GTY','S1','081317369046','taufik.hidayat@sman-cendekia.sch.id',NULL,'2017-11-11',NULL,'Pendidik berdedikasi bidang Sejarah.',1,1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(11,NULL,NULL,'Maya Kusuma, S.Pd.','P','Kota Cendekia','1972-09-28','Islam','Wali Kelas','Ekonomi','GTT','S1','081314438096','maya.kusuma@sman-cendekia.sch.id',NULL,'2022-11-11',NULL,'Pendidik berdedikasi bidang Ekonomi.',1,1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(12,NULL,NULL,'Rizal Pratama, S.Pd.','L','Kota Cendekia','1993-09-16','Islam','Wali Kelas','Geografi','GTT','S1','081319361519','rizal.pratama@sman-cendekia.sch.id',NULL,'2009-11-11',NULL,'Pendidik berdedikasi bidang Geografi.',1,1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(13,NULL,NULL,'Nur Aini, S.Psi.','P','Kota Cendekia','1987-10-24','Islam','Guru BK','Bimbingan Konseling','GTY','S1','081318558836','nur.aini@sman-cendekia.sch.id',NULL,'2015-11-11',NULL,'Pendidik berdedikasi bidang Bimbingan Konseling.',1,1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(14,'199006152014011003',NULL,'Surya Wijaya, S.Pd.','L','Kota Cendekia','1971-10-21','Islam','Wali Kelas','Penjas','PPPK','S1','081313853910','surya.wijaya@sman-cendekia.sch.id',NULL,'2014-11-11',NULL,'Pendidik berdedikasi bidang Penjas.',1,1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(15,NULL,NULL,'Winda Lestari, S.Sn.','P','Kota Cendekia','1984-02-29','Islam','Wali Kelas','Seni Budaya','GTT','S1','081317881626','winda.lestari@sman-cendekia.sch.id',NULL,'2021-11-11',NULL,'Pendidik berdedikasi bidang Seni Budaya.',1,1,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(16,NULL,NULL,'Doni Firmansyah, S.Kom.','L','Kota Cendekia','1984-05-24','Islam','Wali Kelas','Informatika','GTY','S1','081318676040','doni.firmansyah@sman-cendekia.sch.id',NULL,'2016-11-11',NULL,'Pendidik berdedikasi bidang Informatika.',1,1,'2026-11-11 09:00:57','2026-11-11 09:00:57');
/*!40000 ALTER TABLE `teachers` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `role` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=77 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Administrator','admin@sekolah.test','081200000001','admin','$2y$12$3ckmkhTifON0qmkxzIAcI.o8U2MIeCGoUn9jhrGtpYTIc8UAeEpyq',NULL,1,NULL,NULL,'2026-11-11 09:00:55','2026-11-11 09:00:55'),
(2,'Dra. Siti Rahmawati, M.Pd.','kepsek@sekolah.test','08120000100','kepsek','$2y$12$lpm3hExec9x755W2mPPhJet/rgukuhS8XmnlsooHko.Kx8Tqp7IFq',NULL,1,NULL,NULL,'2026-11-11 09:00:56','2026-11-11 09:00:56'),
(3,'Drs. Bambang Hartono','ketua@sekolah.test','08120000101','ketua_ppdb','$2y$12$4nZZS66CTcoxUtyPMX5gUuTzC9bv3aOSZ.KV1f6XgGwYHFy4dsRv.',NULL,1,NULL,NULL,'2026-11-11 09:00:56','2026-11-11 09:00:56'),
(4,'Rina Marlina, S.Pd.','panitia@sekolah.test','08120000102','panitia','$2y$12$ztBfhGc37UJd2B6/uRD2AuE2wlPqplXKC6TW7rMxeVLVlD7IaosHq',NULL,1,NULL,NULL,'2026-11-11 09:00:56','2026-11-11 09:00:56'),
(5,'Yuni Astuti, S.E.','bendahara@sekolah.test','08120000103','bendahara','$2y$12$0Q7orVO9cHsanJUGo4wwTuNJaCZWIOJrqGYx3YoQArf3Ap0EoJrci',NULL,1,NULL,NULL,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(6,'Agus Setiyadi','operator@sekolah.test','08120000104','operator','$2y$12$Q11PtxTs3Apc4WWMxYoezu98LGdTl4zPfxyzBd51SHOpKzkjfCYv6',NULL,1,NULL,NULL,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(7,'Dinda Pramesti, S.I.Kom.','humas@sekolah.test','08120000105','humas','$2y$12$BynaLd6Cj0nl.cH29A.oQOwkaeixRW5IJsVqXtfMC9jOLEpodigXW',NULL,1,NULL,NULL,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(8,'Hendri Gunawan, S.Pd.','pustakawan@sekolah.test','08120000106','pustakawan','$2y$12$4D5rX9e0gA9nJUsdmsaLLORENQPcEgwBR/jMV83C.1jtgNGkbJS/C',NULL,1,NULL,NULL,'2026-11-11 09:00:57','2026-11-11 09:00:57'),
(9,'Kevin Purnama','pendaftar7038c5J@contoh.test','083873778846','pendaftar','$2y$12$6H8c.P3JZADpCvRRP.grHup6XldoXzCArRepgTysJ03yyQYw/5f7O',NULL,1,NULL,NULL,'2026-11-11 09:00:59','2026-11-11 09:00:59'),
(10,'Wahyu Saputra','pendaftar5620f0T@contoh.test','083885347547','pendaftar','$2y$12$eEXlXynunPpsk8QaPoNMHOeFuBfit6j2QNUDMla5K2R2qbnjPNV4a',NULL,1,NULL,NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(11,'Daffa Nugraha','pendaftar4402Y5Y@contoh.test','083843916624','pendaftar','$2y$12$Pprhjfg5EagO1wX4l0oe8Og30UA8X.3gwNOJze8Im//.4sAbl2HjW',NULL,1,NULL,NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(12,'Yasmin Santoso','pendaftar61339kQ@contoh.test','083837866926','pendaftar','$2y$12$zurlK03HMDr9EadqGhTwae4OG3a3yUTP0M3OewL6NgtTm7yWsDHL6',NULL,1,NULL,NULL,'2026-11-11 09:01:00','2026-11-11 09:01:00'),
(13,'Zahra Hidayat','pendaftar3999xPT@contoh.test','083826594768','pendaftar','$2y$12$ksHW2XnIwcV50I.YLhBw4uTnsiloVl5eC.G/7eoRmVi1VmxJHS2ty',NULL,1,NULL,NULL,'2026-11-11 09:01:01','2026-11-11 09:01:01'),
(14,'Aldi Saputra','pendaftar5896cX4@contoh.test','083832400789','pendaftar','$2y$12$KjeMekJF9ZqvBl72/Fphxer4PEUuaoMk3X5qLjP7UhbPBJ3X3WAzu',NULL,1,NULL,NULL,'2026-11-11 09:01:01','2026-11-11 09:01:01'),
(15,'Wulan Santoso','pendaftar4637pho@contoh.test','083895674172','pendaftar','$2y$12$L6si9payczeMKxV5DI4N2.AYVx.kmejnvQ4Pd/qoKUzbE2sd7e7cO',NULL,1,NULL,NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(16,'Dimas Saputra','pendaftar3139EMT@contoh.test','083874048365','pendaftar','$2y$12$oVR3zqsFD24AsRW5TQqd3uhHB3rvOzbLHzX.HvqK./xPF.c6.WYmK',NULL,1,NULL,NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(17,'Dimas Purnama','pendaftar8147kdb@contoh.test','083864771641','pendaftar','$2y$12$5K8Bcjl1uB2/pRvajzmTaOkqMMt/8MreolSrYoOHomxpQck9KaHvu',NULL,1,NULL,NULL,'2026-11-11 09:01:02','2026-11-11 09:01:02'),
(18,'Lukman Setiawan','pendaftar7169jdA@contoh.test','083880348341','pendaftar','$2y$12$OdFpyQ/fnEka94fIc4mqeu9QZDHEySNv7HQqzYBf4PZrEj3XYZbBq',NULL,1,NULL,NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(19,'Citra Santoso','pendaftar7520AJ2@contoh.test','083897117518','pendaftar','$2y$12$cMNaxNV.uM741TNtAMjC5.BQtFht4isfrJ2HRfDOjz/xk2NGozTGi',NULL,1,NULL,NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(20,'Kirana Purnama','pendaftar5873bkY@contoh.test','083888933855','pendaftar','$2y$12$BDUpjJeKWigsOzWhVBZZq.vXNfVos2unsCZRWoWToTCztksMvyW.i',NULL,1,NULL,NULL,'2026-11-11 09:01:03','2026-11-11 09:01:03'),
(21,'Elsa Lestari','pendaftar1475dh3@contoh.test','083892472678','pendaftar','$2y$12$igtJ.1c.fqWzBJJSlXeNweCw0WQudMtLmOp5HK6g2ZQudahfzFnb2',NULL,1,NULL,NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(22,'Dimas Purnama','pendaftar3929vpE@contoh.test','083895348238','pendaftar','$2y$12$liOxw7VCKvTY7rPW4hSPO.3FOlXLb3bq/XVhHaQ5PH7GiuPgtT1pS',NULL,1,NULL,NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(23,'Ulfa Purnama','pendaftar59141RQ@contoh.test','083865481981','pendaftar','$2y$12$P.1X.3HiJ2P.FSGzlPasZef0I5k5QQUR9u72ncQwE4iOIyYAgzhG6',NULL,1,NULL,NULL,'2026-11-11 09:01:04','2026-11-11 09:01:04'),
(24,'Lukman Syahputra','pendaftar54471TU@contoh.test','083813334841','pendaftar','$2y$12$IYkOKSLOV6Qi2rGajUX/su87ba6Upb5RoKUmdkrzcfcRZPh7F4pqG',NULL,1,NULL,NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(25,'Irfan Permata','pendaftar8251Tij@contoh.test','083811301375','pendaftar','$2y$12$TWZHTs5Ozo3Mul37WbPfDu1QwBjwjV09cQkVK/ASGVaKXn/NpCi5.',NULL,1,NULL,NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(26,'Yasmin Setiawan','pendaftar3845krh@contoh.test','083836001283','pendaftar','$2y$12$UBt7AAbYlH/my0BSRStgVuj7LC6PxOEY2I4towBnZnK9FMwyOFx5W',NULL,1,NULL,NULL,'2026-11-11 09:01:05','2026-11-11 09:01:05'),
(27,'Gilang Purnama','pendaftar91383mH@contoh.test','083885772291','pendaftar','$2y$12$G589Q/laYzQd9SeyucULNOcKmn9UxlP.ytJ9aehcpmOXwO.v6M/Ta',NULL,1,NULL,NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(28,'Gilang Wijaya','pendaftar9939Kzl@contoh.test','083832722937','pendaftar','$2y$12$FtyxWMbbFeCE75CDR/k4Nuzafalj9x5m7nudkaT0iW0PQkQ1FOjru',NULL,1,NULL,NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(29,'Eko Kusuma','pendaftar9195cMl@contoh.test','083843217096','pendaftar','$2y$12$rAFdhi.gbimF/U1DNFdt7ueMBWMed38GSTSm4ZfU2g7UumRfvyTt2',NULL,1,NULL,NULL,'2026-11-11 09:01:06','2026-11-11 09:01:06'),
(30,'Fitri Lestari','pendaftar6918lRE@contoh.test','083834776949','pendaftar','$2y$12$eod6m1mUimreRAbXPRncBuizhXdvvJ9dazeYQjFZPEOm5PjLwteBS',NULL,1,NULL,NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(31,'Salsabila Permata','pendaftar323702E@contoh.test','083857795564','pendaftar','$2y$12$Y.3p3hjYK/.jF02HlVahX.JWNFv0ZJe.0QEmMa5jlkwF2OP6UKIaa',NULL,1,NULL,NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(32,'Fitri Permata','pendaftar7330IpD@contoh.test','083879527755','pendaftar','$2y$12$97tfrVOZpRCCdd5QtfQaheUIgDD5f.o6bD9/EybZ9NcZf5U6B8H6y',NULL,1,NULL,NULL,'2026-11-11 09:01:07','2026-11-11 09:01:07'),
(33,'Putra Kurniawan','pendaftar5332KF6@contoh.test','083835580515','pendaftar','$2y$12$bM68aJJnHXnAPfQ1VtfSg.jcnzel7kufo8ZNtfbfprVNjqBVZaFEC',NULL,1,NULL,NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(34,'Citra Pratama','pendaftar4981MB2@contoh.test','083896769995','pendaftar','$2y$12$JXLfifk5DJHpGnpYFk2NJe5yDSGuAirF6wZBkKxbHITtk.jXFGCdC',NULL,1,NULL,NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(35,'Putri Syahputra','pendaftar4050bop@contoh.test','083857372556','pendaftar','$2y$12$mW5eS1OAF4VYeUQg5sGwieQXHYeSlvaapYVoobjDSAIq.YtiWRb.2',NULL,1,NULL,NULL,'2026-11-11 09:01:08','2026-11-11 09:01:08'),
(36,'Wahyu Nugraha','pendaftar7599x1z@contoh.test','083852552497','pendaftar','$2y$12$8dDC9OTqCL5QDdDHiVzVm.ccOr0PxP4WGfVGJeUXJemgMAgRi51cC',NULL,1,NULL,NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(37,'Maya Saputra','pendaftar8921CSW@contoh.test','083872328576','pendaftar','$2y$12$nJp26cbM5dCp.oTqzhm0b.ApUdHmLtw8gbxnYRioAmqZiB/hhOyRK',NULL,1,NULL,NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(38,'Fitri Purnama','pendaftar3449U1y@contoh.test','083873718609','pendaftar','$2y$12$bzwHfcDjEooGsh2oo7owZ.Vn0v/.oCWV4b6k/U7XN2rzi4VLnXdRG',NULL,1,NULL,NULL,'2026-11-11 09:01:09','2026-11-11 09:01:09'),
(39,'Nabila Lestari','pendaftar78515B0@contoh.test','083853069012','pendaftar','$2y$12$MvGjU5wSS2ys4QlT0DuOdOSCaq9Wm13tBicp1LHmO8yhkxDyBvb3a',NULL,1,NULL,NULL,'2026-11-11 09:01:10','2026-11-11 09:01:10'),
(40,'Yasmin Hidayat','pendaftar1200FSg@contoh.test','083819471921','pendaftar','$2y$12$zLGDKy8CRbAg/Y5gpqhA3.6UUmC.bFQpLClXmVoGaPVnunHk8IJzS',NULL,1,NULL,NULL,'2026-11-11 09:01:10','2026-11-11 09:01:10'),
(41,'Zahra Syahputra','pendaftar79343L3@contoh.test','083878689306','pendaftar','$2y$12$XwKrVwvDPvRibLoQMMm.OO/7tpxe1MhvGp3JJppdMgpwy2zEwdL5W',NULL,1,NULL,NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(42,'Joko Santoso','pendaftar9296Ubw@contoh.test','083831038371','pendaftar','$2y$12$JEzf0j27k7XD.vFIh2DUHeLRsa3u2pgDCBPEQ751zj0iDFuaU.Bpm',NULL,1,NULL,NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(43,'Daffa Permata','pendaftar8968LUk@contoh.test','083815938146','pendaftar','$2y$12$.cwlBqLgPiBV.Qnu7BGwSuV3NaXTwAMNF1qb7LfMLfQTzP8KXDdgy',NULL,1,NULL,NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(44,'Irfan Maharani','pendaftar5436MNX@contoh.test','083816801212','pendaftar','$2y$12$gX3b7P4/1y6h4Ra85.u8zeZdRYAt7ZaDar0lZc5RqeFAq.8jIEiIe',NULL,1,NULL,NULL,'2026-11-11 09:01:11','2026-11-11 09:01:11'),
(45,'Eko Utami','pendaftar8623Xk4@contoh.test','083876864957','pendaftar','$2y$12$PVqeW1sgNHtdZEsQBr0xLeZ.PhTtne3C1KfroaHCHpEHgyg.MfUdi',NULL,1,NULL,NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(46,'Rizky Permata','pendaftar2329mCg@contoh.test','083862616002','pendaftar','$2y$12$UuqJgJ9cjchDEIxmDPPx.upheK/MFkpjDza/0xeEu/pNGk4KBYlXa',NULL,1,NULL,NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(47,'Indah Anggraini','pendaftar47483NI@contoh.test','083859569344','pendaftar','$2y$12$J5oKKJdJvVG9esaPyfKVk.Ck1I.LEdvU8638pPt6a154MzYfKXoSa',NULL,1,NULL,NULL,'2026-11-11 09:01:12','2026-11-11 09:01:12'),
(48,'Bagas Utami','pendaftar9763DaD@contoh.test','083879497834','pendaftar','$2y$12$Kz/vNOZmcwjME1K11pmxn.dSTt6tioKcmTUmECwDAr7viiV.sVSxO',NULL,1,NULL,NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(49,'Muhammad Setiawan','pendaftar3352YLN@contoh.test','083818809730','pendaftar','$2y$12$FYky/UZ5Y4GYjiP9OCANMeqeqiruGNKEOvwRhPqvArVp.el0zkWWO',NULL,1,NULL,NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(50,'Indah Permata','pendaftar9441XG7@contoh.test','083868882030','pendaftar','$2y$12$YvZ9rl.RRpy5nrhl5H8oyeP4nFOTvCgLePMinvTHOcuFdWTii0DUS',NULL,1,NULL,NULL,'2026-11-11 09:01:13','2026-11-11 09:01:13'),
(51,'Rizky Anggraini','pendaftar5484XMD@contoh.test','083846240424','pendaftar','$2y$12$xUPOHV.XYlbYQ36kq0pkZeTjtbujbLGU67RvWcYnSkVTf8Pud4Nxi',NULL,1,NULL,NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(52,'Candra Firmansyah','pendaftar21841Tk@contoh.test','083856752885','pendaftar','$2y$12$U0HAU/ON4.7On7ae1a.iWO1LZ8ZXYiEaohi0eHbLTz3atakX1lDle',NULL,1,NULL,NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(53,'Jasmine Anggraini','pendaftar1610ygE@contoh.test','083894613848','pendaftar','$2y$12$qYnoN6ALObAM55M3SrDkROB/FbSkqHb0lQagLUaTX780538Cw8kTC',NULL,1,NULL,NULL,'2026-11-11 09:01:14','2026-11-11 09:01:14'),
(54,'Aisyah Ramadhan','pendaftar6230jBs@contoh.test','083812267869','pendaftar','$2y$12$cL1aVmSumr9x5zzFpjjHJeQXyJ6CIlR2sPFwSEgbZsN1tE0LMGISm',NULL,1,NULL,NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(55,'Daffa Ramadhan','pendaftar3257xwJ@contoh.test','083892864689','pendaftar','$2y$12$d3qZhQdO3iXh8XgDRNvDiOFY9n0xtY0zYMpSGVIzmnK1f6MQnUlO.',NULL,1,NULL,NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(56,'Rani Santoso','pendaftar53281U3@contoh.test','083812504516','pendaftar','$2y$12$TnRQZkZpqvfVb0T2qHaM9ud.1VKKtNmzM7ogi13lK3lNBVob58.hW',NULL,1,NULL,NULL,'2026-11-11 09:01:15','2026-11-11 09:01:15'),
(57,'Joko Nugraha','pendaftar3428GiL@contoh.test','083843267601','pendaftar','$2y$12$HN1A/Wl.LFAzKOMseSEVPOw/D.62ohDQv76EIe8/Q6ntb8n/OOuuG',NULL,1,NULL,NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(58,'Budi Purnama','pendaftar5143uFe@contoh.test','083894995432','pendaftar','$2y$12$ofNofekvfooEbST.N.3ywOqv2nfcU7GtzqOCIXPx1M17v8kLsauRi',NULL,1,NULL,NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(59,'Satria Saputra','pendaftar3789hGU@contoh.test','083877920013','pendaftar','$2y$12$tqtNW9ctY.2gbSGHHoTbPe5PvsVg7Q2RmROROndMJgBYEorFcNsN.',NULL,1,NULL,NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(60,'Fitri Syahputra','pendaftar6992Iqw@contoh.test','083830168332','pendaftar','$2y$12$HEvlvf40Fz269393Q8EmSusrZLflVb.ZOGHgctKMu.KGh2F9shraS',NULL,1,NULL,NULL,'2026-11-11 09:01:16','2026-11-11 09:01:16'),
(61,'Jasmine Maharani','pendaftar6727sbA@contoh.test','083868150458','pendaftar','$2y$12$I/UcD7At.qojzVMifUNQ7uSc5zOF/B7tvM37Q3hpA/DYIz.6tX4b6',NULL,1,NULL,NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(62,'Oky Rahmawati','pendaftar9134gaV@contoh.test','083839112613','pendaftar','$2y$12$.5RdAsUEjM.nEDBBZgMxsedUBrqxSewjSudUOiFae68NZmZfKR0Wy',NULL,1,NULL,NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(63,'Budi Saputra','pendaftar7078Snl@contoh.test','083868276969','pendaftar','$2y$12$IjYdpmM/QPYvQfpN5N3tauiyvQj9V4GOf.CEq2.TLtjCQurODbGEq',NULL,1,NULL,NULL,'2026-11-11 09:01:17','2026-11-11 09:01:17'),
(64,'Layla Kusuma','pendaftar47272vv@contoh.test','083811988517','pendaftar','$2y$12$VMXBVqD0yvmUU378VAw7hu9JUb2wZxJjcez7j4cHBNewrW.BeQ.zy',NULL,1,NULL,NULL,'2026-11-11 09:01:18','2026-11-11 09:01:18'),
(65,'Ahmad Kusuma','pendaftar46703yI@contoh.test','083844448263','pendaftar','$2y$12$3m/et6iqO28SfQZyeHgFy.1CLL.jWHJ6hblhbH6NERaW8Z5JLvX9a',NULL,1,NULL,NULL,'2026-11-11 09:01:18','2026-11-11 09:01:18'),
(66,'Nabila Rahmawati','pendaftar2612zpS@contoh.test','083820639401','pendaftar','$2y$12$S5.LT8O4y2ArZqbCbUOQouMNMwE2GL1Sc07hjNMSruy8xz5W/iorO',NULL,1,NULL,NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(67,'Candra Aprilia','pendaftar7741QPH@contoh.test','083821337846','pendaftar','$2y$12$ZZ7tEOu7gV9i3XhpWHjoB.NE5wvMHsyPexUEQaFHs.DeFkRsnEj3a',NULL,1,NULL,NULL,'2026-11-11 09:01:19','2026-11-11 09:01:19'),
(68,'Jasmine Maharani','pendaftar2772qwe@contoh.test','083887606052','pendaftar','$2y$12$HPHWoUGA7jGWBjNHP/eUWO7SceXdlS3NTeurgdOz3LGpTDjWKByK.',NULL,1,NULL,NULL,'2026-11-11 09:01:20','2026-11-11 09:01:20'),
(69,'Dewi Anggraini','pendaftar74965Sz@contoh.test','083876599093','pendaftar','$2y$12$qJOzhkmB5D2Lv/eg8o8qzOwkVnkpTjMGs0dRTv9HnF1/vtw6vrUDy',NULL,1,NULL,NULL,'2026-11-11 09:01:20','2026-11-11 09:01:20'),
(70,'Bunga Utami','pendaftar4311EWe@contoh.test','083811471667','pendaftar','$2y$12$SJcwrJLNZgL84ruYoP4Zx.iure0WoYd3wlK551GRmJmt9LlGkJTZm',NULL,1,NULL,NULL,'2026-11-11 09:01:20','2026-11-11 09:01:20'),
(71,'Aisyah Hidayat','pendaftar2167hKX@contoh.test','083863739423','pendaftar','$2y$12$E89RBJzKeGp7ndEcPG8PX.FBmuo0ypLb3smD1Nv9cQ1CAEM3QxzdS',NULL,1,NULL,NULL,'2026-11-11 09:01:21','2026-11-11 09:01:21'),
(72,'Vina Setiawan','pendaftar6743up7@contoh.test','083875621103','pendaftar','$2y$12$iccMxWFPMmOqpBPJuo/5Det6DLQxvgrJokCswRRP5RS1wZOH313CS',NULL,1,NULL,NULL,'2026-11-11 09:01:21','2026-11-11 09:01:21'),
(73,'Kirana Rahmawati','pendaftar98257Xo@contoh.test','083897955988','pendaftar','$2y$12$/YLSAyalpNw0dlwmewKdCubHF.Tmkk5kV.V.H0xLxbYLzo404YtQS',NULL,1,NULL,NULL,'2026-11-11 09:01:21','2026-11-11 09:01:21'),
(74,'Kirana Kurniawan','pendaftar7271bwr@contoh.test','083885676374','pendaftar','$2y$12$/zFSl5PZyTrHB1huBz6BfOllUZ9MsMjZ24xCaf88KJiI/DMmCvLEG',NULL,1,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(75,'Calon Siswa Contoh','pendaftar@sekolah.test','083882285354','pendaftar','$2y$12$OoT1jzc/RDY0fxEFAdg5c.3fbfqZ.TE8muRvMprmAKeWXbNaFZj02',NULL,1,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22'),
(76,'Aulia Rahma Putri','diterima@sekolah.test','083862674630','pendaftar','$2y$12$w3zKL.t7hLHXS5yOr9WkAOr.uJn0Dr71zIMubTS5yHTuFhHrjuGGa',NULL,1,NULL,NULL,'2026-11-11 09:01:22','2026-11-11 09:01:22');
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

