CREATE DATABASE IF NOT EXISTS quan_ly_phong_tro
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE quan_ly_phong_tro;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS maintenance_requests;
DROP TABLE IF EXISTS invoices;
DROP TABLE IF EXISTS meter_readings;
DROP TABLE IF EXISTS contract_services;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS contracts;
DROP TABLE IF EXISTS tenants;
DROP TABLE IF EXISTS rooms;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff') NOT NULL DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE rooms (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    floor TINYINT UNSIGNED NOT NULL DEFAULT 1,
    area DECIMAL(6,2) NOT NULL,
    monthly_price DECIMAL(12,0) NOT NULL,
    deposit DECIMAL(12,0) NOT NULL DEFAULT 0,
    status ENUM('available', 'occupied', 'reserved', 'maintenance') NOT NULL DEFAULT 'available',
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE tenants (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(150) NULL,
    citizen_id VARCHAR(20) NOT NULL UNIQUE,
    date_of_birth DATE NULL,
    gender ENUM('male', 'female', 'other') NOT NULL DEFAULT 'other',
    address VARCHAR(255) NULL,
    emergency_contact VARCHAR(100) NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE contracts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(30) NOT NULL UNIQUE,
    room_id INT UNSIGNED NOT NULL,
    tenant_id INT UNSIGNED NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    monthly_price DECIMAL(12,0) NOT NULL,
    deposit DECIMAL(12,0) NOT NULL DEFAULT 0,
    status ENUM('active', 'ended', 'cancelled') NOT NULL DEFAULT 'active',
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_contract_room FOREIGN KEY (room_id) REFERENCES rooms(id),
    CONSTRAINT fk_contract_tenant FOREIGN KEY (tenant_id) REFERENCES tenants(id),
    INDEX idx_contract_status (status),
    INDEX idx_contract_dates (start_date, end_date)
) ENGINE=InnoDB;

CREATE TABLE services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(30) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    unit VARCHAR(30) NOT NULL,
    unit_price DECIMAL(12,0) NOT NULL,
    billing_type ENUM('usage', 'fixed') NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE contract_services (
    contract_id INT UNSIGNED NOT NULL,
    service_id INT UNSIGNED NOT NULL,
    quantity DECIMAL(10,2) NOT NULL DEFAULT 1,
    PRIMARY KEY (contract_id, service_id),
    CONSTRAINT fk_cs_contract FOREIGN KEY (contract_id) REFERENCES contracts(id) ON DELETE CASCADE,
    CONSTRAINT fk_cs_service FOREIGN KEY (service_id) REFERENCES services(id)
) ENGINE=InnoDB;

CREATE TABLE meter_readings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    room_id INT UNSIGNED NOT NULL,
    billing_month DATE NOT NULL,
    electric_old DECIMAL(10,2) NOT NULL DEFAULT 0,
    electric_new DECIMAL(10,2) NOT NULL DEFAULT 0,
    water_old DECIMAL(10,2) NOT NULL DEFAULT 0,
    water_new DECIMAL(10,2) NOT NULL DEFAULT 0,
    recorded_by INT UNSIGNED NULL,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_meter_room FOREIGN KEY (room_id) REFERENCES rooms(id),
    CONSTRAINT fk_meter_user FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY uk_room_month (room_id, billing_month)
) ENGINE=InnoDB;

CREATE TABLE invoices (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(30) NOT NULL UNIQUE,
    contract_id INT UNSIGNED NOT NULL,
    billing_month DATE NOT NULL,
    room_fee DECIMAL(12,0) NOT NULL DEFAULT 0,
    electric_usage DECIMAL(10,2) NOT NULL DEFAULT 0,
    electric_price DECIMAL(12,0) NOT NULL DEFAULT 0,
    water_usage DECIMAL(10,2) NOT NULL DEFAULT 0,
    water_price DECIMAL(12,0) NOT NULL DEFAULT 0,
    service_fee DECIMAL(12,0) NOT NULL DEFAULT 0,
    other_fee DECIMAL(12,0) NOT NULL DEFAULT 0,
    discount DECIMAL(12,0) NOT NULL DEFAULT 0,
    total_amount DECIMAL(12,0) NOT NULL DEFAULT 0,
    due_date DATE NOT NULL,
    status ENUM('unpaid', 'paid', 'overdue') NOT NULL DEFAULT 'unpaid',
    paid_at DATETIME NULL,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_invoice_contract FOREIGN KEY (contract_id) REFERENCES contracts(id),
    UNIQUE KEY uk_invoice_contract_month (contract_id, billing_month),
    INDEX idx_invoice_status (status)
) ENGINE=InnoDB;

