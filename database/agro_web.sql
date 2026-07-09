CREATE DATABASE agro_web;

USE agro_web;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100),
    mobile VARCHAR(15),
    email VARCHAR(100),
    password VARCHAR(255),
    state VARCHAR(100),
    district VARCHAR(100),
    village VARCHAR(100),
    farm_size VARCHAR(50)
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    category VARCHAR(50),
    price DECIMAL(10,2),
    stock INT,
    image VARCHAR(255)
);

CREATE TABLE schemes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    benefits TEXT,
    eligibility TEXT,
    apply_link VARCHAR(255)
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_price DECIMAL(10,2),
    status VARCHAR(50)
);

CREATE TABLE assistant_queries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    question TEXT,
    answer TEXT
);

CREATE TABLE soil_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    ph FLOAT,
    nitrogen FLOAT,
    phosphorus FLOAT,
    potassium FLOAT
);