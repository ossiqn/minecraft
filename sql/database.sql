SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `mcsite` CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;
USE `mcsite`;

CREATE TABLE `users` (
  `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `username`          VARCHAR(32)  NOT NULL UNIQUE,
  `email`             VARCHAR(150) NOT NULL UNIQUE,
  `password`          VARCHAR(255) NOT NULL,
  `rank`              ENUM('misafir','uye','moderator','admin') NOT NULL DEFAULT 'uye',
  `minecraft_username` VARCHAR(32) DEFAULT NULL,
  `avatar`            VARCHAR(500) DEFAULT NULL,
  `balance`           DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `remember_token`    VARCHAR(64)  DEFAULT NULL,
  `registered_date`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `last_login`        DATETIME DEFAULT NULL,
  `is_active`         TINYINT(1) NOT NULL DEFAULT 1,
  KEY `idx_rank` (`rank`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`username`,`email`,`password`,`rank`,`minecraft_username`,`balance`) VALUES
('admin','admin@mcsite.com','$2y$12$eCyFkVwH5NnGxnF.9LYpMuBiQK9WG.N3I5BjJRxK8e8OkVPx5HiAK','admin','AdminPlayer',1000.00),
('Herobrine','hero@test.com','$2y$12$eCyFkVwH5NnGxnF.9LYpMuBiQK9WG.N3I5BjJRxK8e8OkVPx5HiAK','moderator','Herobrine',500.00),
('DiamondSteve','steve@test.com','$2y$12$eCyFkVwH5NnGxnF.9LYpMuBiQK9WG.N3I5BjJRxK8e8OkVPx5HiAK','uye','DiamondSteve',150.00),
('CreeperAlex','alex@test.com','$2y$12$eCyFkVwH5NnGxnF.9LYpMuBiQK9WG.N3I5BjJRxK8e8OkVPx5HiAK','uye','CreeperAlex',75.00);

CREATE TABLE `admin_sessions` (
  `id`             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id`        INT UNSIGNED NOT NULL,
  `token`          VARCHAR(64) NOT NULL,
  `ip`             VARCHAR(45) DEFAULT NULL,
  `expires_at`     DATETIME NOT NULL,
  `is_active`      TINYINT(1) NOT NULL DEFAULT 1,
  KEY `fk_as_user` (`user_id`),
  CONSTRAINT `fk_as_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `categories` (
  `id`    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name`  VARCHAR(80) NOT NULL,
  `slug`  VARCHAR(80) NOT NULL UNIQUE,
  `icon`  VARCHAR(10) DEFAULT '📦',
  `sira`  TINYINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `categories` (`name`,`slug`,`icon`,`sira`) VALUES
('Rankler','rankler','👑',1),
('Esyalar','esyalar','⚔️',2),
('Paketler','paketler','📦',3),
('Kosmetikler','kosmetikler','✨',4);

CREATE TABLE `products` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT UNSIGNED DEFAULT NULL,
  `name`        VARCHAR(150) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `price`       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `image`       VARCHAR(500) DEFAULT NULL,
  `stock`       INT NOT NULL DEFAULT -1 COMMENT '-1 = sinirsiz',
  `featured`    TINYINT(1) NOT NULL DEFAULT 0,
  `is_active`   TINYINT(1) NOT NULL DEFAULT 1,
  `color`       VARCHAR(7) DEFAULT '#00bcd4',
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `fk_prod_cat` (`category_id`),
  CONSTRAINT `fk_prod_cat` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `products` (`category_id`,`name`,`description`,`price`,`featured`,`color`) VALUES
(1,'VIP Rank','30 gunluk VIP rank. Ozel unvan, ucus izni, 2x XP ve ozel lobi.',49.90,1,'#ffb74d'),
(1,'MVP Rank','60 gunluk MVP rank. Tum VIP haklari + kit, /heal, /feed, ozel parcacik.',99.90,1,'#00bcd4'),
(1,'ELITE Rank','Kalici ELITE rank. Tum haklar + custom nick rengi, /workbench, ozel ses.',199.90,1,'#9c27b0'),
(2,'Diamond Sword Kit','Elmas kılıc + tam elmas zimba seti. 7 gunluk, 3 kullanim hakki.',29.90,0,'#00bcd4'),
(2,'Netherite Armor Set','Tam netherite zimba + kılıc paketi. Enchantli.',79.90,1,'#4a5568'),
(3,'Starter Pack','VIP rank + Diamond kit + 5000 coin. Yeni oyuncular icin.',89.90,1,'#2e7d32'),
(4,'Particle Pack','30 farkli parcacik efekti. /particle komutu ile kullanim.',19.90,0,'#e53935');

CREATE TABLE `orders` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT UNSIGNED NOT NULL,
  `total`      DECIMAL(10,2) NOT NULL,
  `status`     ENUM('bekliyor','odendi','tamamlandi','iptal') NOT NULL DEFAULT 'bekliyor',
  `order_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `fk_ord_user` (`user_id`),
  CONSTRAINT `fk_ord_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `orders` (`user_id`,`total`,`status`,`order_date`) VALUES
(3,149.80,'tamamlandi',DATE_SUB(NOW(),INTERVAL 5 DAY)),
(4,49.90,'odendi',DATE_SUB(NOW(),INTERVAL 2 DAY)),
(3,199.90,'bekliyor',NOW());

CREATE TABLE `order_items` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `order_id`   INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED DEFAULT NULL,
  `quantity`   TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `price`      DECIMAL(10,2) NOT NULL,
  KEY `fk_oi_order`   (`order_id`),
  KEY `fk_oi_product` (`product_id`),
  CONSTRAINT `fk_oi_order`   FOREIGN KEY (`order_id`)   REFERENCES `orders`(`id`)   ON DELETE CASCADE,
  CONSTRAINT `fk_oi_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `order_items` VALUES
(1,1,2,1,99.90),(2,1,5,1,49.90),(3,2,1,1,49.90),(4,3,3,1,199.90);

CREATE TABLE `server_stats` (
  `id`             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `online_players` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `total_players`  INT UNSIGNED NOT NULL DEFAULT 0,
  `total_playtime` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `worlds_count`   SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `server_ip`      VARCHAR(100) DEFAULT 'play.mcsite.net',
  `server_version` VARCHAR(20) DEFAULT '1.20.4',
  `max_players`    SMALLINT UNSIGNED NOT NULL DEFAULT 200,
  `last_updated`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `server_stats` (`online_players`,`total_players`,`total_playtime`,`worlds_count`,`server_ip`,`server_version`,`max_players`) VALUES
(47,12840,458920,8,'play.mcsite.net','1.20.4',200);

CREATE TABLE `news` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title`      VARCHAR(255) NOT NULL,
  `slug`       VARCHAR(255) NOT NULL UNIQUE,
  `content`    LONGTEXT DEFAULT NULL,
  `image`      VARCHAR(500) DEFAULT NULL,
  `category`   VARCHAR(50) DEFAULT 'Genel',
  `author_id`  INT UNSIGNED DEFAULT NULL,
  `featured`   TINYINT(1) NOT NULL DEFAULT 0,
  `is_active`  TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `fk_news_author` (`author_id`),
  CONSTRAINT `fk_news_author` FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `news` (`title`,`slug`,`content`,`category`,`author_id`,`featured`,`is_active`) VALUES
('1.20.4 Guncellemesi Yayinda!','1-20-4-guncellemesi','Tum oyuncularimiza duyurulur: sunucumuz 1.20.4 versiyonuna guncellenmistir.','Guncelleme',1,1,1),
('Yeni Sezon Basliyor','yeni-sezon-basliyor','Yeni sezon 1 Subat itibariyle baslayacaktir. Hazir olun!','Etkinlik',1,1,1),
('PvP Turnuvasi Duyurusu','pvp-turnuvasi','Aylik PvP turnuvamiz kayitlari acildi. Katilmak icin kayit yaptirin.','Etkinlik',1,0,1);

CREATE TABLE `gallery` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title`      VARCHAR(255) NOT NULL,
  `image`      VARCHAR(500) NOT NULL,
  `category`   VARCHAR(50) DEFAULT 'Genel',
  `author_id`  INT UNSIGNED DEFAULT NULL,
  `is_active`  TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `fk_gal_author` (`author_id`),
  CONSTRAINT `fk_gal_author` FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `sliders` (
  `id`       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title`    VARCHAR(255) DEFAULT NULL,
  `subtitle` VARCHAR(255) DEFAULT NULL,
  `image`    VARCHAR(500) DEFAULT NULL,
  `link`     VARCHAR(500) DEFAULT NULL,
  `btn_text` VARCHAR(50)  DEFAULT 'Incele',
  `sira`     TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `sliders` (`title`,`subtitle`,`link`,`btn_text`,`sira`) VALUES
('BIRLIKTE KESIF','Minecraften en iyi sunucusuna hos geldin','kayit.php','Hemen Katil',1),
('YEN SEZON BASLADI','Yeni haritalar, yeni modlar, yeni maceralar seni bekliyor','dunyalar.php','Dunyalari Gor',2),
('OZEL RANKLER','Sunucumuzu destekle, ozel avantajlar kazan','magaza.php','Magazaya Git',3);

CREATE TABLE `settings` (
  `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `setting_key`   VARCHAR(80) NOT NULL UNIQUE,
  `setting_value` TEXT DEFAULT NULL,
  `setting_group` VARCHAR(40) DEFAULT 'genel',
  `description`   VARCHAR(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` (`setting_key`,`setting_value`,`setting_group`,`description`) VALUES
('site_name','MCsite.net','genel','Site adi'),
('site_description','Minecraften en iyi Turkce sunucusu','genel','Site aciklamasi'),
('server_ip','play.mcsite.net','sunucu','Sunucu IP adresi'),
('server_port','25565','sunucu','Sunucu portu'),
('server_version','1.20.4','sunucu','Sunucu versiyonu'),
('discord_link','https://discord.gg/mcsite','sosyal','Discord davet linki'),
('twitter_link','','sosyal','Twitter linki'),
('youtube_link','','sosyal','YouTube linki'),
('maintenance','0','sistem','Bakim modu (1=acik)'),
('registration_open','1','sistem','Kayit acik mi');

CREATE TABLE `player_stats` (
  `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id`       INT UNSIGNED NOT NULL UNIQUE,
  `kills`         INT UNSIGNED NOT NULL DEFAULT 0,
  `deaths`        INT UNSIGNED NOT NULL DEFAULT 0,
  `playtime`      INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'dakika',
  `blocks_placed` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `blocks_broken` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `money`         DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `level`         SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `last_seen`     DATETIME DEFAULT NULL,
  CONSTRAINT `fk_ps_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `player_stats` (`user_id`,`kills`,`deaths`,`playtime`,`blocks_placed`,`blocks_broken`,`money`,`level`,`last_seen`) VALUES
(1,450,12,14400,125000,98000,99999.00,100,NOW()),
(2,823,45,28800,450000,320000,50000.00,87,DATE_SUB(NOW(),INTERVAL 2 HOUR)),
(3,156,89,7200,85000,62000,15000.00,34,DATE_SUB(NOW(),INTERVAL 1 DAY)),
(4,67,234,3600,32000,28000,5000.00,18,DATE_SUB(NOW(),INTERVAL 3 DAY));

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE IF NOT EXISTS `product_features` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `product_id` INT UNSIGNED NOT NULL,
  `icon`       VARCHAR(8)   NOT NULL DEFAULT '✅',
  `label`      VARCHAR(150) NOT NULL,
  `sort`       TINYINT      NOT NULL DEFAULT 0,
  KEY `idx_pf_product` (`product_id`),
  CONSTRAINT `fk_pf_prod` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `product_features` (`product_id`,`icon`,`label`,`sort`) VALUES
(1,'✅','30 gunluk VIP suresi',0),(1,'🎖️','Ozel /vip unvani',1),(1,'✈️','Ucus izni (/fly)',2),(1,'⚡','2x XP kazanimi',3),(1,'🎮','Ozel lobi erisimi',4),
(2,'✅','60 gunluk MVP suresi',0),(2,'🎖️','Tum VIP haklari dahil',1),(2,'🧰','Ozel MVP kiti',2),(2,'❤️','/heal ve /feed komutlari',3),(2,'✨','Ozel parcacik efektleri',4),
(3,'✅','Kalici ELITE rank',0),(3,'🌈','Ozel nick rengi secimi',1),(3,'🔧','/workbench komutu',2),(3,'🔊','Ozel ses efektleri',3),(3,'👑','Tum rank haklarini icerir',4);
