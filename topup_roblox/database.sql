-- Database untuk Sistem Top Up Roblox
CREATE DATABASE IF NOT EXISTS topup_roblox;
USE topup_roblox;

-- Tabel Admin
CREATE TABLE IF NOT EXISTS admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Produk/Paket Robux
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    robux_amount INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    original_price DECIMAL(10,2) DEFAULT NULL,
    discount INT DEFAULT 0,
    description TEXT,
    image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Transaksi
CREATE TABLE IF NOT EXISTS transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id VARCHAR(50) UNIQUE NOT NULL,
    user_id VARCHAR(100) NOT NULL,
    username_roblox VARCHAR(100) NOT NULL,
    product_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Tabel Metode Pembayaran
CREATE TABLE IF NOT EXISTS payment_methods (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    type VARCHAR(50) NOT NULL,
    account_number VARCHAR(100),
    account_name VARCHAR(100),
    status ENUM('active', 'inactive') DEFAULT 'active',
    icon VARCHAR(255)
);

-- Insert Admin Default
INSERT INTO admin (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@cbtopup.com');
-- Password default: password

-- Insert Produk Sample
-- Format: price = harga setelah diskon, original_price = harga sebelum diskon
INSERT INTO products (name, robux_amount, price, original_price, discount, description, image) VALUES
('80 Robux', 80, 15000, NULL, 0, 'Paket 80 Robux untuk kebutuhan in-game Roblox', 'robux-80.png'),
('400 Robux', 400, 66500, 70000, 5, 'Paket 400 Robux dengan diskon 5%', 'robux-400.png'),
('800 Robux', 800, 121500, 135000, 10, 'Paket 800 Robux dengan diskon 10%', 'robux-800.png'),
('1700 Robux', 1700, 229500, 270000, 15, 'Paket 1700 Robux dengan diskon 15%', 'robux-1700.png'),
('4500 Robux', 4500, 540000, 675000, 20, 'Paket 4500 Robux dengan diskon 20%', 'robux-4500.png'),
('10000 Robux', 10000, 1012500, 1350000, 25, 'Paket 10000 Robux dengan diskon 25%', 'robux-10000.png');

-- Insert Payment Methods
INSERT INTO payment_methods (name, type, account_number, account_name, icon) VALUES
('BCA', 'bank', '1234567890', 'CB Top Up', 'bca.png'),
('Mandiri', 'bank', '0987654321', 'CB Top Up', 'mandiri.png'),
('BRI', 'bank', '5566778899', 'CB Top Up', 'bri.png'),
('OVO', 'ewallet', '081259366542', 'CB Store', 'ovo.png'),
('DANA', 'ewallet', '081259366542', 'CB Store', 'dana.png'),
('GoPay', 'ewallet', '081259366542', 'CB Store', 'gopay.png'),
('QRIS', 'qris', 'Scan QR Code', 'CB Top Up', 'qris.png');
