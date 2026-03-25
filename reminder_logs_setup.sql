-- ============================================================
-- EventMaster — Reminder Logs Table
-- Run this ONCE in phpMyAdmin (select the "eventmaster" DB)
-- ============================================================

CREATE TABLE IF NOT EXISTS `reminder_logs` (
  `id`         INT          NOT NULL AUTO_INCREMENT,
  `user_id`    INT          NOT NULL,
  `event_id`   INT          NOT NULL,
  `sent_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `sent_date`  DATE         NOT NULL DEFAULT CURRENT_DATE,
  PRIMARY KEY (`id`),
  -- Prevents sending more than one reminder per user per event per day:
  UNIQUE KEY `no_duplicate_per_day` (`user_id`, `event_id`, `sent_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
