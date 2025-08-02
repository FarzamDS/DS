/**
 * filters.js
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 */

define([
    'ko',
    'Magento_Ui/js/grid/filters/filters'
], function (ko, gridFilters) {
    'use strict';
    return gridFilters.extend({
        defaults: {
            template: 'Kensium_Customer/users/grid/filters/filters',
            showAllUsers: ko.observable(false),
            showActiveUsers: ko.observable(true)
        },
        initialize: function () {
            this.clear();
            return this;
        },
        setStatusActive: function () {
            this.showAllUsers(false);
            this.showActiveUsers(true);
            this.filters.status = this.params.statusActive;
            this.apply();
        },
        setStatusInactive: function () {
            this.showAllUsers(false);
            this.showActiveUsers(false);
            this.filters.status = this.params.statusInactive;
            this.apply();
        },
        clear: function () {
            this.showAllUsers(true);
            this._super(null);
        }
    });
});
