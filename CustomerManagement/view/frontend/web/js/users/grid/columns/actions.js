/**
 * actions.js
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 */

define([
    'jquery',
    'Magento_Ui/js/grid/columns/actions',
    'Kensium_Customer/js/user-edit',
    'Magento_Company/js/user-delete',
    'Magento_Company/js/role-delete'
], function ($, Actions) {
    'use strict';
    return Actions.extend({
        defaults: {
            bodyTmpl: 'Magento_Company/users/grid/cells/actions'
        },
        applyAction: function () {
            switch (this.type) {
                case 'edit-user':
                    $(this).userEdit(this.options)
                        .trigger('editUser');
                    break;
                case 'delete-user':
                    $(this).userDelete(this.options)
                        .trigger('deleteUser');
                    break;
                case 'delete-role':
                    $(this).roleDelete(this.options)
                        .trigger('deleteRole');
                    break;
                default:
                    return true;
            }
        }
    });
});
