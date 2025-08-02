/**
 * details.js
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 */

define(
    [
        'uiComponent'
    ],
    function (Component) {
        "use strict";
        var quoteItemData = window.checkoutConfig.quoteItemData; // Initialize variable
        return Component.extend({
            defaults: {
                template: 'Kensium_Invoice/summary/item/details'
            },
            quoteItemData: quoteItemData,
            getValue: function(quoteItem) {
                return quoteItem.name;
            },
            getInvoiceDetails: function(quoteItem){
                var item = this.getItem(quoteItem.item_id); // Initialize variable
                var invNumber = item.invoiceDetails; // Initialize variable
                if(invNumber != '') { // Check condition
                    return 'Payment against invoice # ' + invNumber;
                }
                return quoteItem.name;
            },
            getMupltipleinvoice: function(quoteItem) {
                var item = this.getItem(quoteItem.item_id); // Initialize variable
                return item.mupltipleinvoice;
            },         
            getItem: function(item_id)
            {
                var itemElement = null; // Initialize variable
                _.each(this.quoteItemData, function(element, index)
                {
                    if (element.item_id == item_id)
                    { // Check condition
                        itemElement = element;
                    }
                });
                return itemElement;
            }
        });
    }
);