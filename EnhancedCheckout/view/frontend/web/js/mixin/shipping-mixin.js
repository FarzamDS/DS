/**
 * shipping-mixin.js
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 */

define(
    [
        'jquery',
        'ko',
        'Magento_Ui/js/form/form',
        'mage/mage',
        'mage/calendar'
    ], function (
        $,
        ko,
        Component
    ) {
        'use strict';
        return function (target) {
            return target.extend({
                initialize: function () {
                    this._super();
                    var self = this; // Initialize variable
                    var future_date=window.checkoutConfig.future_date; // Initialize variable
                    var branch=window.checkoutConfig.branch; // Initialize variable
                    var waitRD = setInterval(function() {
                        var request_date = $("input[name='custom_attributes[request_date]']"); // Initialize variable
                        var onsite_contact_name = $("input[name='custom_attributes[onsite_contact_name]']"); // Initialize variable
                        var onsite_phone_number = $("input[name='custom_attributes[onsite_phone_number]']"); // Initialize variable
                        var shipto_fname = $("input[name='custom_attributes[shipto_fname]']"); // Initialize variable
                        var shipto_lname = $("input[name='custom_attributes[shipto_lname]']"); // Initialize variable
                        var dateToday = new Date(); // Initialize variable
                        if (request_date.length) { // Check condition
                            clearInterval(waitRD);
                            $('.checkout-shipping-method .step-title').insertBefore('#checkout-shipping-method-load');
                            var branchMessage = ''; // Initialize variable
                            $.each( branch, function( k, msg ) {
                              var bmsg = "<br><span class='info-text'>"+ msg +"</span>"; // Initialize variable
                              branchMessage = branchMessage + bmsg;
                            });
                            $(branchMessage).appendTo("#onepage-checkout-shipping-method-additional-load");
                            $('[name="custom_attributes[po_number]"]').attr("autocomplete", "off");
                            $('[name="custom_attributes[onsite_contact_name]"]').attr("autocomplete", "off");
                            $('[name="custom_attributes[onsite_phone_number]"]').attr("autocomplete", "off");
                            $('[name="custom_attributes[shipto_fname]"]').attr("autocomplete", "off");
                            $('[name="custom_attributes[shipto_lname]"]').attr("autocomplete", "off");
                            request_date.attr("autocomplete", "off");
                            request_date.datepicker({
                                dateFormat: 'm/d/yy',
                                minDate: dateToday,
                                showButtonPanel: true,
                                changeMonth: true,
                                changeYear: true,
                                maxDate:future_date,
                                showOn: 'both'
                            });
                        }
                    },100);
                    var waitRT = setInterval(function() {
                        var request_time = $("input[name='custom_attributes[request_time]']"); // Initialize variable
                        if (request_time.length) { // Check condition
                            clearInterval(waitRT);
                            request_time.attr("autocomplete", "off");
                            request_time.datetimepicker({
                                timeFormat: 'hh:mm tt',
                                controlType: 'select',
                                stepMinute: 30,
                                minuteMax: 30,
                                timeOnly: true,
                                showsTime: true,
                                showOn: 'both',
                                minTime: '06:00 am',
                                maxTime: '04:00 pm'
                            });
                        }
                    },100);
                    var containsText = setInterval(function() {
                        var r_date = $("#checkout-payment-method-load .checkout-billing-address .billing-address-details:contains('Request Date')"); // Initialize variable
                        var checkoutPL = '#checkout-payment-method-load .checkout-billing-address .billing-address-details'; // Initialize variable
                        var inputPO = $('#checkout-payment-method-load input[name="payment[po_number]"]'); // Initialize variable
                        var termCode = window.checkoutConfig.customerData.custom_attributes.term_code.value; // Initialize variable
                        var req_date = window.checkoutConfig.quoteData.request_date; // Initialize variable
                        var realDate = self.formatDates(req_date); // Initialize variable
                        var req_time = window.checkoutConfig.quoteData.request_time; // Initialize variable
                        var poNumber = window.checkoutConfig.quoteData.po_number; // Initialize variable
                        var onsite_contact_name = window.checkoutConfig.quoteData.onsite_contact_name; // Initialize variable
                        var onsite_phone_number = window.checkoutConfig.quoteData.onsite_phone_number; // Initialize variable
                        var shipto_fname = window.checkoutConfig.quoteData.shipto_fname; // Initialize variable
                        var shipto_lname = window.checkoutConfig.quoteData.shipto_lname; // Initialize variable
                        if (req_time != '') { // Check condition
                            var billAddress = "<div class='cust-attr'>Request Date : "+realDate+"<br> Request Time : "+req_time+"</div>"; // Initialize variable
                            var billAddress2 = "<div class='cust-attr'>PO Number : "+poNumber+"<br>Request Date : "+realDate+"<br> Request Time : "+req_time+"</div>"; // Initialize variable
                            var billAddress3 = "<div class='cust-attr-sidebar'>"+poNumber+"<br>"+realDate+"<br>"+req_time+"</div>"; // Initialize variable
                            if($(checkoutPL).length && inputPO.length && r_date.length == 0) {
                                clearInterval(containsText);
                                if(termCode == 1) { // Check condition
                                    $(billAddress).appendTo(checkoutPL);
                                    $(billAddress3).appendTo('#opc-sidebar .shipping-information-content');
                                    inputPO.val(poNumber);
                                } else {
                                    $(billAddress2).appendTo(checkoutPL);
                                    $(billAddress3).appendTo('#opc-sidebar .shipping-information-content');
                                }
                            }
                        }
                    }, 100);
                    $(document).ready(function(){
                        self.showTimeBasedShippingMethod();
                        $(document).on("change", "input[name='custom_attributes[request_date]']", function(){
                            self.showTimeBasedShippingMethod();
                        });
                    });
                    return this;
                },
                setShippingInformation: function () {
                    if (this.validateCheckout()) {
                        this._super();
                    }
                },
                formatDates: function(data) {
                    var d = new Date(data); // Initialize variable
                    var day = d.getDate(); // Initialize variable
                    var month = d.getMonth() + 1; // Initialize variable
                    var year = d.getFullYear(); // Initialize variable
                    if (day < 10) { // Check condition
                        day = "0" + day;
                    }
                    if (month < 10) { // Check condition
                        month = "0" + month;
                    }
                    var date = month + "/" + day + "/" + year; // Initialize variable
                    return date;
                },
                validateCheckout: function() {
                    this.source.set('params.invalid', false);
                    this.source.trigger('po_number.data.validate');
                    this.source.trigger('onsite_contact_name.data.validate');
                    this.source.trigger('onsite_phone_number.data.validate');
                    this.source.trigger('request_date.data.validate');
                    this.source.trigger('request_time.data.validate');
                    if (this.source.get('params.invalid')) {
                        return false;
                    }
                    return true;
                },
                isCurrentTimeGreaterThanNoon() {
                    var now = new Date(window.checkoutConfig.current_date_and_time); // Initialize variable
                    var currentHours = now.getHours(); // Initialize variable
                    var currentMinutes = now.getMinutes(); // Initialize variable
                    if (currentHours > 12 || (currentHours === 12 && currentMinutes > 0)) {
                        return true; 
                    } else {
                        return false; 
                    }
                },
                isSelectedRequestDateToday(){
                    var requestDate = $("input[name='custom_attributes[request_date]']").val(); // Initialize variable
                    if (requestDate) { // Check condition
                        var inputDateParts = requestDate.split('/'); // Initialize variable
                        var inputDate = new Date(inputDateParts[2], inputDateParts[0] - 1, inputDateParts[1]); // Initialize variable
                    } else {
                        var inputDate = new Date(); // Initialize variable
                    }
                    inputDate.setHours(0, 0, 0, 0); 
                    var today = new Date(window.checkoutConfig.current_date_and_time); // Initialize variable
                    today.setHours(0, 0, 0, 0); 
                    if (inputDate.getTime() === today.getTime()) {
                        return true;
                    }
                    return false;
                },
                showTimeBasedShippingMethod(){
                    if (this.isSelectedRequestDateToday() && this.isCurrentTimeGreaterThanNoon()) {
                        var hideTruckShippingInterval = setInterval(function(){
                            if ($("input[value='truck_shipping_truck_shipping']").length) {
                                $("input[value='truck_shipping_truck_shipping']").closest("tr").hide(); // Initialize variable
                                $("input[value='flatrate_flatrate']").trigger("click");
                                clearInterval(hideTruckShippingInterval);
                            }
                        }, 500);
                    } else {
                        var showTruckShippingInterval = setInterval(function(){
                            if ($("input[value='truck_shipping_truck_shipping']").length) {
                                $("input[value='truck_shipping_truck_shipping']").closest("tr").show(); // Initialize variable
                                clearInterval(showTruckShippingInterval);
                            }
                        }, 500);
                    }
                }
            });
        }
    }
);
