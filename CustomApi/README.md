# Custom API Module

## Overview
The Custom API module provides custom REST API endpoints for Magento 2, extending the default API functionality with additional features and custom business logic.

## Features
- Custom REST API endpoints
- API authentication and authorization
- Custom data models and interfaces
- API versioning support
- Rate limiting and throttling
- API documentation generation

## Installation
1. Copy the module files to your Magento installation
2. Run `php bin/magento module:enable CustomApi`
3. Run `php bin/magento setup:upgrade`
4. Run `php bin/magento setup:di:compile`
5. Run `php bin/magento setup:static-content:deploy`

## Configuration
Navigate to **Admin Panel > Stores > Configuration > Custom API** to configure module settings.

## API Endpoints

### Custom Product Endpoints
```
GET /rest/V1/custom/products/{productId}
POST /rest/V1/custom/products
PUT /rest/V1/custom/products/{productId}
DELETE /rest/V1/custom/products/{productId}
```

### Custom Order Endpoints
```
GET /rest/V1/custom/orders/{orderId}
POST /rest/V1/custom/orders
PUT /rest/V1/custom/orders/{orderId}
```

### Custom Customer Endpoints
```
GET /rest/V1/custom/customers/{customerId}
POST /rest/V1/custom/customers
PUT /rest/V1/custom/customers/{customerId}
```

## Authentication
The module supports standard Magento API authentication:
- Integration tokens
- Admin tokens
- Customer tokens

## Usage
1. Generate API credentials in **Admin Panel > System > Integrations**
2. Use the provided endpoints with proper authentication
3. Include required headers and parameters
4. Handle responses according to API documentation

## Features
- Custom business logic implementation
- Advanced filtering and search capabilities
- Bulk operations support
- Custom validation rules
- Error handling and logging
- API performance monitoring

## Support
For support and questions, please contact the development team.

## Version
Current version: 1.0.0

## Compatibility
- Magento 2.4.x
- PHP 8.1+ 