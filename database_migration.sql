-- SWIFT-WALLET SDK Database Migration
-- Create database and tables for M-Pesa transactions

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS swiftwallet_sdk;
USE swiftwallet_sdk;

-- Create mpesa_transactions table
CREATE TABLE IF NOT EXISTS mpesa_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    external_reference VARCHAR(255) NOT NULL UNIQUE,
    transaction_id INT,
    checkout_request_id VARCHAR(255),
    merchant_request_id VARCHAR(255),
    amount DECIMAL(10,2) NOT NULL,
    phone_number VARCHAR(15) NOT NULL,
    customer_name VARCHAR(255),
    status ENUM('pending', 'completed', 'failed', 'cancelled') DEFAULT 'pending',
    mpesa_receipt_number VARCHAR(255),
    result_code INT,
    result_desc TEXT,
    service_fee DECIMAL(10,2) DEFAULT 0.00,
    channel_type VARCHAR(50),
    channel_name VARCHAR(255),
    callback_data TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_external_reference (external_reference),
    INDEX idx_transaction_id (transaction_id),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data (optional)
-- INSERT INTO mpesa_transactions (external_reference, amount, phone_number, customer_name, status) 
-- VALUES ('TEST-001', 100.00, '254798765432', 'John Doe', 'pending'); 