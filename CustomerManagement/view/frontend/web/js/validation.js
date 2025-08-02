/**
 * validation.js
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 */

define(['jquery'], function ($) {
    'use strict';
    return function (target) {
        var asyncValidate = function (value, element) {
            return $(element).data('async-is-valid'); // Initialize variable
        };
        $.validator.addMethod(
            'validate-async-company-email',
            asyncValidate,
            $.mage.__('Company with this email address already exists in the system. Enter a different email address to continue.') 
        );
        $.validator.addMethod(
            'validate-async-company-role-name',
            asyncValidate,
            $.mage.__('User role with this name already exists. Enter a different name to save this role.')
        );
        $.validator.addMethod(
            'validate-async-customer-email',
            asyncValidate,
            $.mage.__('User with this email already exists in the system. Enter a different email address to continue. If you want to use your current account as an administrator account, please contact the seller.') 
        );
        $.validator.addMethod(
            'validate-async-subaccount-email',
            asyncValidate,
            $.mage.__('Subaccount with this email already exists in the system. Enter a different email address to continue. If you want to use your current account as an administrator account, please contact the seller.') 
        );
        return target;
    };
});
