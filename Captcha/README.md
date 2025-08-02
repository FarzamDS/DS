# Captcha Module

## Overview
The Captcha module provides enhanced CAPTCHA functionality for Magento 2, offering multiple CAPTCHA types and improved security measures to protect forms from automated attacks.

## Features
- Multiple CAPTCHA types (reCAPTCHA, hCaptcha, custom)
- Form-specific CAPTCHA configuration
- Mobile-responsive CAPTCHA
- Accessibility compliance
- Performance optimization
- Custom CAPTCHA themes

## Installation
1. Copy the module files to your Magento installation
2. Run `php bin/magento module:enable Captcha`
3. Run `php bin/magento setup:upgrade`
4. Run `php bin/magento setup:di:compile`
5. Run `php bin/magento setup:static-content:deploy`

## Configuration
Navigate to **Admin Panel > Stores > Configuration > Security > Captcha** to configure module settings.

## Supported CAPTCHA Types
- **reCAPTCHA v2**: Google's reCAPTCHA service
- **reCAPTCHA v3**: Invisible reCAPTCHA
- **hCaptcha**: Privacy-focused CAPTCHA service
- **Custom CAPTCHA**: Built-in image-based CAPTCHA

## Usage
1. Configure CAPTCHA settings in admin panel
2. Select CAPTCHA type for each form
3. Set up API keys for external services
4. Configure appearance and behavior
5. Test CAPTCHA functionality

## Features
- Multiple CAPTCHA providers support
- Form-specific configuration
- Mobile-optimized display
- Accessibility features (ARIA labels, keyboard navigation)
- Performance monitoring and analytics
- Custom styling options

## Security
- Protection against automated form submissions
- Rate limiting and blocking
- Audit logging for CAPTCHA attempts
- Secure API communication

## Support
For support and questions, please contact the development team.

## Version
Current version: 1.0.0

## Compatibility
- Magento 2.4.x
- PHP 8.1+ 