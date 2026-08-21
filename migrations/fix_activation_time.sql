-- Fix activation_time column to allow NULL values
ALTER TABLE flight_schools 
MODIFY COLUMN activation_time INT NULL;
