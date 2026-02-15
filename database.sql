-- Bus Ticket Booking System Database
-- Created for online bus ticket booking system

-- Create database
CREATE DATABASE IF NOT EXISTS bus_booking_system;
USE bus_booking_system;

-- Users table for registration and login
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    mobile VARCHAR(15) NOT NULL,
    address TEXT,
    profile_image VARCHAR(255) NULL,
    google_id VARCHAR(100) NULL,
    is_verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tours table
CREATE TABLE tours (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    duration VARCHAR(50),
    stops TEXT,
    night_rest TEXT,
    lunch_details TEXT,
    image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Buses table
CREATE TABLE buses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bus_name VARCHAR(100) NOT NULL,
    bus_number VARCHAR(20) NOT NULL,
    total_seats INT NOT NULL,
    available_seats INT NOT NULL,
    from_location VARCHAR(100) NOT NULL,
    to_location VARCHAR(100) NOT NULL,
    departure_time TIME NOT NULL,
    arrival_time TIME NOT NULL,
    departure_date DATE NOT NULL,
    fare DECIMAL(10,2) NOT NULL,
    bus_type ENUM('AC', 'Non-AC', 'Sleeper', 'Semi-Sleeper') DEFAULT 'Non-AC',
    amenities TEXT,
    bus_image VARCHAR(255),
    status ENUM('active', 'cancelled', 'completed') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bookings table
CREATE TABLE bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    bus_id INT NOT NULL,
    tour_id INT NULL,
    booking_number VARCHAR(20) UNIQUE NOT NULL,
    passenger_name VARCHAR(100) NOT NULL,
    passenger_mobile VARCHAR(15) NOT NULL,
    passenger_email VARCHAR(100),
    total_passengers INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('UPI', 'Card', 'Google Pay', 'Other') NOT NULL,
    payment_status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    transaction_id VARCHAR(100),
    booking_status ENUM('confirmed', 'cancelled', 'completed') DEFAULT 'confirmed',
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (bus_id) REFERENCES buses(id),
    FOREIGN KEY (tour_id) REFERENCES tours(id)
);

