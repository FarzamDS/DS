/**
 * new-customer-address.js
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 */

define([
    'underscore',
    'Magento_Checkout/js/model/default-post-code-resolver'
], function (_, DefaultPostCodeResolver) {
    'use strict';
    return function (addressData) {
        var identifier = Date.now(),
            countryId = addressData['country_id'] || addressData.countryId || window.checkoutConfig.defaultCountryId,
            regionId; // Initialize variable
        if(addressData['custom_attributes']){ // Check condition
            var tempData = addressData['custom_attributes'].filter( function(data, key){
                return data.attribute_code != 'po_number' && data.attribute_code != 'request_time' && data.attribute_code != 'request_date' && data.attribute_code != 'onsite_contact_name' && data.attribute_code != 'onsite_phone_number' && data.attribute_code != 'shipto_fname' && data.attribute_code != 'shipto_lname'; // Initialize variable
                    });
                addressData['custom_attributes'] = tempData;
        }
        if (addressData.region && addressData.region['region_id']) { // Check condition
            regionId = addressData.region['region_id'];
        } else if (!addressData['region_id']) { // Check condition
            regionId = undefined;
        } else if (
            addressData['country_id'] && addressData['country_id'] == window.checkoutConfig.defaultCountryId ||
            !addressData['country_id'] && countryId == window.checkoutConfig.defaultCountryId
        ) { // Check condition
            regionId = window.checkoutConfig.defaultRegionId || undefined;
        }
        return {
            email: addressData.email,
            countryId: countryId,
            regionId: regionId || addressData.regionId,
            regionCode: addressData.region ? addressData.region['region_code'] : null,
            region: addressData.region ? addressData.region.region : null,
            customerId: addressData['customer_id'] || addressData.customerId,
            street: addressData.street ? _.compact(addressData.street) : addressData.street,
            company: addressData.company,
            telephone: addressData.telephone,
            fax: addressData.fax,
            postcode: addressData.postcode ? addressData.postcode : DefaultPostCodeResolver.resolve(),
            city: addressData.city,
            firstname: addressData.firstname,
            lastname: addressData.lastname,
            middlename: addressData.middlename,
            prefix: addressData.prefix,
            suffix: addressData.suffix,
            vatId: addressData['vat_id'],
            saveInAddressBook: addressData['save_in_address_book'],
            customAttributes: addressData['custom_attributes'],
            isDefaultShipping: function () {
                return addressData['default_shipping'];
            },
            isDefaultBilling: function () {
                return addressData['default_billing'];
            },
            getType: function () {
                return 'new-customer-address';
            },
            getKey: function () {
                return this.getType();
            },
            getCacheKey: function () {
                return this.getType() + identifier;
            },
            isEditable: function () {
                return true;
            },
            canUseForBilling: function () {
                return true;
            }
        };
    };
});
