-- Database Schema untuk Sistem Multimedia (LM10 Edition)
CREATE DATABASE IF NOT EXISTS `sismul_kelas`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `sismul_kelas`;

CREATE TABLE IF NOT EXISTS `post` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `filename` varchar(255) DEFAULT NULL,
  `audio` varchar(255) DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
