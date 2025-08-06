<?php
require_once 'config.php';
require_once 'functions.php';

// Main execution
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
    $phone_number = isset($_POST['phone_number']) ? trim($_POST['phone_number']) : '';
    $customer_name = isset($_POST['customer_name']) ? trim($_POST['customer_name']) : '';
    $external_reference = isset($_POST['external_reference']) ? trim($_POST['external_reference']) : '';
    
    // Validation
    $errors = [];
    
    if ($amount < 1) {
        $errors[] = "Amount must be at least KES 1";
    }
    
    $formatted_phone = validatePhoneNumber($phone_number);
    if (!$formatted_phone) {
        $errors[] = "Invalid phone number format. Use 254XXXXXXXXX or 07XXXXXXXX";
    }
    
    if (empty($customer_name)) {
        $errors[] = "Customer name is required";
    }
    
    if (empty($external_reference)) {
        $errors[] = "External reference is required";
    }
    
    if (!empty($errors)) {
        $error_message = implode(', ', $errors);
        header("Location: index.php?message=" . urlencode($error_message) . "&type=error");
        exit;
    }
    
    // Check if external reference already exists
    $conn = getDBConnection();
    $external_reference_escaped = $conn->real_escape_string($external_reference);
    $check_sql = "SELECT id FROM mpesa_transactions WHERE external_reference = '$external_reference_escaped'";
    $check_result = $conn->query($check_sql);
    $conn->close();
    
    if ($check_result && $check_result->num_rows > 0) {
        header("Location: index.php?message=" . urlencode("External reference already exists. Please use a unique reference.") . "&type=error");
        exit;
    }
    
    // Save transaction to database
    if (!saveTransaction([
        'external_reference' => $external_reference,
        'amount' => $amount,
        'phone_number' => $formatted_phone,
        'customer_name' => $customer_name
    ])) {
        header("Location: index.php?message=" . urlencode("Failed to save transaction. Please try again.") . "&type=error");
        exit;
    }
    
    // Prepare API request data
    $apiData = [
        'amount' => intval($amount),
        'phone_number' => $formatted_phone,
        'external_reference' => $external_reference,
        'customer_name' => $customer_name,
        'callback_url' => CALLBACK_URL
    ];
    
    // Add channel_id if configured
    if (defined('CHANNEL_ID') && CHANNEL_ID > 0) {
        $apiData['channel_id'] = CHANNEL_ID;
    }
    
    // Make API request
    $apiResponse = makeAPIRequest($apiData);
    
    if (!$apiResponse) {
        header("Location: index.php?message=" . urlencode("Failed to connect to payment service. Please try again.") . "&type=error");
        exit;
    }
    
    $responseData = json_decode($apiResponse['response'], true);
    
    if ($apiResponse['http_code'] === 200 || $apiResponse['http_code'] === 201) {
        if (isset($responseData['success']) && $responseData['success']) {
            // Update transaction with API response
            updateTransaction($external_reference, $responseData);
            
            $success_message = "Payment initiated successfully! Please check your phone for the M-Pesa STK Push.";
            if (isset($responseData['message'])) {
                $success_message = $responseData['message'];
            }
            
            logMessage("Payment initiated successfully for reference: $external_reference", 'INFO');
            header("Location: index.php?message=" . urlencode($success_message) . "&type=success");
            exit;
        } else {
            $error_message = isset($responseData['error']) ? $responseData['error'] : "Payment initiation failed";
            logMessage("API Error: " . $error_message . " for reference: $external_reference", 'ERROR');
            header("Location: index.php?message=" . urlencode($error_message) . "&type=error");
            exit;
        }
    } else {
        $error_message = "HTTP Error: " . $apiResponse['http_code'];
        if (isset($responseData['error'])) {
            $error_message = $responseData['error'];
        }
        
        logMessage("HTTP Error: " . $apiResponse['http_code'] . " for reference: $external_reference", 'ERROR');
        header("Location: index.php?message=" . urlencode($error_message) . "&type=error");
        exit;
    }
} else {
    // Redirect to index if accessed directly
    header("Location: index.php");
    exit;
}
?> 