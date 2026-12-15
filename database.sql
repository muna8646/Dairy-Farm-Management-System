CREATE DATABASE IF NOT EXISTS dairy_farm_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dairy_farm_db;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 email VARCHAR(160) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('admin','farmer') NOT NULL DEFAULT 'farmer',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE animals (
 id INT AUTO_INCREMENT PRIMARY KEY,
 tag_number VARCHAR(50) NOT NULL UNIQUE,
 name VARCHAR(100) NOT NULL,
 breed VARCHAR(100),
 gender ENUM('Female','Male') NOT NULL DEFAULT 'Female',
 date_of_birth DATE,
 date_acquired DATE,
 status ENUM('Active','Sold','Deceased') NOT NULL DEFAULT 'Active',
 notes TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE milk_records (
 id INT AUTO_INCREMENT PRIMARY KEY,
 animal_id INT NOT NULL,
 record_date DATE NOT NULL,
 session ENUM('Morning','Evening') NOT NULL,
 litres DECIMAL(10,2) NOT NULL,
 notes TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (animal_id) REFERENCES animals(id) ON DELETE CASCADE
);

CREATE TABLE health_records (
 id INT AUTO_INCREMENT PRIMARY KEY,
 animal_id INT NOT NULL,
 record_date DATE NOT NULL,
 record_type ENUM('Vaccination','Treatment','Checkup','Other') NOT NULL,
 description TEXT NOT NULL,
 next_due_date DATE NULL,
 veterinarian VARCHAR(120),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (animal_id) REFERENCES animals(id) ON DELETE CASCADE
);

CREATE TABLE breeding_records (
 id INT AUTO_INCREMENT PRIMARY KEY,
 animal_id INT NOT NULL,
 service_date DATE NOT NULL,
 method VARCHAR(80),
 sire_details VARCHAR(120),
 expected_calving_date DATE NULL,
 outcome VARCHAR(120),
 notes TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (animal_id) REFERENCES animals(id) ON DELETE CASCADE
);

CREATE TABLE calving_records (
 id INT AUTO_INCREMENT PRIMARY KEY,
 animal_id INT NOT NULL,
 calving_date DATE NOT NULL,
 calf_tag VARCHAR(50),
 calf_gender ENUM('Female','Male','Unknown') DEFAULT 'Unknown',
 notes TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (animal_id) REFERENCES animals(id) ON DELETE CASCADE
);

CREATE TABLE feeding_records (
 id INT AUTO_INCREMENT PRIMARY KEY,
 animal_id INT NULL,
 feed_name VARCHAR(120) NOT NULL,
 quantity DECIMAL(10,2) NOT NULL,
 unit VARCHAR(30) NOT NULL DEFAULT 'kg',
 feed_date DATE NOT NULL,
 notes TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (animal_id) REFERENCES animals(id) ON DELETE SET NULL
);

CREATE TABLE finances (
 id INT AUTO_INCREMENT PRIMARY KEY,
 transaction_date DATE NOT NULL,
 type ENUM('Income','Expense') NOT NULL,
 category VARCHAR(100) NOT NULL,
 description VARCHAR(255),
 amount DECIMAL(12,2) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- First account can be registered through register.php. Promote it to admin:
-- UPDATE users SET role='admin' WHERE email='your-email@example.com';
