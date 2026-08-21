ALTER TABLE flight_schools 
ADD COLUMN password_reset_code VARCHAR(255) NULL AFTER zip_code,
ADD COLUMN password_reset_expires INT NULL AFTER password_reset_code;
