-- shopgiay.sql
CREATE DATABASE IF NOT EXISTS shopgiay CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shopgiay;

CREATE TABLE IF NOT EXISTS danhmuc (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tendm VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS sanpham (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tensp VARCHAR(255) NOT NULL,
  giasp INT NOT NULL,
  hinh VARCHAR(500),
  mota TEXT,
  iddm INT,
  FOREIGN KEY (iddm) REFERENCES danhmuc(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS taikhoan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user VARCHAR(255),
  pass VARCHAR(255),
  email VARCHAR(255) UNIQUE
);

CREATE TABLE IF NOT EXISTS donhang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  iduser INT,
  tongtien INT,
  ngaydat DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (iduser) REFERENCES taikhoan(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS ctdonhang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  iddonhang INT,
  idsp INT,
  soluong INT,
  thanhtien INT,
  FOREIGN KEY (iddonhang) REFERENCES donhang(id) ON DELETE CASCADE,
  FOREIGN KEY (idsp) REFERENCES sanpham(id) ON DELETE SET NULL
);

-- seed data: 2 danh mục
INSERT INTO danhmuc (tendm) VALUES ('Giày chạy bộ'), ('Giày casual');

-- 4 sản phẩm sample - map to categories
INSERT INTO sanpham (tensp, giasp, hinh, mota, iddm) VALUES
('SpeedRunner Pro', 2800000, 'https://images.unsplash.com/photo-1600185365926-3a2ce3cdb9c9?q=80&w=2069', 'Giày chạy bộ cao cấp', 1),
('Air-Cushion Max', 3500000, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=2070', 'Giày bóng rổ với đệm khí', 1),
('UrbanRoam Casual', 1900000, 'https://images.unsplash.com/photo-1617606002779-50e0d1a59dea?q=80&w=2070', 'Giày casual thoải mái', 2),
('Flex-Train Ultimate', 2100000, 'https://images.unsplash.com/photo-1527950129-2026724fe92c?q=80&w=2080', 'Giày tập đa năng', 2);

-- sample user (password is 'password' hashed)
INSERT INTO taikhoan (user, pass, email) VALUES ('testuser', '$2y$10$e0NR5yqzG1h3aQx6rjXg8eQY3m/1xL8uN6qWvQzFq1p6bGmH9Y8u6', 'test@example.com');
