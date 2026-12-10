CREATE DATABASE IF NOT EXISTS medicare_delivery;
USE medicare_delivery;

CREATE TABLE IF NOT EXISTS deliveries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_code VARCHAR(20) NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    items VARCHAR(255) NOT NULL,
    dropoff_time VARCHAR(30) NOT NULL,
    status VARCHAR(20) NOT NULL,
    rider_name VARCHAR(100) NOT NULL
);

INSERT INTO deliveries
    (order_code, customer_name, address, phone, items, dropoff_time, status, rider_name)
VALUES
    ('ORD-10475', 'Demo Customer 1', 'Sample Road 1, Dhaka', '+880 1000-000001', '3 medicines', '11:58 AM', 'Shipping', 'Shihab Rider'),
    ('ORD-10476', 'Demo Customer 2', 'Sample Road 2, Dhaka', '+880 1000-000002', '2 medicines', '11:58 AM', 'Shipping', 'Shihab Rider'),
    ('ORD-14643', 'Demo Customer 3', 'Sample Road 2, Dhaka', '+880 1000-000003', '1 medicine', '7:05 AM', 'Delivered', 'Shihab Rider');
