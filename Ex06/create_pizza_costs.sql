-- Pizza prices and topping prices based on the supplied ISTE 240 SQL file.
DROP TABLE IF EXISTS page_hits;
DROP TABLE IF EXISTS pizzatopping;
DROP TABLE IF EXISTS pizzacost;

CREATE TABLE pizzacost (
    size CHAR(2) PRIMARY KEY,
    price DECIMAL(7,2) UNSIGNED DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO pizzacost (size, price) VALUES
('P', 7.99), ('S', 10.99), ('M', 13.99),
('L', 16.99), ('H', 25.00), ('DH', 37.50);

CREATE TABLE pizzatopping (
    ID TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    topping VARCHAR(30) NOT NULL,
    cost DECIMAL(7,2) UNSIGNED DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO pizzatopping (topping, cost) VALUES
('Pepperoni', 1.99),
('Double Pepperoni', 2.99),
('Italian Sausage', 2.29),
('Double Sausage', 3.44),
('Bacon', 2.49),
('Double Bacon', 3.74),
('Mushrooms', 1.49),
('Double Mushrooms', 2.24),
('Green Peppers', 1.29),
('Double Peppers', 1.94),
('Black Olives', 1.59),
('Double Olives', 2.39),
('Double Cheese', 3.29);

CREATE TABLE page_hits (
    page_name VARCHAR(60) PRIMARY KEY,
    hit_count INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
