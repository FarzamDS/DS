/**
 * set-shipping-information-mixin.js
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 */

 define([
    'jquery',
    'mage/utils/wrapper',
    'Magento_Checkout/js/model/quote'
], function ($, wrapper, quote) {
    'use strict';
    return function (setShippingInformationAction) {
        return wrapper.wrap(setShippingInformationAction, function (originalAction) {
            var shippingAddress = quote.shippingAddress(); // Initialize variable
            var po_number = $('[name="custom_attributes[po_number]"]').val(); // Initialize variable
            var onsite_contact_name = $('[name="custom_attributes[onsite_contact_name]"]').val(); // Initialize variable
            var onsite_phone_number = $('[name="custom_attributes[onsite_phone_number]"]').val(); // Initialize variable
            var shipto_fname = $('[name="custom_attributes[shipto_fname]"]').val(); // Initialize variable
            var shipto_lname = $('[name="custom_attributes[shipto_lname]"]').val(); // Initialize variable
            if (shipto_fname != '') { // Check condition
                var fname = $('[name="custom_attributes[shipto_fname]"]').val(); // Initialize variable
            } else {
                var fname = shippingAddress.firstname; // Initialize variable
            }
            if (shipto_lname != '') { // Check condition
                var lname = $('[name="custom_attributes[shipto_lname]"]').val(); // Initialize variable
            } else {
                var lname = shippingAddress.lastname; // Initialize variable
            }
            var request_date = $('[name="custom_attributes[request_date]"]').val(); // Initialize variable
            var request_time = $('[name="custom_attributes[request_time]"]').val(); // Initialize variable
                shippingAddress['customAttributes'] = [
                    {attribute_code: "PO Number", value:po_number},
                    {attribute_code: "On Site Contact Name", value:onsite_contact_name},
                    {attribute_code: "On Site Phone Number", value:onsite_phone_number},
                    {attribute_code: "Ship to First Name", value:fname},
                    {attribute_code: "Ship to Last Name", value:lname},
                    {attribute_code: "Request Date", value:request_date},
                    {attribute_code: "Request Time", value: request_time}
                ];
            return originalAction();
        });
    };
});
