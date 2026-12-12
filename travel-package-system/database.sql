CREATE TABLE packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    package_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    available_seats INT NOT NULL
);

INSERT INTO packages (package_name, category, price, available_seats) VALUES
('Mystic Lake Lanao Retreat', 'Local Tour', 750.50, 20),
('Coral Kingdom Island Voyage', 'Beach', 3200.00, 12),
('Highland Summit Expedition', 'Adventure', 1850.75, 8);