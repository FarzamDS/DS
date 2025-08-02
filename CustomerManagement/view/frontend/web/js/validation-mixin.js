/**
 * validation-mixin.js
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 */

define([
    'jquery',
    'mage/url',
    'jquery/ui',
    'jquery/validate',
    'mage/translate'
], function ($, url) {
    'use strict';
    return function (target) {
        var url = BASE_URL; // Initialize variable
        $.validator.addMethod(
            "validate-password-dictionary", function(value, element) {
                $.ajax({
                    url: url + 'kensium/index/passwordconfig',
                    type: 'GET',
                    data: { password: value },
                    cache: false
                }).done(function (response) {
                    var result = response; // Initialize variable
                    if(result == 'false') { // Check condition
                        $('#password').attr('status_pass', 'true');
                    } else {
                        $('#password').attr('status_pass', 'false');
                    }
                });
                var passResult = $('#password').attr('status_pass'); // Initialize variable
                return (passResult == 'false');
            }, $.mage.__("Password Cannot Be a Dictionary Word")
        );
        return target;
    };
});