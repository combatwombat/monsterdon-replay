# SQL Export
# Created by Querious (400074)
# Created: 31. October 2024 at 01:06:14 GMT+1
# Encoding: Unicode (UTF-8)


SET @ORIG_FOREIGN_KEY_CHECKS = @@FOREIGN_KEY_CHECKS;
SET FOREIGN_KEY_CHECKS = 0;

SET @ORIG_UNIQUE_CHECKS = @@UNIQUE_CHECKS;
SET UNIQUE_CHECKS = 0;

SET @ORIG_TIME_ZONE = @@TIME_ZONE;
SET TIME_ZONE = '+00:00';




CREATE TABLE `cache` (
  `name` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;


CREATE TABLE `movies` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `release_date` date DEFAULT NULL,
  `start_datetime` datetime DEFAULT NULL,
  `duration` int DEFAULT NULL,
  `imdb_id` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `tmdb_id` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `toot_count` int DEFAULT '0',
  `og_image_cover_offset` int DEFAULT '50',
  `secondary_feature` tinyint(1) NOT NULL DEFAULT '0',
  `filter_tags` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `extra_code` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=135 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;


CREATE TABLE `options` (
  `name` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;


CREATE TABLE `toots` (
  `id` char(64) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `data` json DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `visible` tinyint(1) DEFAULT NULL,
  `found_on_mastodon` tinyint(1) DEFAULT NULL,
  `last_found_on_mastodon` datetime DEFAULT NULL,
  `favourites_count` int unsigned NOT NULL DEFAULT 0,
  `reblogs_count` int unsigned NOT NULL DEFAULT 0,
  `replies_count` int unsigned NOT NULL DEFAULT 0,
  `has_image` tinyint(1) NOT NULL DEFAULT 0,
  `has_video` tinyint(1) NOT NULL DEFAULT 0,
  `has_audio` tinyint(1) NOT NULL DEFAULT 0,
  `score` int unsigned GENERATED ALWAYS AS (`favourites_count` + 2 * `reblogs_count` + `replies_count`) VIRTUAL,
  `has_media` tinyint(1) GENERATED ALWAYS AS (`has_image` OR `has_video` OR `has_audio`) VIRTUAL,
  PRIMARY KEY (`id`),
  KEY `idx_visible_created_at` (`visible`, `created_at`),
  KEY `idx_favs` (`visible`, `favourites_count`, `created_at`),
  KEY `idx_boosts` (`visible`, `reblogs_count`, `created_at`),
  KEY `idx_replies` (`visible`, `replies_count`, `created_at`),
  KEY `idx_score` (`visible`, `score`, `created_at`),
  KEY `idx_has_image` (`has_image`, `visible`),
  KEY `idx_has_video` (`has_video`, `visible`),
  KEY `idx_has_audio` (`has_audio`, `visible`),
  KEY `idx_has_media` (`has_media`, `visible`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;






SET FOREIGN_KEY_CHECKS = @ORIG_FOREIGN_KEY_CHECKS;

SET UNIQUE_CHECKS = @ORIG_UNIQUE_CHECKS;

SET @ORIG_TIME_ZONE = @@TIME_ZONE;
SET TIME_ZONE = @ORIG_TIME_ZONE;



#  Export Finished: 31. October 2024 at 01:06:14 GMT+1
