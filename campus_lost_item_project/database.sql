CREATE DATABASE IF NOT EXISTS campus_db;
USE campus_db;

CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_type VARCHAR(10),
    item_name VARCHAR(100),
    category VARCHAR(30),
    description TEXT,
    location VARCHAR(100),
    report_date DATE,
    report_time VARCHAR(20),
    kept_at VARCHAR(100),
    info TEXT
);
