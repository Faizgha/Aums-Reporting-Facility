-- AUMS database rollback: v2.0 -> v1.0
-- Removes the status history. The report table is not touched, so v1.0 code keeps working.
-- Back up first (phpMyAdmin Export), the history rows cannot be recovered afterwards.

USE `aums`;

DROP TABLE IF EXISTS `status_history`;
