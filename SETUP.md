# SWIFT-WALLET SDK Setup Guide

## Quick Setup

1. **Database Setup**
   ```sql
   -- Run this in your MySQL database
   CREATE DATABASE IF NOT EXISTS swiftwallet_sdk;
   USE swiftwallet_sdk;
   
   -- Then run the contents of database_migration.sql
   ```

2. **Configuration**
   - Edit `config.php` with your API credentials
   - Update database connection details
   - Set your callback URL


## File Overview

| File | Purpose | Description |
|------|---------|-------------|
| `config.php` | Configuration | API keys, database settings, app config |
| `functions.php` | Shared Functions | Common functions used across SDK |
| `index.php` | Payment Form | Main payment initiation form |
| `initiate.php` | Payment Handler | Processes payment initiation |
| `callback.php` | Webhook Handler | Receives payment callbacks |
| `database_migration.sql` | Database Setup | Creates required tables |
| `README.md` | Documentation | Complete SDK documentation |
| `SETUP.md` | Setup Guide | This file |

## Configuration Checklist

- [ ] Database created and tables migrated
- [ ] API key configured in `config.php`
- [ ] Callback URL set to your domain
- [ ] Database credentials updated
- [ ] Web server configured (Apache/Nginx)
- [ ] PHP extensions enabled (curl, json, mysqli)
- [ ] Directory permissions set (logs/, uploads/)

## Testing Checklist

- [ ] Database connection working
- [ ] API key valid and active
- [ ] Callback endpoint accessible
- [ ] Payment form loads correctly
- [ ] Transaction creation successful
- [ ] Logging working
- [ ] Error handling functional

## Production Checklist

- [ ] HTTPS enabled
- [ ] Error reporting disabled
- [ ] Logs directory secured
- [ ] API keys secured
- [ ] Database credentials secured
- [ ] Callback URL updated to production
- [ ] Monitoring configured
- [ ] Backup strategy implemented

## Support

For issues and questions:
1. Check the logs in `logs/` directory
2. Review `test.php` for configuration issues
3. Verify API credentials in SWIFT-WALLET dashboard
4. Check callback URL accessibility
5. Review error messages in browser console

## Version: 1.0.0 