# Amasty Product Attachment API Module

## Overview
The Amasty Product Attachment API module provides REST API endpoints for managing product attachments in Magento 2, enabling external systems to interact with product files and documents.

## Features
- REST API for product attachments
- CRUD operations for attachments
- File upload and management
- Attachment metadata handling
- API authentication and authorization

## Installation
1. Copy the module files to your Magento installation
2. Run `php bin/magento module:enable AmastyProductAttachmentApi`
3. Run `php bin/magento setup:upgrade`
4. Run `php bin/magento setup:di:compile`
5. Run `php bin/magento setup:static-content:deploy`

## API Endpoints

### Get Product Attachments
```
GET /rest/V1/products/{productId}/attachments
```

### Create Product Attachment
```
POST /rest/V1/products/{productId}/attachments
```

### Update Product Attachment
```
PUT /rest/V1/products/{productId}/attachments/{attachmentId}
```

### Delete Product Attachment
```
DELETE /rest/V1/products/{productId}/attachments/{attachmentId}
```

## Configuration
Navigate to **Admin Panel > Stores > Configuration > Amasty > Product Attachments > API** to configure API settings.

## Authentication
The module uses Magento's standard API authentication methods:
- Integration tokens
- Admin tokens
- Customer tokens

## Usage
1. Generate API credentials in **Admin Panel > System > Integrations**
2. Use the provided endpoints to manage product attachments
3. Include authentication headers in API requests
4. Handle file uploads using multipart/form-data

## Support
For support and questions, please contact the development team.

## Version
Current version: 1.0.0

## Compatibility
- Magento 2.4.x
- PHP 8.1+ 