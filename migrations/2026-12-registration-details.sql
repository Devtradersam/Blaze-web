-- Run once in phpMyAdmin on the existing BLAZE database before deploying the updated registration form.
ALTER TABLE registrations
    ADD COLUMN province VARCHAR(40) NULL AFTER involvement,
    ADD COLUMN parish VARCHAR(120) NULL AFTER province,
    ADD COLUMN other_details VARCHAR(100) NULL AFTER parish,
    ADD COLUMN recommended_by VARCHAR(100) NULL AFTER other_details,
    ADD COLUMN age_bracket VARCHAR(10) NULL AFTER recommended_by,
    ADD COLUMN gender VARCHAR(30) NULL AFTER age_bracket;
