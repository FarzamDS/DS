# Admin Notification Module

## Overview
The Admin Notification module provides enhanced notification capabilities for Magento 2 admin panel, allowing for better communication and alert management.

## Features
- Custom admin notifications
- Notification management system
- Priority-based notifications
- Notification scheduling
- Email integration

## Installation
1. Copy the module files to your Magento installation
2. Run `php bin/magento module:enable AdminNotification`
3. Run `php bin/magento setup:upgrade`
4. Run `php bin/magento setup:di:compile`
5. Run `php bin/magento setup:static-content:deploy`

## Configuration
Navigate to **Admin Panel > Stores > Configuration > Admin Notification** to configure module settings.

## Usage
1. Go to **Admin Panel > System > Admin Notifications**
2. Create new notifications
3. Manage existing notifications
4. Set notification priorities and schedules

## Features
- Create custom admin notifications
- Set notification priorities (Low, Medium, High, Critical)
- Schedule notifications for specific dates
- Email notifications to admin users
- Notification categories and filtering

## Support
For support and questions, please contact the development team.

## Version
Current version: 1.0.0

## Compatibility
- Magento 2.4.x
- PHP 8.1+ 