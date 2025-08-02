/**
 * requirejs-config.js
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 */

var config = {
    "map": {
        "*": {
            "Magento_Checkout/js/view/shipping" : "Kensium_Customer/js/view/shipping",
            "Magento_Company/js/validation" : "Kensium_Customer/js/validation"
        }
    },
    config: {
        mixins: {
            'mage/validation': {
                'Kensium_Customer/js/validation-mixin': true
            }
        }
    }
}; // Initialize variable
