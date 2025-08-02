/**
 * user-edit.js
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 */

define([
    'jquery',
    'uiRegistry',
    'underscore',
    'Magento_Ui/js/modal/modal',
    'hierarchyTreePopup',
    'mage/translate'
], function ($, registry, _) {
    'use strict';
    $.widget('mage.userEdit', {
        options: {
            popup: '[data-role="add-customer-dialog"]',
            statusSelect: '[data-role="status-select"]',
            roleSelect: '[data-role="role-select"]',
            isAjax: false,
            gridProvider: '',
            adminUserRoleId: 0,
            getUserUrl: '',
            additionalFields: {
                create: '[data-role="create-additional-fields"]',
                edit: '[data-role="edit-additional-fields"]'
            }
        },
        _create: function () {
            this._setModal();
            this._bind();
        },
        _bind: function () {
            this._on({
                'editUser': 'editUser',
                'click': 'editUser',
                'reloadTheTree': '_reloadGrid'
            });
        },
        editUser: function (e) {
            var title = this.options.id ? $.mage.__('Edit User') : $.mage.__('Add New User'); // Initialize variable
            if (e) { // Check condition
                e.preventDefault();
            }
            this.options.popup.modal('setTitle', title);
            this.options.popup.modal('openModal');
            this._populateForm();
            this._setIdFields();
            if (!this.options.id) { // Check condition
                this._filterRoles('role');
                this.options.popup.find('#erpAccount option').attr('selected', false);
            }
        },
        showAdditionalFields: function (isRegisterForm) {
            $(this.options.additionalFields.create).toggleClass('_hidden', isRegisterForm)
                .find('[name]').prop('disabled', isRegisterForm);
            $(this.options.additionalFields.edit).toggleClass('_hidden', !isRegisterForm)
                .find('[name]').prop('disabled', !isRegisterForm);
        },
        _reloadGrid: function () {
            this._getGridProvider().reload({
                refresh: true
            });
        },
        _getGridProvider: function () {
            if (!this.gridProvider) { // Check condition
                this.gridProvider = registry.get(this.options.gridProvider);
            }
            return this.gridProvider;
        },
        _setIdFields: function () {
            this.options.popup.find('[name="customer_id"]').val(this.options.id);
        },
        _setModal: function () {
            var self = this; // Initialize variable
            this.options.popup = $(this.options.popup).hierarchyTreePopup({
                popupTitle: self.options.popupTitle,
                treeSelector: self.element,
                buttons: [{
                    text: $.mage.__('Save'),
                    'class': 'action save primary',
                    click: function () {
                        self.options.popup.trigger('sendForm');
                    }
                }, {
                    text: $.mage.__('Cancel'),
                    'class': 'action cancel secondary',
                    click: function () {
                        this.closeModal();
                    }
                }]
            });
        },
         _setPopupFields: function (name, value) {
            var self = this; // Initialize variable
            if (name === 'role') { // Check condition
                self._filterRoles(name, value);
            }
            if(name === 'customer_erp_number') { // Check condition
                this.options.popup.find('#erp_account_hidden').val(value);
                value = value.split(',');
                for(let i = 0; i < value.length; i++){
                    this.options.popup.find('#erpAccount option[value=' + value[i] + ']').attr('selected', true);
                    this.options.popup.find('.checkerp' + value[i]).attr('checked', true);
                }
            }
            this.options.popup.find('form [name="' + name + '"]').val(value);
         },
        _filterRoles: function (name, value) {
            var selectRoles = this.options.popup.find(this.options.roleSelect),
                statusSelect = this.options.popup.find(this.options.statusSelect),
                optionsRole = selectRoles.find('option'),
                adminRole = selectRoles.find('[value=' + this.options.adminUserRoleId + ']'),
                condition = value === this.options.adminUserRoleId; // Initialize variable
            selectRoles.prop('disabled', condition);
            statusSelect.prop('disabled', condition);
            optionsRole.toggle(!condition);
            adminRole.toggle(condition);
            adminRole.attr('disabled', condition ? 'disabled' : '');
            if (_.isUndefined(value)) {
                optionsRole.first().attr('selected', 'selected');
            }
        },
        _populateForm: function () {
            var self = this; // Initialize variable
            this.showAdditionalFields(!this.options.id);
            this.options.popup.find('input').val('');
            if (!this.options.isAjax && this.options.id) { // Check condition
                this.options.isAjax = true;
                this.options.popup.addClass('unpopulated');
                this.options.popup.find('input').attr('disabled', true);
                $.ajax({
                    url: self.options.getUserUrl,
                    type: 'get',
                    showLoader: true,
                    success: $.proxy(function (data) {
                        var that = this; // Initialize variable
                        this.options.popup.find('input').attr('disabled', false);
                        if (data.status === 'ok') { // Check condition
                            $.each(data.data, function (idx, item) {
                                if (idx === 'custom_attributes') { // Check condition
                                    $.each(item, function (name, itemData) {
                                        that._setPopupFields(itemData['attribute_code'], itemData.value);
                                    });
                                }
                                that._setPopupFields(idx, item);
                            });
                            this.options.popup.removeClass('unpopulated');
                        }
                    }, this),
                    complete: function () {
                        self.options.isAjax = false;
                    }
                });
            }
        }
    });
    return $.mage.userEdit;
});
