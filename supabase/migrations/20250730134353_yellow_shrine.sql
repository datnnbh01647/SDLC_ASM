-- Database Schema for Hotel Booking System
-- Run this script to create all necessary tables

-- Create database
CREATE DATABASE IF NOT EXISTS hotel_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hotel_booking;

-- 1. Users table (Bảng người dùng)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    avatar VARCHAR(255),
    status ENUM('active', 'inactive', 'banned') DEFAULT 'active',
    email_verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. Hotels table (Bảng khách sạn)
CREATE TABLE hotels (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    location VARCHAR(255) NOT NULL,
    address TEXT,
    phone VARCHAR(20),
    email VARCHAR(255),
    image VARCHAR(255),
    star_rating INT DEFAULT 1 CHECK (star_rating BETWEEN 1 AND 5),
    status ENUM('active', 'inactive') DEFAULT 'active',
    check_in_time TIME DEFAULT '14:00:00',
    check_out_time TIME DEFAULT '12:00:00',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 3. Room Types table (Bảng loại phòng)
CREATE TABLE room_types (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    max_guests INT DEFAULT 2,
    amenities TEXT, -- JSON format: ["wifi", "ac", "tv", ...]
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 4. Rooms table (Bảng phòng)
CREATE TABLE rooms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    hotel_id INT NOT NULL,
    room_type_id INT NOT NULL,
    room_number VARCHAR(10) NOT NULL,
    floor_number INT,
    status ENUM('available', 'occupied', 'maintenance', 'reserved') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE,
    FOREIGN KEY (room_type_id) REFERENCES room_types(id) ON DELETE CASCADE,
    UNIQUE KEY unique_room (hotel_id, room_number)
);

-- 5. Bookings table (Bảng đặt phòng)
CREATE TABLE bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    booking_code VARCHAR(20) UNIQUE,
    user_id INT NOT NULL,
    hotel_id INT NOT NULL,
    room_id INT NOT NULL,
    room_type_id INT NOT NULL,
    checkin_date DATE NOT NULL,
    checkout_date DATE NOT NULL,
    guests INT DEFAULT 1,
    total_amount DECIMAL(10,2) NOT NULL,
    discount_amount DECIMAL(10,2) DEFAULT 0.00,
    coupon_code VARCHAR(50),
    payment_status ENUM('pending', 'paid', 'refunded', 'failed') DEFAULT 'pending',
    status ENUM('pending', 'confirmed', 'cancelled', 'completed', 'no_show') DEFAULT 'pending',
    special_requests TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE,
    FOREIGN KEY (room_type_id) REFERENCES room_types(id) ON DELETE CASCADE
);

-- 6. Payments table (Bảng thanh toán)
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT NOT NULL,
    payment_method ENUM('cash', 'card', 'bank_transfer', 'momo', 'zalopay') NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    transaction_id VARCHAR(255),
    status ENUM('pending', 'completed', 'failed', 'cancelled') DEFAULT 'pending',
    payment_date TIMESTAMP NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);

-- 7. Reviews table (Bảng đánh giá)
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    hotel_id INT NOT NULL,
    booking_id INT,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    title VARCHAR(255),
    comment TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE SET NULL
);

