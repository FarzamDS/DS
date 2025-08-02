/**
 * delivery-date-block.js
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 */

define([
    'jquery',
    'ko',
    'Magento_Ui/js/form/form'
], function ($, ko, Component) {
    'use strict';
    return Component.extend({
        defaults: {
            template: 'Kensium_Checkout/delivery-date-block'
        }
    });
});
