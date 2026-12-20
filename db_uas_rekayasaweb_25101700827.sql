/*
SQLyog Enterprise v12.4.3 (64 bit)
MySQL - 8.0.30 : Database - db_uas_rekayasaweb_25101700827
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


/*Table structure for table `asets` */

DROP TABLE IF EXISTS `asets`;

CREATE TABLE `asets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kategori_aset_id` bigint unsigned NOT NULL,
  `lokasi_id` bigint unsigned NOT NULL,
  `kode_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `merek` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kondisi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baik',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tersedia',
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `asets_kode_aset_unique` (`kode_aset`),
  KEY `asets_kategori_aset_id_foreign` (`kategori_aset_id`),
  KEY `asets_lokasi_id_foreign` (`lokasi_id`),
  KEY `asets_kondisi_index` (`kondisi`),
  KEY `asets_status_index` (`status`),
  CONSTRAINT `asets_kategori_aset_id_foreign` FOREIGN KEY (`kategori_aset_id`) REFERENCES `kategori_asets` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `asets_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `lokasis` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `asets` */

insert  into `asets`(`id`,`kategori_aset_id`,`lokasi_id`,`kode_aset`,`nama_aset`,`deskripsi`,`merek`,`kondisi`,`status`,`foto`,`created_at`,`updated_at`) values 
(1,1,1,'AST001','Laptop Lenovo ThinkPad','Aset inventaris kampus.','Lenovo','baik','tersedia','aset/VGLPkvcFCLXJuEJMg8UYdRmOlVqdwi8bMvHDUTTc.jpg','2026-12-15 07:57:51','2026-12-16 05:05:55'),
(2,1,4,'AST002','Proyektor Epson','Aset inventaris kampus.','Epson','baik','tersedia','aset/oqp1FOaYf2JjOgu5YZwSFauhR0Q3l4AQvYfWosSn.jpg','2026-12-15 07:57:51','2026-12-16 05:24:07'),
(3,1,3,'AST003','Printer Canon','Aset inventaris kampus.','Canon','baik','tersedia','aset/wVaX8KpPCF0yEkHCNdyJzTiXDhhLtMHR3aF1evNM.jpg','2026-12-15 07:57:51','2026-12-16 05:24:44'),
(4,1,1,'AST004','Komputer Desktop','Aset inventaris kampus.','Dell','baik','tersedia','aset/BqQQzs8gUueCWw7Gpuwzvwia1Xz80mqHTRph2wsk.jpg','2026-12-15 07:57:51','2026-12-16 05:26:13'),
(5,2,3,'AST005','Meja Kerja','Aset inventaris kampus.','Olympic','baik','tersedia','aset/agBets2KQj6NtdlIzV8M6WBo0bub8OzocGsUTcnW.jpg','2026-12-15 07:57:51','2026-12-16 05:26:42'),
(6,2,4,'AST006','Kursi Dosen','Aset inventaris kampus.','Chitose','baik','tersedia','aset/1g0l88n1wfLNDis5GMVlnGxjb291h9BbxGeSRk6S.jpg','2026-12-15 07:57:51','2026-12-16 05:27:20'),
(7,3,1,'AST007','Mikroskop Digital','Aset inventaris kampus.','Olympus','baik','tersedia','aset/bLZCMjHrvQIkkzPmbKUWoHHbhOEV3CAnspVMmZak.jpg','2026-12-15 07:57:51','2026-12-16 05:27:53'),
(8,4,5,'AST008','Speaker Aktif','Aset inventaris kampus.','JBL','baik','tersedia','aset/m4P67ZmD757KN0vuLpSWq5oQRCJZpw2EQm5qZATj.jpg','2026-12-15 07:57:51','2026-12-16 05:29:27'),
(9,4,5,'AST009','Kamera Digital','Aset inventaris kampus.','Canon','baik','tersedia','aset/l3cGsmLDtBVGLOC6YkWr2ZuJCGO86I3mobZIHmCP.jpg','2026-12-15 07:57:51','2026-12-16 05:29:39'),
(11,1,1,'AST011','Monitor Samsung','Monitor untuk kebutuhan praktikum kampus','Samsung','baik','tersedia','aset/dT4GYUVUonFQzZp5okacH9ex47Rc0tXWSzEw8Kc0.jpg','2026-12-16 04:41:39','2026-12-16 11:56:49'),
(15,1,1,'AST014','Mouse Wireless Logitech UJI AJAX','Mouse wireless untuk kebutuhan praktikum laboratorium komputer.','Logitech','baik','tersedia','aset/WfMcxsvji9lM2jcyXVRmOgSe4ps1SG7vk9lfL80L.jpg','2026-12-16 12:34:21','2026-12-16 12:42:25');

