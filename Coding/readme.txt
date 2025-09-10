CREATE DATABASE website;
USE website;

-- Table for storing flight details
CREATE TABLE flights (
    id INT AUTO_INCREMENT PRIMARY KEY,
    flight_number VARCHAR(50) NOT NULL,
    departure_city VARCHAR(100) NOT NULL,
    destination_city VARCHAR(100) NOT NULL,
    departure_time DATETIME NOT NULL,
    price_per_adult DECIMAL(10, 2) NOT NULL,
    price_per_child DECIMAL(10, 2) NOT NULL,
    class_type VARCHAR(50) NOT NULL
);

-- Table for storing seat details
CREATE TABLE seats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    flight_number VARCHAR(50) NOT NULL,
    seat_number VARCHAR(50) NOT NULL,
    class_type VARCHAR(50) NOT NULL,
    is_available BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (flight_number) REFERENCES flights(flight_number)
);

-- Table for storing user information
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    flight_number VARCHAR(50) NOT NULL,
    class_type VARCHAR(50) NOT NULL,
    selected_seats VARCHAR(255) NOT NULL,
    FOREIGN KEY (flight_number) REFERENCES flights(flight_number)
);

-- Add foreign key constraints
ALTER TABLE book_user
ADD CONSTRAINT fk_user_id
FOREIGN KEY (user_id) REFERENCES users(id)
ON DELETE CASCADE;

ALTER TABLE book_user
ADD CONSTRAINT fk_flight_number
FOREIGN KEY (flight_number) REFERENCES flights(flight_number)
ON DELETE CASCADE;

ALTER TABLE seats
ADD CONSTRAINT fk_flight_number_seats
FOREIGN KEY (flight_number) REFERENCES flights(flight_number)
ON DELETE CASCADE;


-- Step 1: Identify and remove orphaned records in the `seats` table
DELETE FROM seats 
WHERE flight_number NOT IN (SELECT flight_number FROM flights);

-- Step 2: Identify and remove orphaned records in the `book_user` table
DELETE FROM book_user 
WHERE flight_number NOT IN (SELECT flight_number FROM flights) 
   OR user_id NOT IN (SELECT id FROM users);

-- Step 3: Drop existing foreign key constraints if they exist
-- Drop foreign key constraints for `book_user` table
-- Checking for the existence of the constraint before attempting to drop it
SET @drop_query := (
  SELECT IF(
    (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS 
     WHERE CONSTRAINT_SCHEMA = 'website' 
       AND TABLE_NAME = 'book_user' 
       AND CONSTRAINT_NAME = 'fk_user_id') > 0,
    'ALTER TABLE book_user DROP FOREIGN KEY fk_user_id',
    'SELECT "Constraint does not exist"'
  )
);
PREPARE stmt FROM @drop_query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @drop_query := (
  SELECT IF(
    (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS 
     WHERE CONSTRAINT_SCHEMA = 'website' 
       AND TABLE_NAME = 'book_user' 
       AND CONSTRAINT_NAME = 'fk_flight_number') > 0,
    'ALTER TABLE book_user DROP FOREIGN KEY fk_flight_number',
    'SELECT "Constraint does not exist"'
  )
);
PREPARE stmt FROM @drop_query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Drop foreign key constraint for `seats` table
SET @drop_query := (
  SELECT IF(
    (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS 
     WHERE CONSTRAINT_SCHEMA = 'website' 
       AND TABLE_NAME = 'seats' 
       AND CONSTRAINT_NAME = 'fk_flight_number_seats') > 0,
    'ALTER TABLE seats DROP FOREIGN KEY fk_flight_number_seats',
    'SELECT "Constraint does not exist"'
  )
);
PREPARE stmt FROM @drop_query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Step 4: Add foreign key constraint to `book_user` for `user_id`
ALTER TABLE book_user
ADD CONSTRAINT fk_user_id
FOREIGN KEY (user_id) REFERENCES users(id)
ON DELETE CASCADE;

-- Step 5: Add foreign key constraint to `book_user` for `flight_number`
ALTER TABLE book_user
ADD CONSTRAINT fk_flight_number
FOREIGN KEY (flight_number) REFERENCES flights(flight_number)
ON DELETE CASCADE;

-- Step 6: Add foreign key constraint to `seats` for `flight_number`
ALTER TABLE seats
ADD CONSTRAINT fk_flight_number_seats
FOREIGN KEY (flight_number) REFERENCES flights(flight_number)
ON DELETE CASCADE;


-- Create the admin table
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fname VARCHAR(50),
    lname VARCHAR(50),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255)
);
