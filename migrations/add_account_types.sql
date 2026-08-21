-- Add account_type and zip_code columns to flight_schools table
ALTER TABLE flight_schools 
ADD COLUMN account_type VARCHAR(20) DEFAULT 'fto' AFTER creation_time,
ADD COLUMN zip_code VARCHAR(20) AFTER country;

-- Update existing records to have account_type = 'fto'
UPDATE flight_schools SET account_type = 'fto' WHERE account_type IS NULL;
