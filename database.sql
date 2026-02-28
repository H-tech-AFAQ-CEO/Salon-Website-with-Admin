-- Salon Booking System Database Schema
-- Run this SQL to create all necessary tables

-- Admin users table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);

-- Insert default admin (password: admin123)
INSERT IGNORE INTO admins (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@salon.com');

-- Services table
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    duration VARCHAR(20) NOT NULL,
    image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Clients table
CREATE TABLE IF NOT EXISTS clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    notes TEXT,
    total_visits INT DEFAULT 0,
    last_visit DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Appointments table
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT,
    client_name VARCHAR(100) NOT NULL,
    client_email VARCHAR(100),
    client_phone VARCHAR(20),
    service VARCHAR(100) NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    amount DECIMAL(10,2) DEFAULT 0,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE SET NULL
);

-- Portfolio/Gallery table
CREATE TABLE IF NOT EXISTS portfolio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    category VARCHAR(50) NOT NULL,
    description TEXT,
    image VARCHAR(255) NOT NULL,
    alt_text VARCHAR(255),
    display_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Pricing table
CREATE TABLE IF NOT EXISTS pricing (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(50) NOT NULL,
    service_name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    display_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Testimonials table
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    text TEXT NOT NULL,
    rating INT DEFAULT 5,
    image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Site settings table
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(50) UNIQUE NOT NULL,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default settings
INSERT IGNORE INTO settings (setting_key, setting_value) VALUES 
('site_name', 'Hair by Megan Essig'),
('site_tagline', 'Balayage and Hair Color Specialist'),
('site_description', 'Megan Essig  16 years experience in balayage, hair color, haircuts, and photo shoot styling in Orlando, FL.'),
('contact_email', 'megan@meganessig.com'),
('contact_phone', '(407) 555-0123'),
('contact_address', 'Orlando, Florida'),
('business_hours', 'Mon-Sat: 9AM - 6PM'),
('facebook_url', 'https://facebook.com/'),
('instagram_url', 'https://instagram.com/'),
('booking_enabled', 'true');

-- Insert default services
INSERT INTO services (name, category, description, price, duration, status, display_order) VALUES
('Balayage', 'Color', 'Hand-painted highlights for a natural, sun-kissed look', 250, '3 hours', 'active', 1),
('Full Color', 'Color', 'Complete color transformation', 175, '2 hours', 'active', 2),
('Highlights', 'Color', 'Traditional foil highlights', 200, '2.5 hours', 'active', 3),
('Blonde Correction', 'Color', 'Corrective color for damaged or uneven blonde', 350, '4 hours', 'active', 4),
('Haircut and Style', 'Cut', 'Precision cut tailored to your face shape', 75, '1 hour', 'active', 5),
('Blowout', 'Style', 'Professional blow dry and styling', 55, '45 min', 'active', 6),
('Updo', 'Style', 'Special occasion updos', 125, '1.5 hours', 'active', 7),
('Deep Conditioning', 'Treatment', 'Intensive moisture treatment', 45, '30 min', 'active', 8);

-- Insert default pricing
INSERT INTO pricing (category, service_name, description, price, display_order) VALUES
('Color', 'Balayage', 'Hand-painted highlights - starting at', 250, 1),
('Color', 'Full Color', 'Single process color', 175, 2),
('Color', 'Partial Highlights', 'Face-framing highlights', 150, 3),
('Color', 'Full Highlights', 'Full head of highlights', 225, 4),
('Color', 'Blonde Transformation', 'From dark to blonde', 350, 5),
('Cut', 'Womens Cut', 'Precision haircut and style', 85, 6),
('Cut', 'Mens Cut', 'Classic mens haircut', 45, 7),
('Cut', 'Childrens Cut', 'For ages 12 and under', 35, 8),
('Style', 'Blowout', 'Wash and blow dry', 55, 9),
('Style', 'Special Occasion', 'Event-ready styling', 125, 10),
('Treatment', 'Deep Conditioning', 'Moisture treatment', 45, 11),
('Treatment', 'Keratin Treatment', 'Smoothing treatment', 300, 12);

-- Insert default testimonials
INSERT INTO testimonials (name, text, rating, status, display_order) VALUES
('Sarah M.', 'Megan is absolutely incredible! My balayage has never looked better. She truly understands color and knows exactly what will look best.', 5, 'active', 1),
('Jessica L.', 'I would never trust anyone else with my hair. Megan has been my stylist for years and I always leave feeling beautiful.', 5, 'active', 2),
('Amanda R.', 'The best salon experience in Orlando! Professional, talented, and the results are always stunning.', 5, 'active', 3);

-- Insert sample portfolio images
INSERT INTO portfolio (title, category, description, image, alt_text, status, display_order) VALUES
('Beautiful Balayage', 'Balayage', 'Natural sun-kissed highlights', 'balayage.jpg', 'Blonde balayage hair', 'active', 1),
('Color Transformation', 'Color', 'Full color makeover', '73094537_1543515519124798_8596662868722581504_o.jpg', 'Color transformation', 'active', 2),
('Blonde Highlights', 'Highlights', 'Bright and beautiful', '73446243_1547530238723326_3401590772464615424_o.jpg', 'Blonde highlights', 'active', 3),
('Style Preview', 'Style', 'Gorgeous flowing waves', '73475256_1544563609019989_7202031513913786368_o.jpg', 'Styled hair', 'active', 4);
