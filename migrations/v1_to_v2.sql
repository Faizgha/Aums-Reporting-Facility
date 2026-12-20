-- AUMS database migration: v1.0 -> v2.0   (CR-02 report status history)
-- Run once on an existing v1.0 database (phpMyAdmin: select `aums`, tab SQL).
-- Fresh installs do not need this file, aums.sql already contains v2.0.

USE `aums`;

START TRANSACTION;

CREATE TABLE IF NOT EXISTS `status_history` (
  `history_id` int(11) NOT NULL AUTO_INCREMENT,
  `reportid` int(11) NOT NULL,
  `old_status` varchar(255) DEFAULT NULL,
  `new_status` varchar(255) NOT NULL,
  `changed_by` varchar(50) NOT NULL,
  `changed_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`history_id`),
  KEY `idx_status_history_report` (`reportid`),
  CONSTRAINT `fk_status_history_report` FOREIGN KEY (`reportid`)
    REFERENCES `report` (`reportid`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- One baseline row per existing report, so no report starts with an empty history.
-- The earlier transitions of v1.0 were never stored, so they cannot be recovered.
INSERT INTO `status_history` (`reportid`, `old_status`, `new_status`, `changed_by`, `changed_at`)
SELECT r.`reportid`, NULL, IF(r.`status` = '', 'not processed yet', r.`status`), 'system-migration', NOW()
FROM `report` r
WHERE NOT EXISTS (SELECT 1 FROM `status_history` h WHERE h.`reportid` = r.`reportid`);

COMMIT;
