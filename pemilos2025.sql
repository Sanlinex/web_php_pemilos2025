# Host: localhost  (Version 8.0.30)
# Date: 2026-05-22 20:19:14
# Generator: MySQL-Front 6.0  (Build 2.20)


#
# Structure for table "paslon"
#

DROP TABLE IF EXISTS `paslon`;
CREATE TABLE `paslon` (
  `paslon_id` int NOT NULL AUTO_INCREMENT,
  `nama_paslon` varchar(255) DEFAULT NULL,
  `visi` varchar(255) DEFAULT NULL,
  `misi` varchar(255) DEFAULT NULL,
  `slogan` varchar(255) DEFAULT NULL,
  `image` text,
  PRIMARY KEY (`paslon_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

#
# Data for table "paslon"
#

INSERT INTO `paslon` VALUES (1,'Ichsan','visi','misi ','slogan ','2'),(2,'arya','arya ','arya ','arya ','136808263WhatsApp Image 2025-10-07 at 15.53.18_ecedcd41.jpg');

#
# Structure for table "user"
#

DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

#
# Data for table "user"
#

INSERT INTO `user` VALUES (3,'ichsan','$2y$10$zDxvO.mGSPQs0cgU1zzxv.J9E1X3oPxEoYytb/fLwpvRlxURqZnm.','admin'),(4,'ichsan','$2y$10$qhC5APD77nNO5NUkzuV2KuK9HshPunYQ/fktZssa3wYxjDIrha8Vm','admin'),(5,'ichsan','$2y$10$PR9zY.OjSg7iQQ1ZXUHoCeh64RbmNUKUcCPOODDVulC9NUJjJUJ.i','admin'),(9,'ichsan','$2y$10$WrDepeCUKQallrgzGcFSyu4k9ceDMOQ94DE0VE7fl9G9lLXOF2PpG','admin'),(10,'ichsan','$2y$10$XX/C/lSkqEgDCcB6L6XFYuW2n8y5rk2QZNtChbOCCB/VwyfopbbrS','admin');

#
# Structure for table "voted"
#

DROP TABLE IF EXISTS `voted`;
CREATE TABLE `voted` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `paslon_id` varchar(255) DEFAULT NULL,
  `suara` int DEFAULT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

#
# Data for table "voted"
#

INSERT INTO `voted` VALUES (1,'1',1),(4,'2',1),(5,'1',1);
