CREATE DATABASE IF NOT EXISTS fitnesss;
use fitnesss;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `login` varchar(30) NOT NULL UNIQUE,
  `fio` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `password` varchar(60) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `applications` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `training_type` ENUM('yoga', 'cardio', 'strength', 'crossfit', 'pilates', 'dance') NOT NULL,
  `training_date` DATE NOT NULL,
  `start_time` TIME NOT NULL,
  `payment_method` ENUM('cash', 'card_online', 'card_gym') NOT NULL,
  `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_id` (`user_id`),
  INDEX `idx_status` (`status`),
  INDEX `idx_date` (`training_date`)
);

-- Добавляем тестовые данные для демонстрации
INSERT INTO `applications` (`user_id`, `training_type`, `training_date`, `start_time`, `payment_method`, `status`) VALUES
(1, 'yoga', '2025-12-01', '09:00:00', 'cash', 'pending'),
(1, 'cardio', '2025-12-03', '18:30:00', 'card_online', 'approved'),
(1, 'strength', '2025-12-05', '16:00:00', 'cash', 'rejected');
