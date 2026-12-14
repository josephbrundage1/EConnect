CREATE DATABASE IF NOT EXISTS econnect;
USE econnect;

-- Events available for users to browse and reserve.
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
) ENGINE=InnoDB;

-- User accounts.
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(150) NOT NULL,
    user_email VARCHAR(150) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    user_role VARCHAR(80) NOT NULL
) ENGINE=InnoDB;

-- Upgrade databases created with the previous starter schema.
-- PHP password_hash() values require more than 16 bytes.
ALTER TABLE users
    MODIFY password_hash VARCHAR(255) NOT NULL;

-- A reservation belongs to one user and one event.
CREATE TABLE IF NOT EXISTS reservations (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    reserved_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_reservations_user_id (user_id),
    INDEX idx_reservations_event_id (event_id),

    CONSTRAINT chk_reservations_quantity CHECK (quantity > 0),
    CONSTRAINT fk_reservations_user
        FOREIGN KEY (user_id) REFERENCES users(user_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_reservations_event
        FOREIGN KEY (event_id) REFERENCES events(event_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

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

-- Placeholder accounts only. Register real accounts through the application
-- so PHP can create valid password_hash() values.
INSERT INTO users
(user_name, user_email, password_hash, user_role)
VALUES
('temp_admin','admin@gmail.com','CHANGE_ME_BEFORE_USE','admin'),
('temp_user','user@gmail.com','CHANGE_ME_BEFORE_USE','user');

-- Future proposal features can add reviews and inquiries tables.
