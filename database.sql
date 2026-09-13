-- BookNest / Book Store database installer
-- Safe for an existing bookstore database. It does not DROP existing tables.

CREATE DATABASE IF NOT EXISTS bookstore;
USE bookstore;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  author VARCHAR(150) NOT NULL,
  category_id INT,
  price DECIMAL(10,2) NOT NULL,
  description TEXT,
  image VARCHAR(255),
  stock INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Compatibility for older books tables.
SET @sql = (SELECT IF(
  COUNT(*)=0,
  'ALTER TABLE books ADD COLUMN image VARCHAR(255) NULL AFTER description',
  'SELECT 1'
) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='books' AND COLUMN_NAME='image');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(
  COUNT(*)=0,
  'ALTER TABLE books ADD COLUMN stock INT DEFAULT 0 AFTER image',
  'SELECT 1'
) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='books' AND COLUMN_NAME='stock');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

CREATE TABLE IF NOT EXISTS cart (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  book_id INT NOT NULL,
  quantity INT DEFAULT 1
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total_amount DECIMAL(10,2) NOT NULL,
  status VARCHAR(50) DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  book_id INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(10,2) NOT NULL
);

INSERT INTO categories (name)
SELECT 'Programming' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name='Programming');
INSERT INTO categories (name)
SELECT 'Database' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name='Database');
INSERT INTO categories (name)
SELECT 'Web Development' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name='Web Development');
INSERT INTO categories (name)
SELECT 'Computer Science' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name='Computer Science');
INSERT INTO categories (name)
SELECT 'Novel' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name='Novel');

-- Add demo books only when that title is not already present.
INSERT INTO books(title,author,category_id,price,description,image,stock)
SELECT 'PHP & MySQL','Luke Welling',(SELECT id FROM categories WHERE name='Programming' LIMIT 1),450,'PHP and MySQL programming book','uploads/books/php_mysql.jpg',20
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title='PHP & MySQL');

INSERT INTO books(title,author,category_id,price,description,image,stock)
SELECT 'JavaScript Basics','David Flanagan',(SELECT id FROM categories WHERE name='Web Development' LIMIT 1),500,'Learn JavaScript from basics','uploads/books/javascript.jpg',15
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title='JavaScript Basics');

INSERT INTO books(title,author,category_id,price,description,image,stock)
SELECT 'Database Management','Raghu Ramakrishnan',(SELECT id FROM categories WHERE name='Database' LIMIT 1),650,'Complete DBMS reference book','uploads/books/database.jpg',10
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title='Database Management');

INSERT INTO books(title,author,category_id,price,description,image,stock)
SELECT 'Computer Networks','Andrew S. Tanenbaum',(SELECT id FROM categories WHERE name='Computer Science' LIMIT 1),700,'Computer networking concepts','uploads/books/networks.jpg',12
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title='Computer Networks');

INSERT INTO books(title,author,category_id,price,description,image,stock)
SELECT 'The Alchemist','Paulo Coelho',(SELECT id FROM categories WHERE name='Novel' LIMIT 1),300,'Popular inspirational novel','uploads/books/alchemist.jpg',25
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title='The Alchemist');

-- If your existing books have no cover, use Admin > Edit Book to upload one.
-- To make an existing account admin, run separately:
-- UPDATE users SET role='admin' WHERE email='your@email.com';
