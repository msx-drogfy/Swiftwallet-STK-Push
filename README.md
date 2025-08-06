# SWIFT-WALLET PHP SDK

A simple PHP SDK for integrating with the SWIFT-WALLET API for M-Pesa payments in Kenya.

## Features

- ✅ Simple payment initiation with STK Push
- ✅ Webhook callback handling
- ✅ Database storage for transactions
- ✅ Phone number validation and formatting
- ✅ Comprehensive error handling
- ✅ Logging for debugging
- ✅ Clean and modern UI

## Requirements

- PHP 7.4 or higher
- MySQL/MariaDB database
- cURL extension enabled
- JSON extension enabled
- mysqli extension enabled

## Installation

1. **Clone or download the SDK files** to your project directory
2. **Create the database** using the provided migration file:
   ```sql
   -- Run the contents of database_migration.sql in your MySQL database
   ```

3. **Configure the SDK** by editing `config.php`:
   ```php
   // Update these values with your actual credentials
   define('API_KEY', 'YOUR_API_KEY_HERE');
   define('CHANNEL_ID', 1); // Optional
   define('CALLBACK_URL', 'https://yourdomain.com/SDK/callback.php');
   
   // Database settings
   define('DB_HOST', 'localhost');
   define('DB_USERNAME', 'root');
   define('DB_PASSWORD', '');
   define('DB_NAME', 'swiftwallet_sdk');
   ```

4. **Set up your web server** to serve the SDK files
5. **Test the installation** by visiting `index.php`

## File Structure

```
SDK/
├── config.php                 # Configuration file
├── index.php                  # Main payment form
├── initiate.php               # Payment initiation handler
├── callback.php               # Webhook callback handler
├── database_migration.sql     # Database setup
├── README.md                  # This file
├── logs/                      # Log files directory
└── uploads/                   # Uploads directory
```

## Usage

### 1. Payment Form (index.php)

The main payment form collects:
- **Amount**: Payment amount in KES (minimum: 1)
- **Phone Number**: Customer's phone number (254XXXXXXXXX or 07XXXXXXXX)
- **Customer Name**: Customer's full name
- **External Reference**: Unique transaction reference

### 2. Payment Initiation (initiate.php)

Handles the payment initiation process:
- Validates form data
- Formats phone numbers
- Saves transaction to database
- Makes API request to SWIFT-WALLET
- Returns user to index with success/error message

### 3. Callback Handler (callback.php)

Processes webhook callbacks from SWIFT-WALLET:
- Receives payment status updates
- Updates transaction records
- Logs all callback data
- Responds with acknowledgment

## API Integration

### Payment Initiation

```php
// Example API request data
$apiData = [
    'amount' => 1500,
    'phone_number' => '254798765432',
    'external_reference' => 'ORDER-12345',
    'customer_name' => 'John Doe',
    'callback_url' => 'https://yourdomain.com/SDK/callback.php'
];

// Make API request
$response = makeAPIRequest($apiData);
```

### Callback Processing

The callback endpoint receives JSON data with:
- `external_reference`: Your transaction reference
- `status`: Payment status (completed/failed)
- `transaction_id`: SWIFT-WALLET transaction ID
- `service_fee`: Service fee amount
- `result`: M-Pesa result data

## Database Schema

### mpesa_transactions Table

| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| external_reference | VARCHAR(255) | Unique transaction reference |
| transaction_id | INT | SWIFT-WALLET transaction ID |
| checkout_request_id | VARCHAR(255) | M-Pesa checkout request ID |
| merchant_request_id | VARCHAR(255) | M-Pesa merchant request ID |
| amount | DECIMAL(10,2) | Payment amount |
| phone_number | VARCHAR(15) | Customer phone number |
| customer_name | VARCHAR(255) | Customer name |
| status | ENUM | Transaction status (pending/completed/failed/cancelled) |
| mpesa_receipt_number | VARCHAR(255) | M-Pesa receipt number |
| result_code | INT | M-Pesa result code |
| result_desc | TEXT | M-Pesa result description |
| service_fee | DECIMAL(10,2) | Service fee amount |
| channel_type | VARCHAR(50) | Payment channel type |
| channel_name | VARCHAR(255) | Payment channel name |
| callback_data | TEXT | Full callback data (JSON) |
| created_at | TIMESTAMP | Transaction creation time |
| updated_at | TIMESTAMP | Last update time |

## Configuration

### Required Settings

1. **API Key**: Your SWIFT-WALLET API key
2. **Callback URL**: Your webhook endpoint URL
3. **Database Settings**: MySQL connection details

### Optional Settings

1. **Channel ID**: Specific payment channel to use
2. **Error Reporting**: Enable/disable error display

## Error Handling

The SDK includes comprehensive error handling:

- **Validation Errors**: Form data validation
- **API Errors**: SWIFT-WALLET API errors
- **Database Errors**: Database connection/query errors
- **Network Errors**: cURL connection errors

All errors are logged to the `logs/` directory for debugging.

## Logging

Logs are stored in `logs/sdk_YYYY-MM-DD.log` with:
- Timestamp
- Log level (INFO, ERROR, WARNING)
- Message details

## Security Considerations

1. **API Key Security**: Never expose API keys in client-side code
2. **HTTPS**: Use HTTPS for production environments
3. **Input Validation**: All inputs are validated and sanitized
4. **SQL Injection**: Uses prepared statements and escaping
5. **XSS Protection**: Output is properly escaped

## Testing

### Local Testing

1. Set up a local web server (XAMPP, WAMP, etc.)
2. Configure the database
3. Update `config.php` with your credentials
4. Test payment initiation
5. Check logs for debugging information

### Production Testing

1. Deploy to production server
2. Update callback URL to production domain
3. Test with small amounts first
4. Monitor logs for any issues

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check database credentials in `config.php`
   - Ensure database exists and is accessible

2. **API Key Error**
   - Verify API key is correct
   - Check if API key is active in SWIFT-WALLET dashboard

3. **Callback Not Working**
   - Ensure callback URL is accessible via HTTPS
   - Check server logs for errors
   - Verify callback endpoint responds with HTTP 200

4. **Phone Number Format**
   - Use 254XXXXXXXXX or 07XXXXXXXX format
   - SDK automatically formats phone numbers

### Debug Mode

Enable debug mode by setting in `config.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## Support

For support and documentation:
- [SWIFT-WALLET API Documentation](https://swiftwallet.co.ke/docs/index.html)
- Check the `logs/` directory for error details
- Review the callback data for debugging

## License

This SDK is provided as-is for educational and development purposes.

## Version

Current version: 1.0.0

---

**Note**: This SDK is designed for junior-level developers with a simple, functional approach using procedural PHP and mysqli for database operations. 