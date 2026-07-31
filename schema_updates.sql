SET @has_songs_status := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'songs' AND COLUMN_NAME = 'status'
);
SET @sql := IF(
  @has_songs_status = 0,
  'ALTER TABLE `songs` ADD COLUMN `status` varchar(20) NOT NULL DEFAULT ''approved'' AFTER `if_translate`',
  'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @has_songs_created_at := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'songs' AND COLUMN_NAME = 'created_at'
);
SET @sql := IF(
  @has_songs_created_at = 0,
  'ALTER TABLE `songs` ADD COLUMN `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER `status`',
  'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @has_songs_abbr_unique := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'songs' AND INDEX_NAME = 'songs_abbr_unique'
);
SET @sql := IF(
  @has_songs_abbr_unique = 0,
  'ALTER TABLE `songs` ADD UNIQUE KEY `songs_abbr_unique` (`abbr`)',
  'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @has_singers_abbr_unique := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'singers' AND INDEX_NAME = 'singers_abbr_unique'
);
SET @sql := IF(
  @has_singers_abbr_unique = 0,
  'ALTER TABLE `singers` ADD UNIQUE KEY `singers_abbr_unique` (`abbr`)',
  'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
