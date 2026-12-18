-- =====================================================
-- 49ers Food Ordering System — database schema + seed
-- MySQL 8+ / MariaDB 10.4+
-- Import:  mysql -u root -p < database.sql
-- =====================================================

CREATE DATABASE IF NOT EXISTS forty_niners
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE forty_niners;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS menu_items;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- -----------------------------------------------------
-- users
-- -----------------------------------------------------
CREATE TABLE users (
    id         INT           NOT NULL AUTO_INCREMENT,
    full_name  VARCHAR(100)  NOT NULL,
    email      VARCHAR(100)  NOT NULL,
    password   VARCHAR(255)  NOT NULL COMMENT 'password_hash() result',
    role       ENUM('admin','customer') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- categories (one category has many menu_items)
-- -----------------------------------------------------
CREATE TABLE categories (
    id         INT          NOT NULL AUTO_INCREMENT,
    name       VARCHAR(30)  NOT NULL,
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_categories_name (name)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- menu_items  (category_id -> categories.id)
-- A category that still has items cannot be deleted (RESTRICT).
-- -----------------------------------------------------
CREATE TABLE menu_items (
    id           INT            NOT NULL AUTO_INCREMENT,
    item_name    VARCHAR(100)   NOT NULL,
    category_id  INT            NOT NULL,
    description  TEXT           NULL,
    price        DECIMAL(10,2)  NOT NULL,
    image        VARCHAR(255)   NULL COMMENT 'file name inside assets/images',
    is_available BOOLEAN        NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    KEY idx_menu_items_category (category_id),
    CONSTRAINT fk_menu_items_category
        FOREIGN KEY (category_id) REFERENCES categories (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT chk_menu_items_price CHECK (price >= 0)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- orders
-- total_amount is computed by the triggers below.
-- -----------------------------------------------------
CREATE TABLE orders (
    id           INT            NOT NULL AUTO_INCREMENT,
    user_id      INT            NOT NULL,
    order_date   DATE           NOT NULL DEFAULT (CURRENT_DATE),
    total_amount DECIMAL(10,2)  NOT NULL DEFAULT 0.00,
    order_type   ENUM('dine_in','takeout') NOT NULL DEFAULT 'dine_in',
    status       ENUM('placed','preparing','served','cancelled') NOT NULL DEFAULT 'placed',
    PRIMARY KEY (id),
    KEY idx_orders_user (user_id),
    KEY idx_orders_status (status),
    CONSTRAINT fk_orders_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- order_items
-- subtotal = quantity x price (computed by the triggers below).
-- -----------------------------------------------------
CREATE TABLE order_items (
    id           INT            NOT NULL AUTO_INCREMENT,
    order_id     INT            NOT NULL,
    menu_item_id INT            NOT NULL,
    quantity     INT            NOT NULL DEFAULT 1,
    subtotal     DECIMAL(10,2)  NOT NULL DEFAULT 0.00,
    PRIMARY KEY (id),
    KEY idx_order_items_order (order_id),
    KEY idx_order_items_menu_item (menu_item_id),
    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id) REFERENCES orders (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_order_items_menu_item
        FOREIGN KEY (menu_item_id) REFERENCES menu_items (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT chk_order_items_quantity CHECK (quantity > 0)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Triggers: keep subtotal and orders.total_amount correct
-- -----------------------------------------------------
DELIMITER //

CREATE TRIGGER trg_order_items_bi BEFORE INSERT ON order_items
FOR EACH ROW
BEGIN
    SET NEW.subtotal = NEW.quantity * (SELECT price FROM menu_items WHERE id = NEW.menu_item_id);
END//

CREATE TRIGGER trg_order_items_bu BEFORE UPDATE ON order_items
FOR EACH ROW
BEGIN
    SET NEW.subtotal = NEW.quantity * (SELECT price FROM menu_items WHERE id = NEW.menu_item_id);
END//

CREATE TRIGGER trg_order_items_ai AFTER INSERT ON order_items
FOR EACH ROW
BEGIN
    UPDATE orders
       SET total_amount = (SELECT COALESCE(SUM(subtotal), 0) FROM order_items WHERE order_id = NEW.order_id)
     WHERE id = NEW.order_id;
END//

CREATE TRIGGER trg_order_items_au AFTER UPDATE ON order_items
FOR EACH ROW
BEGIN
    UPDATE orders
       SET total_amount = (SELECT COALESCE(SUM(subtotal), 0) FROM order_items WHERE order_id = NEW.order_id)
     WHERE id = NEW.order_id;
END//

CREATE TRIGGER trg_order_items_ad AFTER DELETE ON order_items
FOR EACH ROW
BEGIN
    UPDATE orders
       SET total_amount = (SELECT COALESCE(SUM(subtotal), 0) FROM order_items WHERE order_id = OLD.order_id)
     WHERE id = OLD.order_id;
END//

DELIMITER ;

-- =====================================================
-- SEED DATA
-- Admin    : admin@49ers.com    / Admin@12345
-- Customer : customer@49ers.com / Customer@123
-- Change these passwords after the first sign in.
-- =====================================================
INSERT INTO users (full_name, email, password, role) VALUES
    ('49ers Admin',    'admin@49ers.com',    '$2y$10$s6zPZvz9ikar731Ya.IaQe7oB7n9OQeH3SkTIkytZ5qNQdtfGncxC', 'admin'),
    ('Juan Dela Cruz', 'customer@49ers.com', '$2y$10$BF6DKH9h5jR4q4r.KXa5EO9trn4ETvHe1rqU7LuCO996s7ozT338e', 'customer');

INSERT INTO categories (name) VALUES
    ('Meals'), ('Drinks'), ('Milkshakes'), ('Combos');

INSERT INTO menu_items (item_name, category_id, price, image, is_available)
VALUES
    ('Classic Burger',       (SELECT id FROM categories WHERE name = 'Meals'),      89.00,  'sample1.png', 1),
    ('Chicken Rice Bowl',    (SELECT id FROM categories WHERE name = 'Meals'),      99.00,  'sample2.png', 1),
    ('Iced Coffee',          (SELECT id FROM categories WHERE name = 'Drinks'),     65.00,  'sample1.png', 1),
    ('Lemon Iced Tea',       (SELECT id FROM categories WHERE name = 'Drinks'),     55.00,  'sample2.png', 0),
    ('Chocolate Milkshake',  (SELECT id FROM categories WHERE name = 'Milkshakes'), 120.00, 'sample1.png', 1),
    ('Strawberry Milkshake', (SELECT id FROM categories WHERE name = 'Milkshakes'), 120.00, 'sample2.png', 1),
    ('Burger Combo',         (SELECT id FROM categories WHERE name = 'Combos'),     149.00, 'sample1.png', 1),
    ('Chicken Combo',        (SELECT id FROM categories WHERE name = 'Combos'),     159.00, 'sample2.png', 0);

-- Two sample orders (subtotal and total_amount are filled in by the triggers)
INSERT INTO orders (user_id, order_type, status) VALUES
    (2, 'dine_in', 'preparing'),
    (2, 'takeout', 'served');

INSERT INTO order_items (order_id, menu_item_id, quantity) VALUES
    (1, 1, 2), (1, 3, 1),
    (2, 7, 1);
