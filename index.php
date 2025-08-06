<?php
require_once 'config.php';

// Handle form submission messages
$message = '';
$messageType = '';

if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $messageType = isset($_GET['type']) ? $_GET['type'] : 'info';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - Payment Form</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        
        input[type="text"],
        input[type="number"],
        input[type="tel"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="tel"]:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0,123,255,0.3);
        }
        
        .btn {
            background-color: #007bff;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        
        .btn:hover {
            background-color: #0056b3;
        }
        
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .message.info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        
        .info-box {
            background-color: #e7f3ff;
            border: 1px solid #b3d9ff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .info-box h3 {
            margin-bottom: 10px;
            color: #0056b3;
        }
        
        .info-box ul {
            margin-left: 20px;
        }
        
        .info-box li {
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo APP_NAME; ?> v<?php echo APP_VERSION; ?></h1>
        
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div class="info-box">
            <h3>Payment Information</h3>
            <ul>
                <li>Minimum amount: KES 1</li>
                <li>Phone number format: 254XXXXXXXXX or 07XXXXXXXX</li>
                <li>External reference should be unique for each transaction</li>
                <li>You will receive an M-Pesa STK Push on your phone</li>
            </ul>
        </div>
        
        <form action="initiate.php" method="POST">
            <div class="form-group">
                <label for="amount">Amount (KES):</label>
                <input type="number" id="amount" name="amount" min="1" step="0.01" required 
                       placeholder="Enter amount in KES">
            </div>
            
            <div class="form-group">
                <label for="phone_number">Phone Number:</label>
                <input type="tel" id="phone_number" name="phone_number" required 
                       placeholder="254798765432 or 0798765432">
            </div>
            
            <div class="form-group">
                <label for="customer_name">Customer Name:</label>
                <input type="text" id="customer_name" name="customer_name" required 
                       placeholder="Enter customer name">
            </div>
            
            <div class="form-group">
                <label for="external_reference">External Reference:</label>
                <input type="text" id="external_reference" name="external_reference" required 
                       placeholder="Enter unique reference (e.g., ORDER-12345)">
            </div>
            
            <button type="submit" class="btn">Initiate Payment</button>
        </form>
        
        <div style="margin-top: 30px; text-align: center;">
            <p><strong>Powered by SWIFT-WALLET API</strong></p>
            <p><a href="https://swiftwallet.co.ke/docs/index.html" target="_blank">API Documentation</a></p>
        </div>
    </div>
    
    <script>
        // Auto-generate external reference if not provided
        document.getElementById('external_reference').addEventListener('focus', function() {
            if (!this.value) {
                const timestamp = new Date().getTime();
                const random = Math.floor(Math.random() * 1000);
                this.value = 'ORDER-' + timestamp + '-' + random;
            }
        });
        
        // Format phone number
        document.getElementById('phone_number').addEventListener('blur', function() {
            let phone = this.value.replace(/\D/g, '');
            if (phone.length === 9 && phone.startsWith('7')) {
                this.value = '254' + phone;
            } else if (phone.length === 10 && phone.startsWith('07')) {
                this.value = '254' + phone.substring(1);
            }
        });
    </script>
</body>
</html> 