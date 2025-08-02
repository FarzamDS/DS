# Account Switcher Module

## Overview
The Account Switcher module allows administrators to seamlessly switch between different customer accounts for testing and support purposes.

## Features
- Secure account switching functionality
- Admin-only access control
- Audit trail for account switches
- Customer impersonation capabilities

## Installation
1. Copy the module files to your Magento installation
2. Run `php bin/magento module:enable AccountSwitcher`
3. Run `php bin/magento setup:upgrade`
4. Run `php bin/magento setup:di:compile`
5. Run `php bin/magento setup:static-content:deploy`

## Configuration
Navigate to **Admin Panel > Stores > Configuration > Account Switcher** to configure module settings.

## Usage
1. Go to **Admin Panel > Customers > All Customers**
2. Select a customer
3. Use the "Switch to Customer" action to impersonate the customer account

## Security
- Only users with appropriate permissions can use this feature
- All account switches are logged for audit purposes
- Session management ensures secure switching

## Support
For support and questions, please contact the development team.

## Version
Current version: 1.0.0

## Compatibility
- Magento 2.4.x
- PHP 8.1+ 