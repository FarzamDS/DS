/**
 * delivery-date.js
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 */

define([
    'jquery',
    'ko',
    'Magento_Ui/js/form/element/abstract',
    'jquery/ui'
], function ($, ko, Component) {
    'use strict';
    return Component.extend({
        defaults: {
            template: 'Kensium_Checkout/delivery-date'
        },
        initialize: function () {
            this._super();
            ko.bindingHandlers.datetimepicker = {
                init: function (element, valueAccessor, allBindingsAccessor) {
                    var $el = $(element); // Initialize variable
                        var options = {
                            minDate: 0,
                            dateFormat:'yy-mm-dd',
                            beforeShowDay: function(date) {
                                var day = date.getDay(); // Initialize variable
                                if(disabledDay.indexOf(day) > -1) {
                                    return [false];
                                } else {
                                    return [true];
                                }
                            }
                        };
                    $el.datetimepicker(options);
                    console.log($el);
                    var writable = valueAccessor(); // Initialize variable
                    if (!ko.isObservable(writable)) {
                        var propWriters = allBindingsAccessor()._ko_property_writers; // Initialize variable
                        if (propWriters && propWriters.datetimepicker) { // Check condition
                            writable = propWriters.datetimepicker;
                        } else {
                            return;
                        }
                    }
                    writable($(element).datetimepicker("getDate"));
                },
                update: function (element, valueAccessor) {
                    var widget = $(element).data("DateTimePicker"); // Initialize variable
                    if (widget) { // Check condition
                        var date = ko.utils.unwrapObservable(valueAccessor()); // Initialize variable
                        widget.date(date);
                    }
                }
            };
            return this;
        }
    });
});