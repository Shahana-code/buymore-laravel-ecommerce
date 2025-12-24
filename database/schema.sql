-- BuyMore E-Commerce Platform Database Schema
-- This file can be imported into phpMyAdmin after running Laravel migrations
-- Or use it as a reference for the database structure

-- Database: buymore

-- ============================================
-- USERS TABLE (Extended by Laravel Migration)
-- ============================================
-- Columns: id, name, email, email_verified_at, password, role, remember_token, created_at, updated_at
-- Role ENUM: 'admin', 'vendor', 'customer'

-- ============================================
-- VENDORS TABLE
-- ============================================
-- Columns: id, user_id, shop_name, status, commission_rate, created_at, updated_at
-- Status ENUM: 'pending', 'approved', 'suspended'
-- Foreign Key: user_id REFERENCES users(id) ON DELETE CASCADE

-- ============================================
-- CATEGORIES TABLE
-- ============================================
-- Columns: id, name, parent_id, created_at, updated_at
-- Foreign Key: parent_id REFERENCES categories(id) ON DELETE SET NULL

-- ============================================
-- PRODUCTS TABLE
-- ============================================
-- Columns: id, vendor_id, category_id, name, price, stock, description, status, created_at, updated_at
-- Status ENUM: 'active', 'inactive', 'draft'
-- Foreign Keys:
--   vendor_id REFERENCES vendors(id) ON DELETE CASCADE
--   category_id REFERENCES categories(id) ON DELETE SET NULL

-- ============================================
-- PRODUCT_IMAGES TABLE
-- ============================================
-- Columns: id, product_id, image_path, created_at, updated_at
-- Foreign Key: product_id REFERENCES products(id) ON DELETE CASCADE

-- ============================================
-- CARTS TABLE
-- ============================================
-- Columns: id, user_id, created_at, updated_at
-- Foreign Key: user_id REFERENCES users(id) ON DELETE CASCADE

-- ============================================
-- CART_ITEMS TABLE
-- ============================================
-- Columns: id, cart_id, product_id, quantity, created_at, updated_at
-- Foreign Keys:
--   cart_id REFERENCES carts(id) ON DELETE CASCADE
--   product_id REFERENCES products(id) ON DELETE CASCADE

-- ============================================
-- ORDERS TABLE
-- ============================================
-- Columns: id, user_id, total_amount, payment_status, order_status, created_at, updated_at
-- Foreign Key: user_id REFERENCES users(id) ON DELETE CASCADE

-- ============================================
-- ORDER_ITEMS TABLE
-- ============================================
-- Columns: id, order_id, product_id, vendor_id, quantity, price, created_at, updated_at
-- Foreign Keys:
--   order_id REFERENCES orders(id) ON DELETE CASCADE
--   product_id REFERENCES products(id) ON DELETE SET NULL
--   vendor_id REFERENCES vendors(id) ON DELETE CASCADE

-- ============================================
-- PAYMENTS TABLE
-- ============================================
-- Columns: id, order_id, payment_method, transaction_id, status, created_at, updated_at
-- Foreign Key: order_id REFERENCES orders(id) ON DELETE CASCADE

-- ============================================
-- REVIEWS TABLE
-- ============================================
-- Columns: id, user_id, product_id, rating, comment, created_at, updated_at
-- Foreign Keys:
--   user_id REFERENCES users(id) ON DELETE CASCADE
--   product_id REFERENCES products(id) ON DELETE CASCADE

-- ============================================
-- COUPONS TABLE
-- ============================================
-- Columns: id, code, discount, expiry_date, created_at, updated_at

-- ============================================
-- COMMISSIONS TABLE
-- ============================================
-- Columns: id, vendor_id, order_id, commission_amount, created_at, updated_at
-- Foreign Keys:
--   vendor_id REFERENCES vendors(id) ON DELETE CASCADE
--   order_id REFERENCES orders(id) ON DELETE CASCADE

-- ============================================
-- PAYOUTS TABLE
-- ============================================
-- Columns: id, vendor_id, amount, status, created_at, updated_at
-- Foreign Key: vendor_id REFERENCES vendors(id) ON DELETE CASCADE

-- ============================================
-- SAMPLE DATA (Optional - for testing)
-- ============================================

-- Insert Admin User
-- INSERT INTO users (name, email, password, role, created_at, updated_at) 
-- VALUES ('Admin', 'admin@buymore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NOW(), NOW());
-- Password: password

-- Insert Sample Categories
-- INSERT INTO categories (name, parent_id, created_at, updated_at) VALUES
-- ('Electronics', NULL, NOW(), NOW()),
-- ('Fashion', NULL, NOW(), NOW()),
-- ('Home & Garden', NULL, NOW(), NOW()),
-- ('Smartphones', 1, NOW(), NOW()),
-- ('Laptops', 1, NOW(), NOW());

-- Note: Run 'php artisan migrate' to create all tables automatically
-- This SQL file is for reference only
