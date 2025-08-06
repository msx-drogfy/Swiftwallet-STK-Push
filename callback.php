<?php
require_once 'config.php';
require_once 'functions.php';

// Main callback processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the raw POST data
    $input = file_get_contents('php://input');
    $callback_data = json_decode($input, true);
    
    // Log the callback data
    logMessage("Callback received: " . $input, 'INFO');
    
    // Validate callback data
    if (!$callback_data) {
        logMessage("Invalid JSON data received in callback", 'ERROR');
        http_response_code(400);
        echo json_encode(['ResultCode' => 1, 'ResultDesc' => 'Invalid JSON data']);
        exit;
    }
    
    // Check for required fields
    $required_fields = ['external_reference', 'status'];
    foreach ($required_fields as $field) {
        if (!isset($callback_data[$field])) {
            logMessage("Missing required field: $field", 'ERROR');
            http_response_code(400);
            echo json_encode(['ResultCode' => 1, 'ResultDesc' => "Missing required field: $field"]);
            exit;
        }
    }
    
    $external_reference = $callback_data['external_reference'];
    $status = $callback_data['status'];
    $transaction_id = isset($callback_data['transaction_id']) ? $callback_data['transaction_id'] : null;
    $checkout_request_id = isset($callback_data['checkout_request_id']) ? $callback_data['checkout_request_id'] : null;
    $merchant_request_id = isset($callback_data['merchant_request_id']) ? $callback_data['merchant_request_id'] : null;
    $service_fee = isset($callback_data['service_fee']) ? floatval($callback_data['service_fee']) : 0;
    $channel_info = isset($callback_data['channel_info']) ? $callback_data['channel_info'] : null;
    $result = isset($callback_data['result']) ? $callback_data['result'] : null;
    
    // Get transaction from database
    $transaction = getTransactionByReference($external_reference);
    
    if (!$transaction) {
        logMessage("Transaction not found for reference: $external_reference", 'ERROR');
        http_response_code(404);
        echo json_encode(['ResultCode' => 1, 'ResultDesc' => 'Transaction not found']);
        exit;
    }
    
    // Process the callback based on status
    if ($status === 'completed') {
        // Payment was successful
        $mpesa_receipt = null;
        $result_code = null;
        $result_desc = null;
        
        if ($result && isset($result['ResultCode']) && $result['ResultCode'] === 0) {
            $mpesa_receipt = isset($result['MpesaReceiptNumber']) ? $result['MpesaReceiptNumber'] : null;
            $result_code = $result['ResultCode'];
            $result_desc = isset($result['ResultDesc']) ? $result['ResultDesc'] : 'Payment completed successfully';
        }
        
        if (updateTransactionStatus($external_reference, 'completed', $mpesa_receipt, $result_code, $result_desc, $service_fee, $channel_info, $callback_data)) {
            logMessage("Payment completed successfully for reference: $external_reference", 'INFO');
        } else {
            logMessage("Failed to update transaction status for reference: $external_reference", 'ERROR');
        }
        
    } elseif ($status === 'failed') {
        // Payment failed
        $result_code = null;
        $result_desc = null;
        
        if ($result) {
            $result_code = isset($result['ResultCode']) ? $result['ResultCode'] : null;
            $result_desc = isset($result['ResultDesc']) ? $result['ResultDesc'] : 'Payment failed';
        }
        
        if (updateTransactionStatus($external_reference, 'failed', null, $result_code, $result_desc, $service_fee, $channel_info, $callback_data)) {
            logMessage("Payment failed for reference: $external_reference", 'INFO');
        } else {
            logMessage("Failed to update transaction status for reference: $external_reference", 'ERROR');
        }
        
    } else {
        // Unknown status
        logMessage("Unknown status received: $status for reference: $external_reference", 'WARNING');
    }
    
    // Always respond with success to acknowledge receipt
    http_response_code(200);
    echo json_encode(['ResultCode' => 0, 'ResultDesc' => 'Success']);
    
} else {
    // Handle GET requests (for testing)
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        echo "<h1>SWIFT-WALLET SDK Callback Endpoint</h1>";
        echo "<p>This endpoint receives payment callbacks from SWIFT-WALLET API.</p>";
        echo "<p>Method: POST</p>";
        echo "<p>Content-Type: application/json</p>";
        echo "<hr>";
        echo "<h2>Recent Transactions</h2>";
        
        $conn = getDBConnection();
        $sql = "SELECT external_reference, amount, phone_number, customer_name, status, created_at 
                FROM mpesa_transactions 
                ORDER BY created_at DESC 
                LIMIT 10";
        
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr><th>Reference</th><th>Amount</th><th>Phone</th><th>Name</th><th>Status</th><th>Created</th></tr>";
            
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['external_reference']) . "</td>";
                echo "<td>KES " . number_format($row['amount'], 2) . "</td>";
                echo "<td>" . htmlspecialchars($row['phone_number']) . "</td>";
                echo "<td>" . htmlspecialchars($row['customer_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                echo "<td>" . htmlspecialchars($row['created_at']) . "</td>";
                echo "</tr>";
            }
            
            echo "</table>";
        } else {
            echo "<p>No transactions found.</p>";
        }
        
        $conn->close();
    } else {
        http_response_code(405);
        echo json_encode(['ResultCode' => 1, 'ResultDesc' => 'Method not allowed']);
    }
}
?> 