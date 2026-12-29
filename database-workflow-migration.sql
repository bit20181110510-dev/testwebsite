-- ترقية قاعدة بيانات منصة براءات الاختراع لدعم دورة التشكيل والشؤون العلمية
-- خذ نسخة احتياطية من قاعدة البيانات قبل التنفيذ.
USE `stu_patents_v2`;

ALTER TABLE `users`
  MODIFY `role` ENUM('applicant','admin','formation','scientific') NOT NULL DEFAULT 'applicant',
  ADD COLUMN `formation_id` BIGINT(20) UNSIGNED DEFAULT NULL AFTER `role`,
  ADD KEY `idx_users_formation` (`formation_id`),
  ADD CONSTRAINT `fk_users_formation` FOREIGN KEY (`formation_id`) REFERENCES `formations` (`id`) ON DELETE SET NULL;

ALTER TABLE `patents`
  MODIFY `status` ENUM('pending','formation_review','scientific_review','approved','rejected','published') NOT NULL DEFAULT 'pending';

CREATE TABLE IF NOT EXISTS `workflow_notifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `patent_id` BIGINT UNSIGNED DEFAULT NULL,
  `message` VARCHAR(500) NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_workflow_notifications_user_read` (`user_id`,`is_read`),
  CONSTRAINT `fk_workflow_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_workflow_notifications_patent` FOREIGN KEY (`patent_id`) REFERENCES `patents` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- الحساب الإداري الحالي يبقى كما هو. حسابات الموظفين تُنشأ لاحقاً من:
-- /admin/staff-users.php
