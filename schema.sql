-- MySQL schema for the simple hotel app
CREATE TABLE IF NOT EXISTS rooms (
	id INT AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(120) NOT NULL,
	description TEXT NOT NULL,
	price_per_night DECIMAL(10,2) NOT NULL,
	thumbnail_url VARCHAR(500) NOT NULL,
	image_url VARCHAR(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS bookings (
	id INT AUTO_INCREMENT PRIMARY KEY,
	room_id INT NOT NULL,
	guest_name VARCHAR(160) NOT NULL,
	guest_email VARCHAR(160) NOT NULL,
	check_in DATE NOT NULL,
	check_out DATE NOT NULL,
	total_price DECIMAL(10,2) NOT NULL,
	created_at DATETIME NOT NULL,
	CONSTRAINT fk_bookings_room FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE,
	INDEX idx_room_dates (room_id, check_in, check_out)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed sample rooms
INSERT INTO rooms (name, description, price_per_night, thumbnail_url, image_url) VALUES
('Deluxe King', 'Spacious room with king bed, city view, and modern amenities.', 189.00,
 'https://images.unsplash.com/photo-1560066984-138dadb4c035?q=80&w=1200&auto=format&fit=crop',
 'https://images.unsplash.com/photo-1505691723518-36a5ac3b2c47?q=80&w=1600&auto=format&fit=crop'),
('Cozy Queen', 'Comfortable queen room perfect for solo travelers or couples.', 129.00,
 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?q=80&w=1200&auto=format&fit=crop',
 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?q=80&w=1600&auto=format&fit=crop'),
('Family Suite', 'Two-bedroom suite with living area, ideal for families.', 249.00,
 'https://images.unsplash.com/photo-1521783593447-5702fcdac8f2?q=80&w=1200&auto=format&fit=crop',
 'https://images.unsplash.com/photo-1521783593447-5702fcdac8f2?q=80&w=1600&auto=format&fit=crop');

-- Seed sample bookings
INSERT INTO bookings (room_id, guest_name, guest_email, check_in, check_out, total_price, created_at) VALUES
(1, 'John Smith', 'john.smith@example.com', '2024-12-20', '2024-12-23', 567.00, '2024-12-01 10:30:00'),
(2, 'Sarah Johnson', 'sarah.j@example.com', '2024-12-18', '2024-12-20', 258.00, '2024-12-02 14:15:00'),
(3, 'Michael Brown', 'm.brown@example.com', '2024-12-25', '2024-12-28', 747.00, '2024-12-03 09:45:00'),
(1, 'Emily Davis', 'emily.davis@example.com', '2024-12-28', '2024-12-30', 378.00, '2024-12-04 16:20:00');


