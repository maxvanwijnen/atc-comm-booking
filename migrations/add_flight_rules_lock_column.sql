-- Add flight_rules_lock column to events table
-- This column stores the flight_rules from the original availability event
-- to determine what type of reservations can be placed alongside

ALTER TABLE events ADD COLUMN flight_rules_lock VARCHAR(20) DEFAULT NULL AFTER flight_rules;

-- Add index for performance
CREATE INDEX idx_flight_rules_lock ON events(flight_rules_lock);