CREATE TABLE maintenance_requests (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(30) NOT NULL UNIQUE,
    room_id INT UNSIGNED NOT NULL,
    tenant_id INT UNSIGNED NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    priority ENUM('low', 'medium', 'high') NOT NULL DEFAULT 'medium',
    status ENUM('pending', 'processing', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    reported_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    completed_at DATETIME NULL,
    CONSTRAINT fk_maintenance_room FOREIGN KEY (room_id) REFERENCES rooms(id),
    CONSTRAINT fk_maintenance_tenant FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE SET NULL,
    INDEX idx_maintenance_status (status)
) ENGINE=InnoDB;

INSERT INTO users (full_name, email, password, role) VALUES
('Quản trị viên', 'admin@nhatro360.vn', '$2y$12$6tnGpOkvuoZ/nWbAUW6xqeu0/vC8bRTmKcZqAs8o1ov4ukswWJcz2', 'admin');

INSERT INTO rooms (code, name, floor, area, monthly_price, deposit, status, description) VALUES
('P101', 'Phòng 101', 1, 22, 2500000, 2500000, 'occupied', 'Có ban công, điều hòa và khu bếp riêng.'),
('P102', 'Phòng 102', 1, 20, 2300000, 2300000, 'available', 'Phòng tiêu chuẩn, thoáng và nhiều ánh sáng.'),
('P201', 'Phòng 201', 2, 25, 2800000, 2800000, 'occupied', 'Phòng góc, cửa sổ lớn.'),
('P202', 'Phòng 202', 2, 18, 2100000, 2100000, 'maintenance', 'Đang bảo trì đường nước.'),
('P301', 'Phòng 301', 3, 30, 3200000, 3200000, 'available', 'Phòng rộng phù hợp hai người.');

INSERT INTO tenants (full_name, phone, email, citizen_id, date_of_birth, gender, address, emergency_contact) VALUES
('Nguyễn Văn An', '0901234567', 'an.nguyen@example.com', '001098012345', '1998-05-12', 'male', 'Hà Nội', 'Mẹ - 0911002233'),
('Trần Thu Hà', '0912345678', 'ha.tran@example.com', '001200067890', '2000-09-20', 'female', 'Hải Phòng', 'Anh trai - 0988221100'),
('Lê Minh Khoa', '0987654321', 'khoa.le@example.com', '038099009999', '1999-02-10', 'male', 'Nam Định', 'Bố - 0905008899');

INSERT INTO services (code, name, unit, unit_price, billing_type) VALUES
('electric', 'Tiền điện', 'kWh', 3500, 'usage'),
('water', 'Tiền nước', 'm³', 25000, 'usage'),
('internet', 'Internet', 'tháng', 100000, 'fixed'),
('cleaning', 'Vệ sinh chung', 'tháng', 50000, 'fixed'),
('parking', 'Gửi xe máy', 'xe/tháng', 100000, 'fixed');

INSERT INTO contracts (code, room_id, tenant_id, start_date, end_date, monthly_price, deposit, status, notes) VALUES
('HD-P101-01', 1, 1, DATE_SUB(CURDATE(), INTERVAL 4 MONTH), DATE_ADD(CURDATE(), INTERVAL 8 MONTH), 2500000, 2500000, 'active', 'Thanh toán trước ngày 05 hàng tháng.'),
('HD-P201-01', 3, 2, DATE_SUB(CURDATE(), INTERVAL 10 MONTH), DATE_ADD(CURDATE(), INTERVAL 2 MONTH), 2800000, 2800000, 'active', 'Có một xe máy.');

INSERT INTO contract_services (contract_id, service_id, quantity) VALUES
(1, 3, 1), (1, 4, 1), (1, 5, 1),
(2, 3, 1), (2, 4, 1), (2, 5, 1);

INSERT INTO meter_readings (room_id, billing_month, electric_old, electric_new, water_old, water_new, recorded_by) VALUES
(1, DATE_FORMAT(CURDATE(), '%Y-%m-01'), 1200, 1275, 110, 116, 1),
(3, DATE_FORMAT(CURDATE(), '%Y-%m-01'), 860, 912, 82, 87, 1);

INSERT INTO invoices (code, contract_id, billing_month, room_fee, electric_usage, electric_price, water_usage, water_price, service_fee, total_amount, due_date, status) VALUES
('INV-P101-DEMO', 1, DATE_FORMAT(CURDATE(), '%Y-%m-01'), 2500000, 75, 3500, 6, 25000, 250000, 3162500, DATE_ADD(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL 5 DAY), 'unpaid'),
('INV-P201-DEMO', 2, DATE_FORMAT(CURDATE(), '%Y-%m-01'), 2800000, 52, 3500, 5, 25000, 250000, 3357000, DATE_ADD(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL 5 DAY), 'paid');

UPDATE invoices SET paid_at = NOW() WHERE status = 'paid';

INSERT INTO maintenance_requests (code, room_id, tenant_id, title, description, priority, status) VALUES
('SC-P202-01', 4, NULL, 'Rò rỉ đường nước', 'Kiểm tra và thay đoạn ống dưới bồn rửa.', 'high', 'processing'),
('SC-P101-01', 1, 1, 'Đèn hành lang chập chờn', 'Đèn trước cửa phòng đôi lúc bị tắt.', 'medium', 'pending');