-- 8. Amenities table (Bảng tiện nghi)
CREATE TABLE amenities (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    icon VARCHAR(100), -- Font awesome icon class
    description TEXT,
    category ENUM('room', 'hotel', 'general') DEFAULT 'general',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 9. Hotel Amenities table (Bảng tiện nghi khách sạn)
CREATE TABLE hotel_amenities (
    id INT PRIMARY KEY AUTO_INCREMENT,
    hotel_id INT NOT NULL,
    amenity_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE,
    FOREIGN KEY (amenity_id) REFERENCES amenities(id) ON DELETE CASCADE,
    UNIQUE KEY unique_hotel_amenity (hotel_id, amenity_id)
);

-- 10. Contacts table (Bảng liên hệ)
CREATE TABLE contacts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied', 'closed') DEFAULT 'new',
    admin_reply TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 11. Settings table (Bảng cài đặt hệ thống)
CREATE TABLE settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(255) UNIQUE NOT NULL,
    setting_value TEXT,
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 12. Coupons table (Bảng mã giảm giá)
CREATE TABLE coupons (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    description TEXT,
    discount_type ENUM('percentage', 'fixed') NOT NULL,
    discount_value DECIMAL(10,2) NOT NULL,
    min_amount DECIMAL(10,2) DEFAULT 0,
    max_discount DECIMAL(10,2),
    usage_limit INT DEFAULT 1,
    used_count INT DEFAULT 0,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);



-- Insert sample data

-- Insert admin user
INSERT INTO users (full_name, email, phone, password, role) VALUES 
('Administrator', 'admin@bookingvn.com', '0123456789', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample customer
INSERT INTO users (full_name, email, phone, password, role) VALUES 
('Nguyễn Văn A', 'customer@example.com', '0987654321', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer');

-- Insert sample amenities
INSERT INTO amenities (name, icon, description, category) VALUES 
('WiFi miễn phí', 'fas fa-wifi', 'Kết nối internet không dây miễn phí', 'hotel'),
('Hồ bơi', 'fas fa-swimming-pool', 'Hồ bơi ngoài trời', 'hotel'),
('Phòng gym', 'fas fa-dumbbell', 'Phòng tập gym hiện đại', 'hotel'),
('Nhà hàng', 'fas fa-utensils', 'Nhà hàng phục vụ món ăn địa phương', 'hotel'),
('Điều hòa', 'fas fa-snowflake', 'Hệ thống điều hòa không khí', 'room'),
('TV', 'fas fa-tv', 'Tivi màn hình phẳng', 'room'),
('Tủ lạnh mini', 'fas fa-cube', 'Tủ lạnh mini trong phòng', 'room'),
('Chỗ đậu xe', 'fas fa-car', 'Bãi đậu xe miễn phí', 'hotel');

-- Insert sample hotels
INSERT INTO hotels (name, description, location, address, phone, email, image, star_rating) VALUES 
('Khách sạn Royal Palace', 'Khách sạn 5 sao sang trọng tại trung tâm thành phố với dịch vụ đẳng cấp quốc tế', 'TP. Hồ Chí Minh', '123 Đường Nguyễn Huệ, Quận 1, TP.HCM', '028-3821-5678', 'info@royalpalace.vn', 'https://images.pexels.com/photos/164595/pexels-photo-164595.jpeg', 5),

('Golden Hotel', 'Khách sạn 4 sao hiện đại với view sông Sài Gòn tuyệt đẹp', 'TP. Hồ Chí Minh', '456 Đường Tôn Đức Thắng, Quận 1, TP.HCM', '028-3821-9999', 'booking@goldenhotel.vn', 'https://images.pexels.com/photos/338504/pexels-photo-338504.jpeg', 4),

('Sea View Resort', 'Resort nghỉ dưỡng bên bờ biển với không gian xanh mát', 'Vũng Tàu', '789 Đường Thùy Vân, Vũng Tàu', '0254-3581-234', 'info@seaviewresort.vn', 'https://images.pexels.com/photos/261102/pexels-photo-261102.jpeg', 4),

('Mountain Lodge', 'Khách sạn sinh thái giữa núi rừng Đà Lạt', 'Đà Lạt', '321 Đường Trần Phú, Đà Lạt', '0263-3822-111', 'contact@mountainlodge.vn', 'https://images.pexels.com/photos/53464/sheraton-palace-hotel-san-francisco-architecture-53464.jpeg', 3),

('Beach Paradise', 'Khu nghỉ dưỡng 5 sao direct beach access', 'Nha Trang', '555 Đường Trần Phú, Nha Trang', '0258-3524-777', 'paradise@beachresort.vn', 'https://images.pexels.com/photos/161758/governor-s-mansion-building-architecture-161758.jpeg', 5),

('City Center Hotel', 'Khách sạn tiện nghi tại trung tâm Hà Nội', 'Hà Nội', '88 Đường Hoàn Kiếm, Hà Nội', '024-3936-888', 'hanoi@citycenter.vn', 'https://images.pexels.com/photos/127627/pexels-photo-127627.jpeg', 3);

-- Insert sample room types
INSERT INTO room_types (name, description, price, max_guests, amenities) VALUES 
('Phòng Standard', 'Phòng tiêu chuẩn với đầy đủ tiện nghi cơ bản', 800000, 2, '["wifi", "ac", "tv", "minibar"]'),
('Phòng Deluxe', 'Phòng cao cấp với view đẹp và không gian rộng rãi', 1200000, 2, '["wifi", "ac", "tv", "minibar", "balcony"]'),
('Phòng Suite', 'Phòng VIP với phòng khách riêng biệt', 2000000, 4, '["wifi", "ac", "tv", "minibar", "balcony", "living_room"]'),
('Phòng Family', 'Phòng gia đình rộng rãi cho 4-6 người', 1800000, 6, '["wifi", "ac", "tv", "minibar", "kitchen"]'),
('Phòng Presidential Suite', 'Phòng tổng thống siêu sang với dịch vụ butler', 5000000, 6, '["wifi", "ac", "tv", "minibar", "balcony", "living_room", "kitchen", "butler"]');

-- Insert sample rooms for each hotel
INSERT INTO rooms (hotel_id, room_type_id, room_number, floor_number) VALUES 
-- Royal Palace Hotel (id: 1)
(1, 1, '101', 1), (1, 1, '102', 1), (1, 1, '103', 1),
(1, 2, '201', 2), (1, 2, '202', 2), (1, 2, '203', 2),
(1, 3, '301', 3), (1, 3, '302', 3),
(1, 5, '401', 4),

-- Golden Hotel (id: 2)
(2, 1, '101', 1), (2, 1, '102', 1),
(2, 2, '201', 2), (2, 2, '202', 2), (2, 2, '203', 2),
(2, 3, '301', 3), (2, 3, '302', 3),

-- Sea View Resort (id: 3)
(3, 1, 'A101', 1), (3, 1, 'A102', 1),
(3, 2, 'B201', 2), (3, 2, 'B202', 2),
(3, 4, 'C301', 3), (3, 4, 'C302', 3),

-- Mountain Lodge (id: 4)
(4, 1, 'M01', 1), (4, 1, 'M02', 1), (4, 1, 'M03', 1),
(4, 2, 'M11', 2), (4, 2, 'M12', 2),

-- Beach Paradise (id: 5)
(5, 2, 'BP101', 1), (5, 2, 'BP102', 1),
(5, 3, 'BP201', 2), (5, 3, 'BP202', 2),
(5, 5, 'BP301', 3),

-- City Center Hotel (id: 6)
(6, 1, '101', 1), (6, 1, '102', 1), (6, 1, '103', 1),
(6, 2, '201', 2), (6, 2, '202', 2);

-- Insert hotel amenities
INSERT INTO hotel_amenities (hotel_id, amenity_id) VALUES 
-- Royal Palace
(1, 1), (1, 2), (1, 3), (1, 4), (1, 8),
-- Golden Hotel  
(2, 1), (2, 2), (2, 4), (2, 8),
-- Sea View Resort
(3, 1), (3, 2), (3, 4), (3, 8),
-- Mountain Lodge
(4, 1), (4, 4), (4, 8),
-- Beach Paradise
(5, 1), (5, 2), (5, 3), (5, 4), (5, 8),
-- City Center
(6, 1), (6, 4), (6, 8);

-- Insert sample settings
INSERT INTO settings (setting_key, setting_value, description) VALUES 
('site_name', 'BookingVN', 'Tên website'),
('site_description', 'Hệ thống đặt phòng khách sạn hàng đầu Việt Nam', 'Mô tả website'),
('contact_email', 'info@bookingvn.com', 'Email liên hệ'),
('contact_phone', '0123456789', 'Số điện thoại liên hệ'),
('booking_cancellation_hours', '24', 'Số giờ trước khi có thể hủy đặt phòng miễn phí'),
('max_booking_days', '30', 'Số ngày tối đa có thể đặt trước');

-- Insert sample coupons
INSERT INTO coupons (code, description, discount_type, discount_value, min_amount, start_date, end_date, usage_limit) VALUES 
('WELCOME10', 'Giảm 10% cho khách hàng mới', 'percentage', 10.00, 500000, '2024-01-01', '2024-12-31', 100),
('SUMMER2024', 'Giảm 200k cho đơn hàng mùa hè', 'fixed', 200000.00, 1000000, '2024-06-01', '2024-08-31', 50),
('VIP15', 'Giảm 15% cho thành viên VIP', 'percentage', 15.00, 2000000, '2024-01-01', '2024-12-31', 200);

-- Create indexes for better performance
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_hotels_location ON hotels(location);
CREATE INDEX idx_hotels_status ON hotels(status);
CREATE INDEX idx_rooms_hotel_status ON rooms(hotel_id, status);
CREATE INDEX idx_bookings_user ON bookings(user_id);
CREATE INDEX idx_bookings_hotel ON bookings(hotel_id);
CREATE INDEX idx_bookings_dates ON bookings(checkin_date, checkout_date);
CREATE INDEX idx_bookings_status ON bookings(status);
CREATE INDEX idx_reviews_hotel ON reviews(hotel_id);
CREATE INDEX idx_reviews_rating ON reviews(rating);

-- Create trigger to generate booking code
DELIMITER //
CREATE TRIGGER generate_booking_code 
BEFORE INSERT ON bookings 
FOR EACH ROW 
BEGIN 
    IF NEW.booking_code IS NULL THEN 
        SET NEW.booking_code = CONCAT('BK', YEAR(NOW()), LPAD(MONTH(NOW()), 2, '0'), LPAD(DAY(NOW()), 2, '0'), LPAD((SELECT COUNT(*) + 1 FROM bookings WHERE DATE(created_at) = CURDATE()), 4, '0'));
    END IF;
END//
DELIMITER ;

-- Create view for hotel statistics
CREATE VIEW hotel_stats AS
SELECT 
    h.id,
    h.name,
    h.location,
    COUNT(DISTINCT r.id) as total_rooms,
    COUNT(DISTINCT b.id) as total_bookings,
    AVG(rv.rating) as avg_rating,
    COUNT(DISTINCT rv.id) as total_reviews,
    COALESCE(SUM(CASE WHEN b.status = 'completed' THEN b.total_amount ELSE 0 END), 0) as total_revenue
FROM hotels h
LEFT JOIN rooms r ON h.id = r.hotel_id
LEFT JOIN bookings b ON h.id = b.hotel_id
LEFT JOIN reviews rv ON h.id = rv.hotel_id
WHERE h.status = 'active'
GROUP BY h.id, h.name, h.location;

COMMIT;