/*Table structure for table `cache` */

DROP TABLE IF EXISTS `cache`;

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `cache` */

/*Table structure for table `cache_locks` */

DROP TABLE IF EXISTS `cache_locks`;

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `cache_locks` */

/*Table structure for table `failed_jobs` */

DROP TABLE IF EXISTS `failed_jobs`;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `failed_jobs` */

/*Table structure for table `job_batches` */

DROP TABLE IF EXISTS `job_batches`;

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

/*Data for the table `job_batches` */

/*Table structure for table `jobs` */

DROP TABLE IF EXISTS `jobs`;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `jobs` */

/*Table structure for table `kategori_asets` */

DROP TABLE IF EXISTS `kategori_asets`;

CREATE TABLE `kategori_asets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategori_asets_nama_kategori_unique` (`nama_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `kategori_asets` */

insert  into `kategori_asets`(`id`,`nama_kategori`,`deskripsi`,`created_at`,`updated_at`) values 
(1,'Elektronik','Peralatan elektronik kampus.','2026-12-15 07:57:51','2026-12-15 07:57:51'),
(2,'Furniture','Perabot dan perlengkapan ruangan.','2026-12-15 07:57:51','2026-12-15 07:57:51'),
(3,'Peralatan Laboratorium','Peralatan untuk kegiatan praktikum.','2026-12-15 07:57:51','2026-12-15 07:57:51'),
(4,'Peralatan Multimedia','Peralatan audio dan visual.','2026-12-15 07:57:51','2026-12-15 07:57:51'),
(5,'Kendaraan','Kendaraan operasional kampus.','2026-12-15 07:57:51','2026-12-15 07:57:51');

/*Table structure for table `lokasis` */

DROP TABLE IF EXISTS `lokasis`;

CREATE TABLE `lokasis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gedung` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ruangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lokasis_nama_lokasi_unique` (`nama_lokasi`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `lokasis` */

insert  into `lokasis`(`id`,`nama_lokasi`,`gedung`,`ruangan`,`keterangan`,`created_at`,`updated_at`) values 
(1,'Laboratorium Komputer','Gedung A','A101','Laboratorium komputer utama.','2026-12-15 07:57:51','2026-12-15 07:57:51'),
(2,'Perpustakaan','Gedung B','B201','Area perpustakaan kampus.','2026-12-15 07:57:51','2026-12-15 07:57:51'),
(3,'Ruang Administrasi','Gedung C','C102','Ruang administrasi kampus.','2026-12-15 07:57:51','2026-12-15 07:57:51'),
(4,'Ruang Dosen','Gedung C','C201','Ruang kerja dosen.','2026-12-15 07:57:51','2026-12-15 07:57:51'),
(5,'Aula Kampus','Gedung D','D001','Aula kegiatan kampus.','2026-12-15 07:57:51','2026-12-15 07:57:51');

/*Table structure for table `migrations` */

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `migrations` */

insert  into `migrations`(`id`,`migration`,`batch`) values 
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_12_15_071421_create_personal_access_tokens_table',2),
(5,'2026_12_15_071617_create_kategori_asets_table',3),
(6,'2026_12_15_071705_create_lokasis_table',3),
(7,'2026_12_15_071720_create_asets_table',3),
(8,'2026_12_15_071730_create_peminjamen_table',3),
(9,'2026_12_15_071740_create_perawatans_table',3),
(10,'2026_12_15_074902_add_role_to_users_table',4);

/*Table structure for table `password_reset_tokens` */

DROP TABLE IF EXISTS `password_reset_tokens`;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `password_reset_tokens` */

/*Table structure for table `peminjamans` */

DROP TABLE IF EXISTS `peminjamans`;

CREATE TABLE `peminjamans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `aset_id` bigint unsigned NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `tanggal_pengembalian` date DEFAULT NULL,
  `keperluan` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `catatan_admin` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `peminjamans_user_id_foreign` (`user_id`),
  KEY `peminjamans_aset_id_foreign` (`aset_id`),
  KEY `peminjamans_status_index` (`status`),
  CONSTRAINT `peminjamans_aset_id_foreign` FOREIGN KEY (`aset_id`) REFERENCES `asets` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `peminjamans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `peminjamans` */

insert  into `peminjamans`(`id`,`user_id`,`aset_id`,`tanggal_pinjam`,`tanggal_kembali`,`tanggal_pengembalian`,`keperluan`,`status`,`catatan_admin`,`created_at`,`updated_at`) values 
(1,2,11,'2026-12-16','2026-12-19','2026-12-16','Digunakan untuk kegiatan praktikum kampus','dikembalikan',NULL,'2026-12-16 09:22:13','2026-12-16 09:49:47');

/*Table structure for table `perawatans` */

DROP TABLE IF EXISTS `perawatans`;

CREATE TABLE `perawatans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `aset_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `tanggal_perawatan` date NOT NULL,
  `jenis_perawatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `kondisi_sebelum` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kondisi_sesudah` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `biaya` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `perawatans_aset_id_foreign` (`aset_id`),
  KEY `perawatans_user_id_foreign` (`user_id`),
  CONSTRAINT `perawatans_aset_id_foreign` FOREIGN KEY (`aset_id`) REFERENCES `asets` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `perawatans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `perawatans` */

insert  into `perawatans`(`id`,`aset_id`,`user_id`,`tanggal_perawatan`,`jenis_perawatan`,`deskripsi`,`kondisi_sebelum`,`kondisi_sesudah`,`biaya`,`created_at`,`updated_at`) values 
(1,11,1,'2026-12-16','Pembersihan','Pembersihan monitor, pemeriksaan kabel, dan pengecekan fungsi layar.','baik','baik',0.00,'2026-12-16 10:05:57','2026-12-16 10:08:28');

/*Table structure for table `personal_access_tokens` */

DROP TABLE IF EXISTS `personal_access_tokens`;

CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `personal_access_tokens` */

insert  into `personal_access_tokens`(`id`,`tokenable_type`,`tokenable_id`,`name`,`token`,`abilities`,`last_used_at`,`expires_at`,`created_at`,`updated_at`) values 
(2,'App\\Models\\User',2,'asetkampus-api','37b14f7f73b2e8b1adfbd7d7be8956076bd7501e3b05770e402ec9e384f7cebf','[\"*\"]','2026-12-16 10:42:19',NULL,'2026-12-16 10:39:45','2026-12-16 10:42:19'),
(3,'App\\Models\\User',2,'asetkampus-api','7072466ba933bba42c2322572def71bc9430ca9fb1d2941a895d86129e02098a','[\"*\"]',NULL,NULL,'2026-12-16 10:40:03','2026-12-16 10:40:03'),
(4,'App\\Models\\User',1,'asetkampus-api','5a37523c3a0aefde4ec691f1fefb3dffe16bf02bdf67af393745f6b9094213bf','[\"*\"]','2026-12-16 11:36:07',NULL,'2026-12-16 11:02:12','2026-12-16 11:36:07');

/*Table structure for table `sessions` */

DROP TABLE IF EXISTS `sessions`;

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

/*Data for the table `sessions` */

insert  into `sessions`(`id`,`user_id`,`ip_address`,`user_agent`,`payload`,`last_activity`) values 
('BjrjHYx1MqS6ASa5b6rD04qoFA7Sl4vZSGUEWJAT',NULL,'127.0.0.1','PostmanRuntime/7.57.0','eyJfdG9rZW4iOiJJRjN2a2Y0Tm1EVzJ6Q1Fab1FyVGxQZEJkeFVwMFRNS2ljV0lLYnhCIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==',1797417558),
('XErosFBPKNUBp7bAMoq1c7FRgXYYRxtvsqIYkrKP',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','eyJfdG9rZW4iOiI1R0lMWjZscVh2d2xRMk5yZXR5T3cydGZWbW42QWZjNFVNVUticENPIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9hc2V0Iiwicm91dGUiOiJhZG1pbi5hc2V0LmluZGV4In0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6IjlmYjg1NmJmMDE4N2U3YjM0YzU5OTI0ZWE0MWE0NzA4OWVjOTRhNmJjZTNlZDUyNmFkMDE4Yjc0ZDQyNTc3OWMifQ==',1797424945);

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'peminjam',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `users` */

insert  into `users`(`id`,`name`,`email`,`email_verified_at`,`password`,`role`,`remember_token`,`created_at`,`updated_at`) values 
(1,'Administrator','admin@asetkampus.com',NULL,'$2y$12$8Zh99bw0Wf1XpngClikZi.icpRLHkmSNJhllIr6Jhi1ICGx9XmtrW','admin',NULL,'2026-12-15 07:57:51','2026-12-15 07:57:51'),
(2,'Pengguna Peminjam','peminjam@asetkampus.com',NULL,'$2y$12$VQXiI1Au5debl3G4mKuOhuSBS1wqsN8PXvp/R6a3pRu.FJUU3kN72','peminjam',NULL,'2026-12-15 07:57:51','2026-12-15 07:57:51');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
