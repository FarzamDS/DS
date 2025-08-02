/**
 * payInvoice.js
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 */

define([
    'jquery'
  ], function($){ 
    $(document).ready(function(){
        if($('body.customer-invoice-view').length) {
            $(".partial_payment_button").click(function(){
                if($('.field_amount').hasClass('active')) {
                    $('.field_amount').hide();
                    $('.field_amount').removeClass('active');
                    $('.full_pay').show();
                } else {
                    $('.field_amount').show();
                    $('.field_amount').addClass('active');
                    $('.full_pay').hide();
                }
            });
        }
    });
});