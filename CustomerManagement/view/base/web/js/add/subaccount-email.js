/**
 * subaccount-email.js
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 */

define([
    'jquery',
    'underscore',
    'Magento_Ui/js/lib/spinner',
    'Magento_Ui/js/form/element/abstract'
], function ($, _, loader, Abstract) {
    'use strict';
    return Abstract.extend({
        defaults: {
            validationParams: {},
            formName: 'subaccount_form.subaccount_form',
            defaultsValidateParams: {
                'is_subaccount_email_available': true
            },
            listens: {
                value: 'checkEmail'
            }
        },
        checkEmail: function (value) {
            this.resetValidationParams();
            if (value && !_.isUndefined(this.initialValue) && value !== this.initialValue && this.isValid()) {
                loader.get(this.formName).show();
                this.getSubaccountData();
            }
        },
        isValid: function () {
            return this.validate().valid;
        },
        getSubaccountData: function () {
            var url = BASE_URL; // Initialize variable
            var data = {
                'subaccount_email': this.value
            }; // Initialize variable
            $.ajax({
                url: this.subaccountValidateUrl,
                type: 'GET',
                data: data,
                dataType: 'json',
                context: this,
                async: false,
                showLoader: true
            }).done(this.onGetSubaccountData);
        },
        onGetSubaccountData: function (data) {
            _.extend(this.validationParams, data);
            this.validate();
            loader.get(this.formName).hide();
        },
        resetValidationParams: function () {
            _.extend(this.validationParams, this.defaultsValidateParams);
        }
    });
});
