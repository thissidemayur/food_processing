-- docker/mysql/init.sql
-- Runs once on first container creation
CREATE DATABASE IF NOT EXISTS efficient_food_processing
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

CREATE DATABASE IF NOT EXISTS efficient_food_processing_testing
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

GRANT ALL PRIVILEGES ON efficient_food_processing.* TO 'fps_user'@'%';
GRANT ALL PRIVILEGES ON efficient_food_processing_testing.* TO 'fps_user'@'%';
FLUSH PRIVILEGES;