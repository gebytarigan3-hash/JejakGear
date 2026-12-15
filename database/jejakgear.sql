CREATE DATABASE IF NOT EXISTS jejakgear
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE jejakgear;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'customer') NOT NULL DEFAULT 'customer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  slug VARCHAR(90) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  description TEXT,
  price DECIMAL(12, 2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(255) NULL,
  emoji VARCHAR(12) NOT NULL DEFAULT '🎒',
  visual_class VARCHAR(30) NOT NULL DEFAULT 'sand',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_products_category
    FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  order_code VARCHAR(30) NOT NULL UNIQUE,
  total DECIMAL(12, 2) NOT NULL,
  shipping_address TEXT NOT NULL,
  payment_method VARCHAR(40) NOT NULL,
  status ENUM('Diproses', 'Dikirim', 'Selesai', 'Dibatalkan') NOT NULL DEFAULT 'Diproses',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_orders_user
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NULL,
  product_name VARCHAR(150) NOT NULL,
  price DECIMAL(12, 2) NOT NULL,
  quantity INT NOT NULL,
  subtotal DECIMAL(12, 2) NOT NULL,
  CONSTRAINT fk_items_order
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_items_product
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO categories (name, slug) VALUES
  ('Tas & Carrier', 'tas-carrier'),
  ('Tenda & Shelter', 'tenda-shelter'),
  ('Alat Masak', 'alat-masak'),
  ('Penerangan', 'penerangan'),
  ('Alas Tidur', 'alas-tidur'),
  ('Pakaian & Alas Kaki', 'pakaian-alas-kaki');

INSERT INTO products (category_id, name, description, price, stock, image, emoji, visual_class) VALUES
  (1, 'Carrier Summit 45L', 'Tas carrier 45 liter untuk pendakian singkat hingga menengah.', 685000, 12, 'carrier-45l.jpg', '🎒', 'sage'),
  (1, 'Daypack Trail 20L', 'Tas harian ringan untuk hiking dan perjalanan sehari.', 325000, 18, 'daypack-20l.jpg', '🎒', 'sand'),
  (2, 'Tenda Ridge 2P', 'Tenda dome kapasitas dua orang dengan flysheet.', 890000, 7, 'tenda-ridge-2p.jpg', '⛺', 'blue'),
  (2, 'Tenda Camp 4P', 'Tenda keluarga untuk kegiatan camping bersama.', 1250000, 5, 'tenda-camp-4p.jpg', '🏕️', 'sage'),
  (3, 'Nesting Cook Set', 'Peralatan masak ringkas untuk kegiatan outdoor.', 215000, 20, 'nesting-cookset.jpg', '🍳', 'sand'),
  (3, 'Kompor Portable', 'Kompor outdoor ringkas untuk memasak saat berkemah.', 175000, 15, 'kompor-portable.jpg', '🔥', 'peach'),
  (4, 'Headlamp 300 Lumens', 'Lampu kepala untuk penerangan saat aktivitas malam.', 145000, 22, 'headlamp-300.jpg', '🔦', 'blue'),
  (4, 'Senter Rechargeable', 'Senter isi ulang untuk kebutuhan perjalanan.', 99000, 25, 'senter-rechargeable.jpg', '🔋', 'sage'),
  (5, 'Sleeping Bag 5°C', 'Kantong tidur untuk menjaga tubuh tetap hangat.', 385000, 10, 'sleeping-bag.jpg', '🛌', 'peach'),
  (5, 'Matras Camping', 'Matras ringan sebagai alas tidur di alam terbuka.', 125000, 16, 'matras-camping.jpg', '🧘', 'sand'),
  (6, 'Sepatu Hiking', 'Sepatu outdoor dengan sol bertekstur untuk medan alam.', 575000, 8, 'sepatu-hiking.jpg', '🥾', 'sage'),
  (6, 'Jas Hujan Outdoor', 'Jas hujan ringan untuk perlindungan saat pendakian.', 165000, 14, 'jas-hujan.jpg', '🌧️', 'blue');

-- Akun admin demo. Password: admin123
INSERT INTO users (name, email, password, role) VALUES
  ('Administrator', 'admin@jejakgear.test', '$2y$12$d81dyS8IVUWmBTDymlpltuNjLmcJCfcLRm4uIzixJt8aDicF53IO.', 'admin');
