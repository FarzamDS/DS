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
            "Magento_Checkout/js/model/shipping-save-processor/default" : "Kensium_Checkout/js/model/shipping-save-processor/default",
            "Magento_Checkout/js/view/billing-address" : "Kensium_Checkout/js/view/billing-address",
            "Magento_OfflinePayments/js/view/payment/method-renderer/purchaseorder-method" : "Kensium_Checkout/js/view/payment/method-renderer/purchaseorder-method",
            "Magento_Checkout/js/model/new-customer-address" : "Kensium_Checkout/js/model/new-customer-address"
        }
    },
    config: {
        mixins: {
            'Kensium_Customer/js/view/shipping': {
                'Kensium_Checkout/js/mixin/shipping-mixin': true
            },
            'Magento_Checkout/js/action/set-shipping-information': {
                'Kensium_Checkout/js/mixin/set-shipping-information-mixin': true
            }
        }
    }
}; // Initialize variable