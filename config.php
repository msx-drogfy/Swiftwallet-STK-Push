<?php
// SWIFT-WALLET API SDK Configuration
// Update these values with your actual API credentials

// API Configuration
define('API_KEY', 'YOUR_API_KEY_HERE'); // Replace with your actual API key
define('CHANNEL_ID', 1); // Replace with your channel ID (optional, uses default if not provided)
define('CALLBACK_URL', 'https://yourdomain.com/SDK/callback.php'); // Replace with your callback URL
define('API_BASE_URL', 'https://swiftwallet.co.ke/pay-app-v2/');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'swiftwallet_sdk');

// Application Settings
define('APP_NAME', 'SWIFT-WALLET SDK');
define('APP_VERSION', '1.0.0');

// Error Reporting (set to 0 for production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection function
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// Log function for debugging
function logMessage($message, $type = 'INFO') {
    $logFile = __DIR__ . '/logs/sdk_' . date('Y-m-d') . '.log';
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[$timestamp] [$type] $message" . PHP_EOL;
    
    // Create logs directory if it doesn't exist
    if (!is_dir(__DIR__ . '/logs')) {
        mkdir(__DIR__ . '/logs', 0755, true);
    }
    
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}
?> 