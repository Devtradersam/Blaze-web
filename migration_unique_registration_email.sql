-- Run once in phpMyAdmin to enforce one registration per email on an existing database.
-- First check for existing duplicate addresses. Resolve any duplicates before running ALTER TABLE:
-- SELECT LOWER(email) AS email_address, COUNT(*) AS registrations
-- FROM registrations WHERE email IS NOT NULL AND email <> ''
-- GROUP BY LOWER(email) HAVING COUNT(*) > 1;

ALTER TABLE registrations
    ADD UNIQUE KEY registrations_email_unique (email);
