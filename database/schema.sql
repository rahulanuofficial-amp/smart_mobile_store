CREATE DATABASE IF NOT EXISTS smart_mobile_store;

USE smart_mobile_store;

CREATE TABLE users (

    id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    email VARCHAR(120) NOT NULL UNIQUE,

    phone VARCHAR(15) NOT NULL,

    password VARCHAR(255) NOT NULL,

    role ENUM('admin','customer') DEFAULT 'customer',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);


CREATE TABLE products (

    id INT AUTO_INCREMENT PRIMARY KEY,

    image VARCHAR(255),

    mobile_name VARCHAR(150) NOT NULL,

    brand VARCHAR(100) NOT NULL,

    model VARCHAR(100),

    category VARCHAR(100),

    sku VARCHAR(100),

    ram VARCHAR(50),

    storage VARCHAR(50),

    processor VARCHAR(150),

    display_size VARCHAR(50),

    refresh_rate VARCHAR(50),

    rear_camera VARCHAR(100),

    front_camera VARCHAR(100),

    battery VARCHAR(100),

    charging VARCHAR(100),

    operating_system VARCHAR(100),

    color VARCHAR(100),

    weight VARCHAR(50),

    network VARCHAR(100),

    sim_type VARCHAR(100),

    bluetooth VARCHAR(100),

    wifi VARCHAR(100),

    usb_type VARCHAR(100),

    speakers VARCHAR(100),

    fingerprint VARCHAR(100),

    face_unlock VARCHAR(100),

    waterproof VARCHAR(100),

    warranty VARCHAR(100),

    original_price DECIMAL(10,2) DEFAULT 0,

    discount INT DEFAULT 0,

    selling_price DECIMAL(10,2) DEFAULT 0,

    stock INT DEFAULT 0,

    rating DECIMAL(2,1) DEFAULT 0,

    featured TINYINT DEFAULT 0,

    bestseller TINYINT DEFAULT 0,

    delivery VARCHAR(255),

    return_policy VARCHAR(255),

    emi VARCHAR(255),

    cashback VARCHAR(255),

    box_contents TEXT,

    description TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);


CREATE TABLE orders (

    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    order_number VARCHAR(100) UNIQUE,

    customer_name VARCHAR(100),

    phone VARCHAR(15),

    email VARCHAR(120),

    address TEXT,

    city VARCHAR(100),

    state VARCHAR(100),

    pincode VARCHAR(10),

    payment_method VARCHAR(50),

    payment_status VARCHAR(50) DEFAULT 'Pending',

    total_amount DECIMAL(10,2),

    order_status VARCHAR(50) DEFAULT 'Placed',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY(user_id) REFERENCES users(id)
    ON DELETE CASCADE

);


CREATE TABLE order_items (

    id INT AUTO_INCREMENT PRIMARY KEY,

    order_id INT NOT NULL,

    product_id INT NOT NULL,

    product_name VARCHAR(150),

    price DECIMAL(10,2),

    quantity INT,

    subtotal DECIMAL(10,2),

    FOREIGN KEY(order_id) REFERENCES orders(id)
    ON DELETE CASCADE,

    FOREIGN KEY(product_id) REFERENCES products(id)
    ON DELETE CASCADE

);


CREATE TABLE contact_messages (

    id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100),

    email VARCHAR(120),

    subject VARCHAR(150),

    message TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);


INSERT INTO users
(name,email,phone,password,role)
VALUES
(
'admin',
'admin@smartstore.com',
'9866457845',
'$2y$12$BjUUMg6xEXYr01arJ4NgAe3xMlW0W83U.UDlhv7euXZ2vXQmtN9fu',
'admin'
);