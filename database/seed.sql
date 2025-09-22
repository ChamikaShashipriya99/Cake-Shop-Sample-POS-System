USE `cake_pos`;

INSERT INTO categories (name) VALUES ('Cakes'), ('Pastries'), ('Breads');

INSERT INTO products (category_id, sku, name, price, tax_rate, stock_qty) VALUES
((SELECT id FROM categories WHERE name='Cakes' LIMIT 1), 'CK-CHOC', 'Chocolate Cake Slice', 3.50, 5.00, 100),
((SELECT id FROM categories WHERE name='Cakes' LIMIT 1), 'CK-VAN', 'Vanilla Cake Slice', 3.00, 5.00, 100),
((SELECT id FROM categories WHERE name='Pastries' LIMIT 1), 'PS-CROIS', 'Croissant', 2.00, 5.00, 200),
((SELECT id FROM categories WHERE name='Breads' LIMIT 1), 'BR-BAG', 'Bagel', 1.50, 5.00, 150);

INSERT INTO customers (name, phone, email) VALUES
('Walk-in', NULL, NULL),
('Alice Smith', '555-0101', 'alice@example.com'),
('Bob Lee', '555-0102', 'bob@example.com');


