/**
 * shipping-save-processor.js
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 */

define([
    'jquery',
    'ko',
    'Magento_Checkout/js/model/quote',
    'Magento_Checkout/js/model/resource-url-manager',
    'mage/storage',
    'Magento_Checkout/js/model/payment-service',
    'Magento_Checkout/js/model/payment/method-converter',
    'Magento_Checkout/js/model/error-processor',
    'Magento_Checkout/js/model/full-screen-loader',
    'Magento_Checkout/js/action/select-billing-address'
], function(
    $,
    ko,
    quote,
    resourceUrlManager,
    storage,
    paymentService,
    methodConverter,
    errorProcessor,
    fullScreenLoader,
    selectBillingAddressAction
) {
    'use strict';
    return {
        saveShippingInformation: function() {
            var payload;
            var po_number = $('[name="custom_attributes[po_number]"]').val(); // Initialize variable
            var onsite_contact_name = $('[name="custom_attributes[onsite_contact_name]"]').val(); // Initialize variable
            var onsite_phone_number = $('[name="custom_attributes[onsite_phone_number]"]').val(); // Initialize variable
            var shipto_fname = $('[name="custom_attributes[shipto_fname]"]').val(); // Initialize variable
            var shipto_lname = $('[name="custom_attributes[shipto_lname]"]').val(); // Initialize variable
            var request_date = $('[name="custom_attributes[request_date]"]').val(); // Initialize variable
            var request_time = $('[name="custom_attributes[request_time]"]').val(); // Initialize variable
            if(!quote.billingAddress()) {
                selectBillingAddressAction(quote.shippingAddress());
            }
            payload = {
                addressInformation: {
                    shipping_address: quote.shippingAddress(),
                    billing_address: quote.billingAddress(),
                    shipping_method_code: quote.shippingMethod().method_code,
                    shipping_carrier_code: quote.shippingMethod().carrier_code,
                    extension_attributes: {
                        request_date: request_date,
                        request_time: request_time,
                        onsite_contact_name: onsite_contact_name,
                        onsite_phone_number: onsite_phone_number,
                        shipto_fname: shipto_fname,
                        shipto_lname: shipto_lname,
                        po_number: po_number
                    }
                }
            };
            fullScreenLoader.startLoader();
            return storage.post(
                resourceUrlManager.getUrlForSetShippingInformation(quote),
                JSON.stringify(payload)
            ).done(
                function(response) {
                    quote.setTotals(response.totals);
                    paymentService.setPaymentMethods(methodConverter(response.payment_methods));
                    fullScreenLoader.stopLoader();
                }
            ).fail( 
                function(response) {
                    errorProcessor.process(response);
                    fullScreenLoader.stopLoader();
                }
            );
        }
    };
});
