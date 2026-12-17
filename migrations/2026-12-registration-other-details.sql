ALTER TABLE registrations
    ADD COLUMN IF NOT EXISTS other_details VARCHAR(100) NULL AFTER parish;
