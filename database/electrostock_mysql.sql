-- ============================================================
-- ElectroStock Manager - Base de données MySQL (XAMPP)
-- ============================================================
-- Import : phpMyAdmin > Importer > Choisir ce fichier
-- Ou ligne de commande :
-- mysql -u root -p < database/electrostock_mysql.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS electrostock
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE electrostock;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS sale_items;
DROP TABLE IF EXISTS sales;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS brands;
DROP TABLE IF EXISTS categories;

SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- Table : categories
-- ------------------------------------------------------------
CREATE TABLE categories (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT NULL,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY categories_name_unique (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table : brands
-- ------------------------------------------------------------
CREATE TABLE brands (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT NULL,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY brands_name_unique (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table : products
-- Association : category (N:1), brand (N:1)
-- ------------------------------------------------------------
CREATE TABLE products (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  category_id BIGINT UNSIGNED NOT NULL,
  brand_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(255) NOT NULL,
  sku VARCHAR(255) NOT NULL,
  description TEXT NULL,
  cost_price DECIMAL(12, 2) NOT NULL,
  sale_price DECIMAL(12, 2) NOT NULL,
  stock_quantity INT UNSIGNED NOT NULL DEFAULT 0,
  low_stock_threshold INT UNSIGNED NOT NULL DEFAULT 5,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY products_sku_unique (sku),
  KEY products_category_id_brand_id_index (category_id, brand_id),
  KEY products_name_index (name),
  KEY products_stock_quantity_index (stock_quantity),
  CONSTRAINT products_category_id_foreign
    FOREIGN KEY (category_id) REFERENCES categories (id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT products_brand_id_foreign
    FOREIGN KEY (brand_id) REFERENCES brands (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table : sales
-- ------------------------------------------------------------
CREATE TABLE sales (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  reference VARCHAR(255) NOT NULL,
  sold_at DATETIME NOT NULL,
  total_amount DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  total_profit DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  notes TEXT NULL,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY sales_reference_unique (reference),
  KEY sales_sold_at_index (sold_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table : sale_items
-- Association : sale (N:1), product (N:1)
-- ------------------------------------------------------------
CREATE TABLE sale_items (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  sale_id BIGINT UNSIGNED NOT NULL,
  product_id BIGINT UNSIGNED NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  unit_cost_price DECIMAL(12, 2) NOT NULL,
  unit_sale_price DECIMAL(12, 2) NOT NULL,
  line_total DECIMAL(12, 2) NOT NULL,
  line_profit DECIMAL(12, 2) NOT NULL,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  KEY sale_items_sale_id_product_id_index (sale_id, product_id),
  CONSTRAINT sale_items_sale_id_foreign
    FOREIGN KEY (sale_id) REFERENCES sales (id)
    ON DELETE CASCADE,
  CONSTRAINT sale_items_product_id_foreign
    FOREIGN KEY (product_id) REFERENCES products (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Données de démonstration (catégories et marques)
-- ------------------------------------------------------------
INSERT INTO categories (name, description, created_at, updated_at) VALUES
('Smartphones', 'Téléphones et smartphones', NOW(), NOW()),
('Laptops', 'Ordinateurs portables', NOW(), NOW()),
('Accessories', 'Accessoires électroniques', NOW(), NOW()),
('TV & Audio', 'Téléviseurs et audio', NOW(), NOW()),
('Gaming', 'Consoles et gaming', NOW(), NOW());

INSERT INTO brands (name, description, created_at, updated_at) VALUES
('Samsung', NULL, NOW(), NOW()),
('Apple', NULL, NOW(), NOW()),
('Sony', NULL, NOW(), NOW()),
('HP', NULL, NOW(), NOW()),
('Dell', NULL, NOW(), NOW()),
('Lenovo', NULL, NOW(), NOW()),
('Xiaomi', NULL, NOW(), NOW());

-- Exemple produit (optionnel)
INSERT INTO products (
  category_id, brand_id, name, sku, description,
  cost_price, sale_price, stock_quantity, low_stock_threshold, is_active,
  created_at, updated_at
) VALUES (
  1, 1, 'Samsung Galaxy A54', 'SAM-A54-001', 'Smartphone milieu de gamme',
  2500.00, 3200.00, 10, 3, 1, NOW(), NOW()
);
