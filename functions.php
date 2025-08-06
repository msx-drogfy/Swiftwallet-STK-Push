<?php
require_once 'config.php';

// Function to validate phone number format
function validatePhoneNumber($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    if (strlen($phone) === 9 && substr($phone, 0, 1) === '7') {
        return '254' . $phone;
    } elseif (strlen($phone) === 10 && substr($phone, 0, 2) === '07') {
        return '254' . substr($phone, 1);
    } elseif (strlen($phone) === 12 && substr($phone, 0, 3) === '254') {
        return $phone;
    }
    
    return false;
}

// Function to make API request
function makeAPIRequest($data) {
    $url = API_BASE_URL . 'payments.php';
    
    $headers = [
        'Authorization: Bearer ' . API_KEY,
        'Content-Type: application/json'
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        logMessage("cURL Error: " . $error, 'ERROR');
        return false;
    }
    
    return [
        'http_code' => $httpCode,
        'response' => $response
    ];
}

// Function to save transaction to database
function saveTransaction($data) {
    $conn = getDBConnection();
    
    $external_reference = $conn->real_escape_string($data['external_reference']);
    $amount = floatval($data['amount']);
    $phone_number = $conn->real_escape_string($data['phone_number']);
    $customer_name = $conn->real_escape_string($data['customer_name']);
    
    $sql = "INSERT INTO mpesa_transactions (external_reference, amount, phone_number, customer_name, status) 
            VALUES ('$external_reference', $amount, '$phone_number', '$customer_name', 'pending')";
    
    if ($conn->query($sql)) {
        $conn->close();
        return true;
    } else {
        logMessage("Database Error: " . $conn->error, 'ERROR');
        $conn->close();
        return false;
    }
}

// Function to update transaction with API response
function updateTransaction($external_reference, $apiResponse) {
    $conn = getDBConnection();
    
    $external_reference = $conn->real_escape_string($external_reference);
    $transaction_id = isset($apiResponse['transaction_id']) ? intval($apiResponse['transaction_id']) : null;
    $checkout_request_id = isset($apiResponse['checkout_request_id']) ? $conn->real_escape_string($apiResponse['checkout_request_id']) : null;
    $merchant_request_id = isset($apiResponse['merchant_request_id']) ? $conn->real_escape_string($apiResponse['merchant_request_id']) : null;
    $channel_type = isset($apiResponse['channel_type']) ? $conn->real_escape_string($apiResponse['channel_type']) : null;
    
    $sql = "UPDATE mpesa_transactions SET 
            transaction_id = " . ($transaction_id ? $transaction_id : 'NULL') . ",
            checkout_request_id = " . ($checkout_request_id ? "'$checkout_request_id'" : 'NULL') . ",
            merchant_request_id = " . ($merchant_request_id ? "'$merchant_request_id'" : 'NULL') . ",
            channel_type = " . ($channel_type ? "'$channel_type'" : 'NULL') . "
            WHERE external_reference = '$external_reference'";
    
    $result = $conn->query($sql);
    $conn->close();
    
    return $result;
}

// Function to get transaction by external reference
function getTransactionByReference($external_reference) {
    $conn = getDBConnection();
    
    $external_reference = $conn->real_escape_string($external_reference);
    $sql = "SELECT * FROM mpesa_transactions WHERE external_reference = '$external_reference'";
    
    $result = $conn->query($sql);
    $transaction = null;
    
    if ($result && $result->num_rows > 0) {
        $transaction = $result->fetch_assoc();
    }
    
    $conn->close();
    return $transaction;
}

// Function to update transaction status
function updateTransactionStatus($external_reference, $status, $mpesa_receipt = null, $result_code = null, $result_desc = null, $service_fee = 0, $channel_info = null, $callback_data = null) {
    $conn = getDBConnection();
    
    $external_reference = $conn->real_escape_string($external_reference);
    $status = $conn->real_escape_string($status);
    $mpesa_receipt = $mpesa_receipt ? $conn->real_escape_string($mpesa_receipt) : null;
    $result_code = $result_code ? intval($result_code) : null;
    $result_desc = $result_desc ? $conn->real_escape_string($result_desc) : null;
    $service_fee = floatval($service_fee);
    $channel_info_json = $channel_info ? $conn->real_escape_string(json_encode($channel_info)) : null;
    $callback_data_json = $callback_data ? $conn->real_escape_string(json_encode($callback_data)) : null;
    
    $sql = "UPDATE mpesa_transactions SET 
            status = '$status',
            mpesa_receipt_number = " . ($mpesa_receipt ? "'$mpesa_receipt'" : 'NULL') . ",
            result_code = " . ($result_code ? $result_code : 'NULL') . ",
            result_desc = " . ($result_desc ? "'$result_desc'" : 'NULL') . ",
            service_fee = $service_fee,
            channel_name = " . ($channel_info && isset($channel_info['channel_name']) ? "'" . $conn->real_escape_string($channel_info['channel_name']) . "'" : 'NULL') . ",
            callback_data = " . ($callback_data_json ? "'$callback_data_json'" : 'NULL') . "
            WHERE external_reference = '$external_reference'";
    
    $result = $conn->query($sql);
    $conn->close();
    
    return $result;
}
?> 