-- Migration script to update existing database
USE courier_pro;

-- Add new columns to shipments table
ALTER TABLE shipments 
ADD COLUMN sender_name VARCHAR(100) AFTER tracking_number,
ADD COLUMN sender_phone VARCHAR(20) AFTER sender_name,
ADD COLUMN sender_address TEXT AFTER sender_phone,
ADD COLUMN receiver_name VARCHAR(100) AFTER sender_address,
ADD COLUMN receiver_phone VARCHAR(20) AFTER receiver_name,
ADD COLUMN receiver_address TEXT AFTER receiver_phone;

-- Update service_type enum to include new options
ALTER TABLE shipments 
MODIFY COLUMN service_type ENUM('standard', 'express', 'overnight', 'same_day', 'international', 'remote') NOT NULL;

-- Update tracking_events table to support custom event times
ALTER TABLE tracking_events 
MODIFY COLUMN event_time DATETIME NOT NULL,
ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER event_time;

-- Remove unused columns (optional - only if they exist)
-- ALTER TABLE shipments DROP COLUMN customer_id;
-- ALTER TABLE shipments DROP COLUMN pickup_address_id;
-- ALTER TABLE shipments DROP COLUMN delivery_address_id;
-- ALTER TABLE shipments DROP COLUMN total_cost;
-- ALTER TABLE shipments DROP COLUMN payment_status;

-- Drop addresses table if not needed
-- DROP TABLE IF EXISTS addresses;