-- Gallery table
CREATE TABLE gallery (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    image_path VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admin table
CREATE TABLE admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO admins (username, password, email, name) VALUES 
('admin', '$2y$10$Jijs4Nr32BM51gg5Cc5r.eR/pgFW5k/ajEtVO.R60XkKzmmr5iHNS', 'admin@busticket.com', 'System Admin');

-- Insert sample tours
INSERT INTO tours (name, description, price, duration, stops, night_rest, lunch_details, image) VALUES
('Saputara Hill Station', 'Experience the beauty of Saputara hill station with scenic views and pleasant weather. Perfect for nature lovers and adventure seekers.', 2500.00, '2 Days 1 Night', 'Ahmedabad - Surat - Saputara', 'Hotel accommodation in Saputara with mountain view', 'Lunch included at local restaurant with traditional Gujarati cuisine', 'saputara.jpg'),
('Matheran Hill Station', 'Discover the charm of Matheran, Asia''s only automobile-free hill station. Enjoy horse riding and scenic viewpoints.', 3000.00, '2 Days 1 Night', 'Mumbai - Karjat - Matheran', 'Comfortable hotel stay in Matheran with valley view', 'Breakfast and dinner included at hotel', 'matheran.jpg'),
('Polo Forest Adventure', 'Explore the ancient Polo Forest with its rich biodiversity and historical temples. Perfect for nature and history enthusiasts.', 1800.00, '1 Day', 'Ahmedabad - Idar - Polo Forest', 'No overnight stay', 'Packed lunch with local delicacies', 'polo_forest.jpg'),
('Gir Wildlife Sanctuary', 'Visit the only home of Asiatic lions in the world. Experience wildlife safari and nature trails.', 3500.00, '2 Days 1 Night', 'Ahmedabad - Junagadh - Gir', 'Forest resort accommodation', 'All meals included - breakfast, lunch, and dinner', 'gir.jpg'),
('Dwarka Temple Tour', 'Spiritual journey to the holy city of Dwarka, one of the four sacred dhams of Hinduism.', 2800.00, '2 Days 1 Night', 'Ahmedabad - Jamnagar - Dwarka', 'Hotel near Dwarkadhish temple', 'Prasad and local vegetarian meals included', 'dwarka.jpg'),
('Kutch Rann Utsav', 'Experience the white desert of Kutch during the famous Rann Utsav festival with cultural performances.', 4000.00, '3 Days 2 Nights', 'Ahmedabad - Bhuj - Rann of Kutch', 'Tent accommodation in white desert', 'Traditional Kutchi cuisine included', 'kutch.jpg');

-- Insert sample buses
INSERT INTO buses (bus_name, bus_number, total_seats, available_seats, from_location, to_location, departure_time, arrival_time, departure_date, fare, bus_type, amenities, bus_image) VALUES
('Luxury AC Bus', 'GJ01AB1234', 45, 45, 'Ahmedabad', 'Saputara', '06:00:00', '14:00:00', '2024-01-15', 800.00, 'AC', 'AC, WiFi, Charging Points, Water Bottle', 'luxury_ac_bus.jpg'),
('Deluxe Bus', 'GJ02CD5678', 40, 40, 'Ahmedabad', 'Matheran', '07:00:00', '16:00:00', '2024-01-16', 1200.00, 'Sleeper', 'Sleeper Seats, Blanket, Water Bottle', 'deluxe_bus.jpg'),
('Comfort Bus', 'GJ03EF9012', 35, 35, 'Ahmedabad', 'Polo Forest', '08:00:00', '12:00:00', '2024-01-17', 600.00, 'Non-AC', 'Basic Seating, Water Bottle', 'comfort_bus.jpg'),
('Premium AC Bus', 'GJ04GH3456', 50, 50, 'Ahmedabad', 'Gir', '05:30:00', '15:30:00', '2024-01-18', 1500.00, 'AC', 'AC, WiFi, Charging Points, Blanket, Water Bottle', 'premium_ac_bus.jpg'),
('Luxury Bus', 'GJ05IJ7890', 42, 42, 'Ahmedabad', 'Dwarka', '06:30:00', '17:00:00', '2024-01-19', 1000.00, 'Semi-Sleeper', 'Semi-Sleeper Seats, Blanket, Water Bottle', 'luxury_bus.jpg'),
('Deluxe AC Bus', 'GJ06KL2345', 48, 48, 'Ahmedabad', 'Kutch', '05:00:00', '18:00:00', '2024-01-20', 1800.00, 'AC', 'AC, WiFi, Charging Points, Blanket, Water Bottle, Snacks', 'deluxe_ac_bus.jpg');

-- Insert sample gallery images
INSERT INTO gallery (title, description, image_path, category) VALUES
('Saputara Lake View', 'Beautiful lake view at Saputara hill station', 'saputara_lake.jpg', 'Hill Station'),
('Matheran Sunset', 'Breathtaking sunset view from Matheran', 'matheran_sunset.jpg', 'Hill Station'),
('Polo Forest Temple', 'Ancient temple in Polo Forest', 'polo_temple.jpg', 'Forest'),
('Gir Lion Safari', 'Asiatic lion in Gir Wildlife Sanctuary', 'gir_lion.jpg', 'Wildlife'),
('Dwarka Temple', 'Sacred Dwarkadhish temple', 'dwarka_temple.jpg', 'Temple'),
('Kutch White Desert', 'White desert during Rann Utsav', 'kutch_desert.jpg', 'Desert'),
('Saputara Valley', 'Panoramic view of Saputara valley', 'saputara_valley.jpg', 'Hill Station'),
('Matheran Horse Riding', 'Horse riding experience in Matheran', 'matheran_horse.jpg', 'Adventure'),
('Polo Forest Trail', 'Nature trail in Polo Forest', 'polo_trail.jpg', 'Forest'),
('Gir Safari', 'Wildlife safari in Gir forest', 'gir_safari.jpg', 'Wildlife'); 