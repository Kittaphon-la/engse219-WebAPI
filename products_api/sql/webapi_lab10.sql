-- sql/webapi_lab10.sql
CREATE DATABASE IF NOT EXISTS webapi_lab10 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE webapi_lab10;

DROP TABLE IF EXISTS products;
CREATE TABLE products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  sku VARCHAR(40) NOT NULL UNIQUE,
  title VARCHAR(160) NOT NULL,
  description TEXT,
  brand VARCHAR(80) NOT NULL,
  category VARCHAR(80) NOT NULL, -- gaming-keyboard, office-keyboard, etc.
  price DECIMAL(10,2) NOT NULL CHECK (price >= 0),
  image VARCHAR(255),
  stock INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
  rating_rate DECIMAL(3,2),
  rating_count INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO products (sku, title, description, brand, category, price, image, stock, rating_rate, rating_count) VALUES
('KB-GM-60', 'Phantom 60% RGB', 'คีย์บอร์ดเกมมิ่งขนาด 60% สวิตช์แดง เสียงเงียบ', 'KeyNova', 'gaming-keyboard', 1590.00, 'https://example.com/img/kb-gm-60.jpg', 25, 4.5, 120),
('KB-GM-65', 'Phantom 65% Hot-Swap', 'รองรับ hot-swap เปลี่ยนสวิตช์ได้ ไม่ต้องบัดกรี', 'KeyNova', 'gaming-keyboard', 2190.00, 'https://example.com/img/kb-gm-65.jpg', 18, 4.7, 95),
('KB-GM-75', 'Aether 75 RGB', 'เลย์เอาต์ 75% ปุ่มลูกกลิ้งปรับเสียง', 'AetherGear', 'gaming-keyboard', 2790.00, 'https://example.com/img/kb-gm-75.jpg', 15, 4.6, 88),
('KB-GM-80', 'Aether TKL Wireless', 'TKL ไร้สาย 2.4G + Bluetooth + USB', 'AetherGear', 'gaming-keyboard', 3290.00, 'https://example.com/img/kb-gm-80.jpg', 20, 4.4, 70),
('KB-GM-100', 'Glacier Fullsize Blue', 'ฟูลไซส์ สวิตช์น้ำเงิน คลิกกี้', 'PolarTech', 'gaming-keyboard', 2490.00, 'https://example.com/img/kb-gm-100.jpg', 30, 4.2, 60),
('KB-GM-101', 'Glacier Fullsize Brown', 'ฟูลไซส์ สวิตช์น้ำตาล สัมผัสนุ่ม', 'PolarTech', 'gaming-keyboard', 2590.00, 'https://example.com/img/kb-gm-101.jpg', 28, 4.3, 58),
('KB-GM-102', 'Glacier Fullsize Red', 'ฟูลไซส์ สวิตช์แดง กดเบา เงียบ', 'PolarTech', 'gaming-keyboard', 2590.00, 'https://example.com/img/kb-gm-102.jpg', 26, 4.4, 64),
('KB-GM-90', 'Nimbus 96 Wireless', 'เลย์เอาต์ 96% รวม Numpad กะทัดรัด', 'NimbusWorks', 'gaming-keyboard', 3490.00, 'https://example.com/img/kb-gm-90.jpg', 12, 4.6, 77),
('KB-GM-70', 'Aurora 70 Gasket', 'โครงสร้าง gasket เสียงนุ่มนวล', 'AuroraLab', 'gaming-keyboard', 3990.00, 'https://example.com/img/kb-gm-70.jpg', 10, 4.8, 54),
('KB-GM-68', 'Aurora 68 Wireless', '65% + ลูกกลิ้ง เสียบได้หลายอุปกรณ์', 'AuroraLab', 'gaming-keyboard', 3590.00, 'https://example.com/img/kb-gm-68.jpg', 14, 4.7, 49),
('KB-OF-10', 'Office Slim Wireless', 'คีย์บอร์ดบาง ไร้สาย แบตทนนาน', 'TypeEasy', 'office-keyboard', 990.00, 'https://example.com/img/kb-of-10.jpg', 40, 4.1, 80),
('KB-OF-11', 'Office Silent TKL', 'ปุ่มเงียบ เหมาะออฟฟิศ', 'TypeEasy', 'office-keyboard', 1190.00, 'https://example.com/img/kb-of-11.jpg', 35, 4.2, 72),
('KB-OF-12', 'Office Fullsize', 'ปุ่มสูงคล้ายแล็ปท็อป', 'TypeEasy', 'office-keyboard', 1090.00, 'https://example.com/img/kb-of-12.jpg', 32, 4.0, 51),
('KB-PR-01', 'Pro Aluminum 75', 'โครงอลูมิเนียม พรีเมียม', 'ForgeKeys', 'gaming-keyboard', 5590.00, 'https://example.com/img/kb-pr-01.jpg', 8, 4.9, 22),
('KB-PR-02', 'Pro Aluminum TKL', 'เสียงแน่น งานประกอบเนียน', 'ForgeKeys', 'gaming-keyboard', 5290.00, 'https://example.com/img/kb-pr-02.jpg', 9, 4.8, 25),
('KB-PR-03', 'Pro Alice Split', 'เลย์เอาต์ Alice ช่วยสรีระ', 'ForgeKeys', 'ergonomic', 5790.00, 'https://example.com/img/kb-pr-03.jpg', 6, 4.7, 19),
('KB-ER-01', 'Ergo 60 Split', 'คีย์บอร์ดแยกสองฝั่ง ต่อสาย USB-C คู่', 'Ergolife', 'ergonomic', 4890.00, 'https://example.com/img/kb-er-01.jpg', 7, 4.6, 33),
('KB-ER-02', 'Ergo TKL Tent', 'ปรับองศาเต็นท์ได้ ลดปวดข้อมือ', 'Ergolife', 'ergonomic', 4590.00, 'https://example.com/img/kb-er-02.jpg', 11, 4.5, 40),
('KB-RB-01', 'Retro Typewriter Blue', 'สไตล์พิมพ์ดีด สวิตช์น้ำเงิน', 'RetroMech', 'retro', 2990.00, 'https://example.com/img/kb-rb-01.jpg', 17, 4.3, 61),
('KB-RB-02', 'Retro Typewriter Brown', 'โทนวินเทจ', 'RetroMech', 'retro', 2990.00, 'https://example.com/img/kb-rb-02.jpg', 16, 4.2, 55),
('KB-RB-03', 'Retro Compact 60', 'ขนาดกะทัดรัด', 'RetroMech', 'retro', 2690.00, 'https://example.com/img/kb-rb-03.jpg', 19, 4.1, 58),
('KB-BU-01', 'Budget 60 Red', 'สำหรับมือใหม่ สวิตช์แดง', 'ValueKey', 'gaming-keyboard', 890.00, 'https://example.com/img/kb-bu-01.jpg', 50, 4.0, 200),
('KB-BU-02', 'Budget 65 Brown', 'คุ้มค่า สวิตช์น้ำตาล', 'ValueKey', 'gaming-keyboard', 990.00, 'https://example.com/img/kb-bu-02.jpg', 48, 4.1, 180),
('KB-BU-03', 'Budget 75 Blue', 'ราคาประหยัด สวิตช์น้ำเงิน', 'ValueKey', 'gaming-keyboard', 990.00, 'https://example.com/img/kb-bu-03.jpg', 45, 3.9, 160);
