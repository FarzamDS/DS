/**
 * purchaseorder-method.js
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 */

define([
    'Magento_Checkout/js/view/payment/default',
    'jquery',
    'mage/validation'
], function (Component, $) {
    'use strict';
    return Component.extend({
        defaults: {
            template: 'Kensium_Checkout/payment/purchaseorder-form',
            purchaseOrderNumber: $('[name="custom_attributes[po_number]"]').val()
        },
        initObservable: function () {
            this._super()
                .observe('purchaseOrderNumber');
            return this;
        },
        getData: function () {
            return {
                method: this.item.method,
                'po_number':$('[name="custom_attributes[po_number]"]').val(),
                'additional_data': null
            };
        },
        validate: function () {
            var form = 'form[data-role=purchaseorder-form]'; // Initialize variable
            return $(form).validation() && $(form).validation('isValid');
        }
    });
});
