CREATE DATABASE IF NOT EXISTS econnect;
USE econnect;

-- Starter table: events are enough to support the initial browse/detail pages.
CREATE TABLE IF NOT EXISTS events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(150) NOT NULL,
    event_date DATETIME NOT NULL,
    venue VARCHAR(150) NOT NULL,
    genre VARCHAR(80) NOT NULL,
    description TEXT NOT NULL,
    ticket_price DECIMAL(8,2) NOT NULL DEFAULT 0.00,
    ticket_capacity INT NOT NULL,
    available_tickets INT NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(150) NOT NULL,
    user_email VARCHAR(150) UNIQUE NOT NULL,
    password_hash BINARY(16) NOT NULL,
    user_role VARCHAR(80) NOT NULL
);
-- Sample events make the homepage usable immediately after importing this file.
INSERT INTO events
(event_name, event_date, venue, genre, description, ticket_price, ticket_capacity, available_tickets)
VALUES
('Local Music Showcase', '2027-03-20 19:00:00', 'Riverfront Hall', 'Alternative',
 'A showcase featuring local bands and independent artists.', 18.00, 150, 150),
('Spring Jazz Night', '2027-04-10 20:00:00', 'Blue Note Room', 'Jazz',
 'An evening of live jazz performances in an intimate venue.', 25.00, 100, 100),
('Community Comedy Show', '2027-05-02 19:30:00', 'The Loft', 'Comedy',
 'A night of stand-up comedy featuring regional performers.', 15.00, 80, 80);

INSERT INTO users
(user_name, user_email, password_hash, user_role)
VALUES
('temp_admin','admin@gmail.com',0,'admin'),
('temp_user','user@gmail.com',0,'user');

-- TODO: Expand the database for the complete proposal:
-- 1. users: user_id, name, email (unique), password_hash, role (user/admin)
-- 2. reservations: reservation_id, user_id, event_id, quantity, reserved_at
-- 3. reviews: review_id, user_id, event_id, rating, review_text, image_name, created_at
-- 4. inquiries: inquiry_id, user_id (nullable), name, email, subject, message, status, created_at
-- Add foreign keys between related tables.

